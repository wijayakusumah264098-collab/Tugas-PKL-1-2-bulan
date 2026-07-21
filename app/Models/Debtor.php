<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Debtor extends Model
{
    use HasFactory, SoftDeletes;

    // Use string primary key (e.g., DB-98210)
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'sector',
        'total_plafon',
        'lokasi_wilayah',
        'status',
    ];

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
}
