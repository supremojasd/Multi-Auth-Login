<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = ['actor_id','target_user_id','action','message','meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function actor()
    {
    return $this->belongsTo(User::class, 'actor_id');
    }

    public function target()
    {
    return $this->belongsTo(User::class, 'target_user_id');
    }
}
