<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    protected $table = 'a04_unit_kerja';

    protected $fillable = ['wilker_id', 'name', 'code', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function wilker()
    {
        return $this->belongsTo(Wilker::class, 'wilker_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'unit_kerja_id');
    }
}
