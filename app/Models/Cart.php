<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $casts = [
        'quantity' => 'integer',
    ];

    public function good()
    {
        return $this->belongsTo(Good::class, 'good_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

}
