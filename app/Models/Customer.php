<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
    ];

    /**
     * Daftar pesanan milik pelanggan ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
