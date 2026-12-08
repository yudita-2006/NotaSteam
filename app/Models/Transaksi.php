<?php

namespace App\Models;

use App\Support\Rupiah;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaksi extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const STATUS_LUNAS = 'lunas';

    public const METODE_TUNAI = 'tunai';
    public const METODE_DIGITAL = 'digital';

    /**
     * Nama tabel mengikuti entitas pada PRD.
     *
     * @var string
     */
    protected $table = 'transaksi';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'no_nota',
        'tanggal',
        'plat_nomor',
        'jenis_motor_id',
        'layanan_id',
        'metode_pembayaran',
        'status',
        'total_bayar',
        'jumlah_bayar',
        'user_id',
        'verified_at',
        'verified_by',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'datetime',
        'total_bayar' => 'integer',
        'jumlah_bayar' => 'integer',
        'verified_at' => 'datetime',
    ];

    public function jenisMotor()
    {
        return $this->belongsTo(JenisMotor::class, 'jenis_motor_id');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeLunas($query)
    {
        return $query->where('status', self::STATUS_LUNAS);
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status', [
            self::STATUS_MENUNGGU_PEMBAYARAN,
            self::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    public function scopePadaTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal', $tanggal);
    }

    public function isLunas(): bool
    {
        return $this->status === self::STATUS_LUNAS;
    }

    public function isAktif(): bool
    {
        return in_array($this->status, [
            self::STATUS_MENUNGGU_PEMBAYARAN,
            self::STATUS_MENUNGGU_VERIFIKASI,
        ], true);
    }

    public function isMenungguVerifikasi(): bool
    {
        return $this->status === self::STATUS_MENUNGGU_VERIFIKASI;
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::STATUS_LUNAS => 'Lunas',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function getMetodePembayaranLabelAttribute(): string
    {
        return match ($this->metode_pembayaran) {
            self::METODE_TUNAI => 'Tunai',
            self::METODE_DIGITAL => 'Digital/Transfer',
            default => 'Belum dipilih',
        };
    }

    public function getTotalBayarRupiahAttribute(): string
    {
        return Rupiah::format($this->total_bayar);
    }

    public function getJumlahBayarRupiahAttribute(): ?string
    {
        return $this->jumlah_bayar === null ? null : Rupiah::format($this->jumlah_bayar);
    }

    public function getKembalianAttribute(): int
    {
        return max(0, (int) $this->jumlah_bayar - (int) $this->total_bayar);
    }

    /**
     * Membuat nomor nota berurutan per hari, contoh: NS-20261201-0001.
     * Panggil di dalam DB transaction agar lockForUpdate efektif.
     */
    public static function generateNoNota(?CarbonInterface $tanggal = null): string
    {
        $tanggal = $tanggal ?: now();
        $prefix = 'NS-' . $tanggal->format('Ymd') . '-';

        $lastNumber = static::withTrashed()
            ->where('no_nota', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByRaw('LENGTH(no_nota) DESC, no_nota DESC')
            ->value('no_nota');

        $sequence = $lastNumber
            ? ((int) substr($lastNumber, strlen($prefix))) + 1
            : 1;

        return $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
