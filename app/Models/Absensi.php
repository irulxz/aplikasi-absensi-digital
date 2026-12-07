<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    use HasFactory;

    public const STATUS_HADIR = 'Hadir';
    public const STATUS_TERLAMBAT = 'Terlambat';
    public const STATUS_IZIN = 'Izin';
    public const STATUS_SAKIT = 'Sakit';
    public const STATUS_ALPA = 'Alpa';
    public const STATUS_TIDAK_HADIR = 'Tidak Hadir';

    public const ALL_STATUSES = [
        self::STATUS_HADIR,
        self::STATUS_TERLAMBAT,
        self::STATUS_IZIN,
        self::STATUS_SAKIT,
        self::STATUS_ALPA,
        self::STATUS_TIDAK_HADIR,
    ];

    public const TUTOR_INPUT_STATUSES = [
        self::STATUS_HADIR,
        self::STATUS_IZIN,
        self::STATUS_SAKIT,
        self::STATUS_ALPA,
    ];

    protected $table = 'absensis';

    protected $fillable = [
        'peserta_didik_id',
        'jadwal_id',
        'tanggal',
        'status',
    ];

    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class);
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }
}
