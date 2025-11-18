<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchiseDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'franchise_id',
        'name',
        'file_path',
        'file_type',
    ];

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }
}

