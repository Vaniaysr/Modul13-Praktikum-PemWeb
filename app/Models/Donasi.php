<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $table = 'donasi';

    protected $fillable = [
        'jenis',
        'jumlah',
        'status',
    ];

    /**
     * Default status saat donasi dibuat
     */
    protected $attributes = [
        'status' => 'Menunggu Konfirmasi',
    ];

    /**
     * Pengganti getInfo()
     */
    public function getInfo()
    {
        return "Donasi {$this->jenis} sebanyak {$this->jumlah}";
    }
}
