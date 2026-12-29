<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Menampilkan daftar seluruh layanan laundry.
     */
    public function index(): View
    {
        $services = Service::query()
            ->withCount('orders')
            ->orderBy('name')
            ->get();

        return view('services.index', compact('services'));
    }

    /**
     * Menampilkan formulir tambah layanan baru.
     */
    public function create(): View
    {
        return view('services.create');
    }

    /**
     * Menyimpan data layanan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah data layanan.
     */
    public function edit(Service $service): View
    {
        return view('services.edit', compact('service'));
    }

    /**
     * Memperbarui data layanan yang sudah ada.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request);

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Menghapus layanan jika belum digunakan pada pesanan.
     */
    public function destroy(Service $service): RedirectResponse
    {
        if ($service->orders()->exists()) {
            return redirect()
                ->route('services.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai pesanan.');
        }

        try {
            $service->delete();
        } catch (QueryException) {
            return redirect()
                ->route('services.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai pesanan.');
        }

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * Memvalidasi input formulir layanan dengan pesan berbahasa Indonesia.
     *
     * @return array<string, mixed>
     */
    private function validateService(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', Rule::in(['kg', 'pcs'])],
            'price' => ['required', 'integer', 'min:1'],
            'price_max' => [
                'required',
                'integer',
                'min:1',
                Rule::when(
                    filter_var($request->input('price'), FILTER_VALIDATE_INT) !== false,
                    ['gte:price']
                ),
            ],
            'duration_hours' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'name.string' => 'Nama layanan harus berupa teks.',
            'name.max' => 'Nama layanan maksimal 255 karakter.',
            'unit.required' => 'Satuan wajib dipilih.',
            'unit.in' => 'Satuan hanya boleh kg atau pcs.',
            'price.required' => 'Harga minimum wajib diisi.',
            'price.integer' => 'Harga minimum harus berupa bilangan bulat.',
            'price.min' => 'Harga minimum minimal 1.',
            'price_max.required' => 'Harga maksimum wajib diisi.',
            'price_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
            'price_max.min' => 'Harga maksimum minimal 1.',
            'price_max.gte' => 'Harga maksimum harus lebih besar atau sama dengan harga minimum.',
            'duration_hours.required' => 'Durasi pengerjaan wajib diisi.',
            'duration_hours.integer' => 'Durasi pengerjaan harus berupa bilangan bulat.',
            'duration_hours.min' => 'Durasi pengerjaan minimal 1 jam.',
        ]);
    }
}
