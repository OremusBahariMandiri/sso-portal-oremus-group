<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserApplicationAccess extends Model
{
    protected $table = 'a06_user_application_access';

    protected $fillable = ['user_id', 'application_id', 'has_access', 'last_checked_at'];

    protected $casts = [
        'has_access' => 'boolean',
        'last_checked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
