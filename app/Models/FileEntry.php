<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\ScopedByWorkUnit;

class FileEntry extends Model
{
    use HasFactory, SoftDeletes, ScopedByWorkUnit;

    // Maps to 'files' table to avoid namespace collision with native PHP/Laravel File facade
    protected $table = 'files';

    // Use string primary key (e.g., DR-09221)
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'debtor_id',
        'collateral_id',
        'tipe_produk',
        'nomor_rekening',
        'cif',
        'periode_pelaporan',
        'branch_cabang',
        'unit_kerja',
        'ruang',
        'lemari',
        'rak',
        'baris',
        'box',
        'keterangan_tambahan',
        'is_verified',
        'has_physical_file',
        'tanggal_masuk',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'has_physical_file' => 'boolean',
        'tanggal_masuk' => 'date',
    ];

    /**
     * Get the debtor associated with the file.
     */
    public function debtor()
    {
        return $this->belongsTo(Debtor::class, 'debtor_id', 'id');
    }

    /**
     * Get the collateral associated with the file.
     */
    public function collateral()
    {
        return $this->belongsTo(Collateral::class, 'collateral_id', 'id');
    }
}
