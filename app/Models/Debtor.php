<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\ScopedByWorkUnit;

class Debtor extends Model
{
    use HasFactory, SoftDeletes, ScopedByWorkUnit;

    // Use string primary key (e.g., DB-98210)
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'nomor_rekening',
        'cif',
        'no_sph',
        'tanggal_pencairan',
        'tanggal_jatuh_tempo',
        'jenis_pinjaman',
        'name',
        'sector',
        'total_plafon',
        'lokasi_wilayah',
        'unit_kerja',
        'status',
        'status_dokumen',
        'foto_penerimaan_agunan',
        'keterangan',
        'catatan_penolakan',
        'submitted_by',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'tanggal_pencairan' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'verified_at' => 'datetime',
        'total_plafon' => 'decimal:2',
    ];

    protected $appends = [
        'nomor_rekening',
        'cif',
        'jenis_pinjaman',
    ];

    public function getNomorRekeningAttribute()
    {
        if (!empty($this->attributes['nomor_rekening'])) {
            return $this->attributes['nomor_rekening'];
        }
        return $this->files->first()?->nomor_rekening ?? '-';
    }

    public function getCifAttribute()
    {
        if (!empty($this->attributes['cif'])) {
            return $this->attributes['cif'];
        }
        return $this->files->first()?->cif ?? '-';
    }

    public function getJenisPinjamanAttribute()
    {
        if (!empty($this->attributes['jenis_pinjaman'])) {
            return $this->attributes['jenis_pinjaman'];
        }
        return $this->files->first()?->tipe_produk ?? 'KUR Mikro';
    }

    /**
     * Get all collaterals associated with this debtor.
     */
    public function collaterals()
    {
        return $this->hasMany(Collateral::class, 'debtor_id', 'id');
    }

    /**
     * Get all files associated with this debtor.
     */
    public function files()
    {
        return $this->hasMany(FileEntry::class, 'debtor_id', 'id');
    }

    /**
     * Get the user (CS) who submitted this debtor document.
     */
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * Get the user (Supervisor) who verified this debtor document.
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
