<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'user_id');
    }

    public function toArray()
    {
        $array = parent::toArray();
        
        if (isset($array['created_at'])) {
            $array['createdAt'] = $array['created_at'];
            unset($array['created_at']);
        }
        if (isset($array['updated_at'])) {
            $array['updatedAt'] = $array['updated_at'];
            unset($array['updated_at']);
        }
        
        unset($array['email_verified_at']);
        
        return $array;
    }
}
