<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'a01_companies';

    protected $fillable = [
        'IdKode', 'NamaPrsh', 'SingkatanPrsh', 'AlamatPrsh', 'TelpPrsh', 'TelpPrsh2',
        'EmailPrsh', 'EmailPrsh2', 'WebPrsh', 'TglBerdiri',
        'BidangUsh', 'IzinUsh', 'GolonganUsh',
        'DirekturUtm', 'Direktur', 'KomisarisUtm', 'Komisaris',
        'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'TglBerdiri' => 'date',
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'company_id');
    }
}
