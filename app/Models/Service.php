<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'unit',
        'price',
        'price_max',
        'duration_hours',
    ];

    /**
     * Konversi tipe data atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'price_max' => 'integer',
            'duration_hours' => 'integer',
        ];
    }

    /**
     * Harga maksimum efektif layanan (fallback ke harga minimum jika null).
     */
    public function effectiveMaxPrice(): int
    {
        return $this->price_max ?? $this->price;
    }

    /**
     * Daftar pesanan yang menggunakan layanan ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
