<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $table = 'a02_departments';

    protected $fillable = [
        'id_kode',
        'kode_dep',
        'nama_dep',
        'singkatan_dep',
        'nama_jbt',
        'singkatan_jbt',
        'created_by',
        'updated_by',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'department_id');
    }
}
