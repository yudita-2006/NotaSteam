<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisMotor extends Model
{
    use HasFactory;

    /**
     * Nama tabel mengikuti entitas pada PRD (bukan bentuk plural Inggris).
     *
     * @var string
     */
    protected $table = 'jenis_motor';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_jenis',
        'deskripsi',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function layanan()
    {
        return $this->hasOne(Layanan::class, 'jenis_motor_id');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'jenis_motor_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
