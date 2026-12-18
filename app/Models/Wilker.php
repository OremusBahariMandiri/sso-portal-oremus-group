<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilker extends Model
{
    use HasFactory;

    protected $table = 'a03_wilker';

    protected $fillable = ['name', 'code', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function unitKerja()
    {
        return $this->hasMany(UnitKerja::class, 'wilker_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'wilker_id');
    }
}
