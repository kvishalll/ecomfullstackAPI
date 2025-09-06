<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    //
    protected $fillable = [
    'title',
    'description',
    'music_file',
    'music_thumbnail',
];



public function users()
{
    return $this->belongsToMany(User::class, 'playlists', 'upload_id', 'user_id')->withTimestamps();
}

public function likedBy()
{
    return $this->belongsToMany(User::class, 'likes')->withTimestamps();
}

public function likes()
{
    return $this->hasMany(Like::class);
}

}
