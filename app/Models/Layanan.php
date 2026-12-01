<?php

namespace App\Models;

use App\Support\Rupiah;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    /**
     * Nama tabel mengikuti entitas pada PRD.
     *
     * @var string
     */
    protected $table = 'layanan';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'jenis_motor_id',
        'nama_layanan',
        'harga',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'harga' => 'integer',
        'is_active' => 'boolean',
    ];

    public function jenisMotor()
    {
        return $this->belongsTo(JenisMotor::class, 'jenis_motor_id');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'layanan_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function getHargaRupiahAttribute(): string
    {
        return Rupiah::format($this->harga);
    }
}
