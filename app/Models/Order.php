<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    /**
     * Urutan status pengerjaan pesanan.
     *
     * @var list<string>
     */
    public const STATUS_SEQUENCE = [
        'diterima',
        'diproses',
        'selesai',
        'diambil',
    ];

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

    /**
     * Menentukan status pembayaran berdasarkan jumlah dibayar dan total tagihan.
     */
    public static function determinePaymentStatus(int $paidAmount, int $total): string
    {
        return match (true) {
            $paidAmount <= 0 => 'belum',
            $paidAmount < $total => 'dp',
            default => 'lunas',
        };
    }

    /**
     * Mendapatkan status berikutnya sesuai urutan, atau null jika sudah diambil.
     */
    public function nextStatus(): ?string
    {
        $index = array_search($this->status, self::STATUS_SEQUENCE, true);

        if ($index === false || ! isset(self::STATUS_SEQUENCE[$index + 1])) {
            return null;
        }

        return self::STATUS_SEQUENCE[$index + 1];
    }

    /**
     * Mengecek apakah status dapat berpindah secara berurutan ke status target.
     */
    public function canTransitionTo(string $targetStatus): bool
    {
        return $this->nextStatus() === $targetStatus;
    }

    /**
     * URL WhatsApp (wa.me) berisi kode nota dan status pesanan.
     */
    public function whatsappUrl(): string
    {
        $number = $this->customer->whatsappNumber();
        $message = "Halo {$this->customer->name}, info pesanan laundry Anda:\n"
            . "Kode Nota: {$this->code}\n"
            . "Status Pesanan: {$this->statusLabel()}\n"
            . "Status Pembayaran: {$this->paymentStatusLabel()}\n"
            . 'Sisa Tagihan: Rp ' . number_format($this->remainingAmount(), 0, ',', '.');

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
    }
}
