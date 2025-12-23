<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AnnouncementLike;
use App\Models\AnnouncementComment;

class Announcement extends Model
{
    use HasFactory;

protected $fillable = [
    'title',
    'content',
    'link',
    'attachment',
    'user_id',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(AnnouncementLike::class);
    }

    public function isLikedByUser($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function comments()
    {
        return $this->hasMany(AnnouncementComment::class)->latest();
    }


}
