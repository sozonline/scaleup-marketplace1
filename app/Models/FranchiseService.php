<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchiseService extends Model
{
    use HasFactory;

    protected $fillable = [
        'franchise_id',
        'service_package_id',
        'purchased_at',
        'expires_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'purchased_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function servicePackage()
    {
        return $this->belongsTo(ServicePackage::class);
    }
}

