<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $table = "albums";
    public $timestamps = false;
    protected $fillable = ['user_id', 'titre', 'creation'];

    public function photos() {
        return $this->hasMany(Photo::class, "album_id");
    }

    public function user() {   // renommé : users() -> user()
        return $this->belongsTo(User::class);
    }
}