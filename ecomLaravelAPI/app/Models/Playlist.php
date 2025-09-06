<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Upload;



class Playlist extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'playlist_name'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }


    public function songs()
{
    return $this->belongsToMany(Upload::class, 'playlist_songs', 'playlist_id', 'upload_id')->withTimestamps();
}


}