<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderCheckController extends Controller
{
    /**
     * Menampilkan halaman publik cek status pesanan berdasarkan kode nota tanpa data pribadi pelanggan.
     */
    public function __invoke(Request $request): View
    {
        $hasSubmitted = $request->isMethod('post') || $request->has('code');
        $code = strtoupper(trim((string) $request->input('code', '')));
        $order = null;
        $notFound = false;
        $emptyInput = false;

        if ($hasSubmitted) {
            if ($code === '') {
                $emptyInput = true;
            } else {
                $order = Order::query()
                    ->with('service:id,name')
                    ->select([
                        'id',
                        'code',
                        'service_id',
                        'status',
                        'payment_status',
                        'estimated_at',
                        'total',
                        'paid_amount',
                    ])
                    ->where('code', $code)
                    ->first();

                $notFound = $order === null;
            }
        }

        return view('cek', compact('code', 'order', 'notFound', 'emptyInput'));
    }
}
