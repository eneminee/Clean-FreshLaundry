<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'customer_id',
        'service_id',
        'user_id',
        'quantity',
        'unit_price',
        'total',
        'status',
        'payment_status',
        'estimated_at',
        'paid_amount',
        'condition_note',
    ];

    /**
     * Konversi tipe data atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total' => 'integer',
            'paid_amount' => 'integer',
            'estimated_at' => 'datetime',
        ];
    }

    /**
     * Pelanggan pemilik pesanan.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Layanan yang dipilih pada pesanan.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Admin yang mencatat pesanan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Sisa pembayaran yang belum dilunasi.
     */
    public function remainingAmount(): int
    {
        return max(0, $this->total - $this->paid_amount);
    }

    /**
     * Label status pembayaran dalam bahasa Indonesia.
     */
    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'lunas' => 'Lunas',
            'dp' => 'DP',
            default => 'Belum Bayar',
        };
    }

    /**
     * Label status pesanan dalam bahasa Indonesia.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'diambil' => 'Diambil',
            default => 'Diterima',
        };
    }
}
