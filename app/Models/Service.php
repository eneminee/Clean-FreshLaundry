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
            'duration_hours' => 'integer',
        ];
    }

    /**
     * Daftar pesanan yang menggunakan layanan ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
