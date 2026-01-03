<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'user_id',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function toArray()
    {
        $array = parent::toArray();
        
        if (isset($array['user_id'])) {
            $array['userId'] = $array['user_id'];
            unset($array['user_id']);
        }
        if (isset($array['created_at'])) {
            $array['createdAt'] = $array['created_at'];
            unset($array['created_at']);
        }
        if (isset($array['updated_at'])) {
            $array['updatedAt'] = $array['updated_at'];
            unset($array['updated_at']);
        }
        
        return $array;
    }
}
