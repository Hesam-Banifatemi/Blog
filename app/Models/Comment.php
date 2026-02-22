<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;
    public function post():BelongsTo {
        return $this->belongsTo(Post::class);
    }
    public function user():BelongsTo {
        return $this->belongsTo(User::class);
    }
    protected $fillable = [
        'comment_body',  'post_id', 'user_id'
    ];
}
