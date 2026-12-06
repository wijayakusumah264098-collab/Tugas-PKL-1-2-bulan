<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\ScopedByWorkUnit;

class ActivityLog extends Model
{
    use HasFactory, ScopedByWorkUnit;

    protected $fillable = [
        'description',
        'unit_kerja',
    ];
}
