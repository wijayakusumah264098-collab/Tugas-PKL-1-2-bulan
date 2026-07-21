<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collateral extends Model
{
    use HasFactory;

    // Use string primary key (e.g., AGN-2023-0801)
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'debtor_id',
        'jenis',
        'nilai_taksasi',
        'nomor_agunan',
        'nama_pemilik',
        'status_verifikasi',
        'tanggal_audit',
    ];

    /**
     * Get the debtor that owns this collateral.
     */
    public function debtor()
    {
        return $this->belongsTo(Debtor::class, 'debtor_id', 'id');
    }

    /**
     * Get the files placed under this collateral.
     */
    public function files()
    {
        return $this->hasMany(FileEntry::class, 'collateral_id', 'id');
    }
}
