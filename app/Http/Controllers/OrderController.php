<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidationValidator;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan beserta pencarian berdasarkan kode, nama, atau nomor HP.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->with(['customer', 'service', 'user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('code', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('id')
            ->get();

        return view('orders.index', compact('orders', 'search'));
    }

    /**
     * Menampilkan formulir pencatatan pesanan baru.
     */
    public function create(): View
    {
        $services = Service::query()->orderBy('name')->get();
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone']);

        return view('orders.create', compact('services', 'customers'));
    }

    /**
     * Memvalidasi, menghitung di server, dan menyimpan pesanan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'integer', 'min:1'],
            'condition_note' => ['nullable', 'string', 'max:1000'],
            'paid_amount' => ['required', 'integer', 'min:0'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'customer_phone.required' => 'Nomor HP pelanggan wajib diisi.',
            'customer_phone.max' => 'Nomor HP pelanggan maksimal 30 karakter.',
            'service_id.required' => 'Layanan wajib dipilih.',
            'service_id.exists' => 'Layanan yang dipilih tidak ditemukan.',
            'quantity.required' => 'Berat wajib diisi.',
            'quantity.integer' => 'Berat harus berupa bilangan bulat (kg).',
            'quantity.min' => 'Berat minimal 1 kg.',
            'unit_price.required' => 'Harga per kg wajib diisi.',
            'unit_price.integer' => 'Harga per kg harus berupa bilangan bulat.',
            'unit_price.min' => 'Harga per kg minimal 1.',
            'condition_note.max' => 'Catatan kondisi pakaian maksimal 1000 karakter.',
            'paid_amount.required' => 'Jumlah dibayar wajib diisi.',
            'paid_amount.integer' => 'Jumlah dibayar harus berupa bilangan bulat.',
            'paid_amount.min' => 'Jumlah dibayar minimal 0.',
        ]);

        $validator->after(function (ValidationValidator $validator) use ($request): void {
            $service = $validator->errors()->missing('service_id')
                ? Service::find($request->input('service_id'))
                : null;

            if ($service && $validator->errors()->missing('unit_price')) {
                $unitPrice = (int) $request->input('unit_price');
                $minPrice = (int) $service->price;
                $maxPrice = $service->effectiveMaxPrice();

                if ($unitPrice < $minPrice || $unitPrice > $maxPrice) {
                    $validator->errors()->add(
                        'unit_price',
                        'Harga per kg harus antara Rp '
                            . number_format($minPrice, 0, ',', '.')
                            . ' dan Rp '
                            . number_format($maxPrice, 0, ',', '.')
                            . '.'
                    );
                }
            }

            if (
                $validator->errors()->missing('quantity')
                && $validator->errors()->missing('unit_price')
                && $validator->errors()->missing('paid_amount')
            ) {
                $total = (int) $request->input('quantity') * (int) $request->input('unit_price');
                $paidAmount = (int) $request->input('paid_amount');

                if ($paidAmount > $total) {
                    $validator->errors()->add(
                        'paid_amount',
                        'Jumlah dibayar tidak boleh melebihi total (Rp '
                            . number_format($total, 0, ',', '.')
                            . ').'
                    );
                }
            }
        });

        $validated = $validator->validate();

        $service = Service::findOrFail($validated['service_id']);
        $quantity = (int) $validated['quantity'];
        $unitPrice = (int) $validated['unit_price'];
        $total = $quantity * $unitPrice;
        $paidAmount = (int) $validated['paid_amount'];

        $paymentStatus = Order::determinePaymentStatus($paidAmount, $total);

        $order = DB::transaction(function () use (
            $request,
            $validated,
            $service,
            $quantity,
            $unitPrice,
            $total,
            $paidAmount,
            $paymentStatus
        ): Order {
            $customer = Customer::firstOrCreate(
                ['phone' => $validated['customer_phone']],
                ['name' => $validated['customer_name']]
            );

            return Order::create([
                'code' => $this->generateUniqueCode(),
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'user_id' => $request->user()->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total' => $total,
                'status' => 'diterima',
                'payment_status' => $paymentStatus,
                'estimated_at' => now()->addHours($service->duration_hours),
                'paid_amount' => $paidAmount,
                'condition_note' => $validated['condition_note'] ?? null,
            ]);
        });

        return redirect()
            ->route('orders.print', $order)
            ->with('success', 'Pesanan berhasil dicatat.');
    }

    /**
     * Menampilkan halaman detail pesanan beserta kontrol status, pembayaran, dan WhatsApp.
     */
    public function show(Order $order): View
    {
        $order->load(['customer', 'service', 'user']);

        return view('orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan secara berurutan (diterima > diproses > selesai > diambil).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Order::STATUS_SEQUENCE)],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
        ]);

        $targetStatus = $validated['status'];

        if (! $order->canTransitionTo($targetStatus)) {
            $message = 'Perubahan status harus dilakukan secara berurutan (diterima > diproses > selesai > diambil).';

            return redirect()
                ->route('orders.show', $order)
                ->withErrors(['status' => $message])
                ->with('error', $message);
        }

        if ($targetStatus === 'diambil' && $order->payment_status !== 'lunas') {
            $message = 'Status "diambil" hanya boleh dipilih jika pembayaran sudah lunas.';

            return redirect()
                ->route('orders.show', $order)
                ->withErrors(['status' => $message])
                ->with('error', $message);
        }

        $order->update(['status' => $targetStatus]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui menjadi ' . $order->statusLabel() . '.');
    }

    /**
     * Menambahkan pembayaran dan menghitung ulang status pembayaran secara otomatis.
     */
    public function addPayment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
        ], [
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.integer' => 'Nominal pembayaran harus berupa bilangan bulat.',
            'amount.min' => 'Nominal pembayaran minimal Rp 1.',
        ]);

        $amount = (int) $validated['amount'];

        $errorMessage = DB::transaction(function () use ($order, $amount): ?string {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $newPaidAmount = $lockedOrder->paid_amount + $amount;

            if ($newPaidAmount > $lockedOrder->total) {
                return 'Total dibayar tidak boleh melebihi total tagihan (sisa tagihan: Rp '
                    . number_format($lockedOrder->remainingAmount(), 0, ',', '.')
                    . ').';
            }

            $lockedOrder->update([
                'paid_amount' => $newPaidAmount,
                'payment_status' => Order::determinePaymentStatus($newPaidAmount, $lockedOrder->total),
            ]);

            return null;
        });

        if ($errorMessage !== null) {
            return redirect()
                ->route('orders.show', $order)
                ->withErrors(['amount' => $errorMessage])
                ->with('error', $errorMessage);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman cetak 2 nota (pelanggan dan label cucian).
     */
    public function print(Order $order): View
    {
        $order->load(['customer', 'service', 'user']);

        return view('orders.print', compact('order'));
    }

    /**
     * Membuat kode pesanan unik dengan bagian acak kriptografis agar sulit ditebak.
     */
    private function generateUniqueCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIndex = strlen($alphabet) - 1;

        do {
            $randomPart = '';
            for ($i = 0; $i < 8; $i++) {
                $randomPart .= $alphabet[random_int(0, $maxIndex)];
            }

            $code = 'LDR-' . now()->format('ymd') . '-' . $randomPart;
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
