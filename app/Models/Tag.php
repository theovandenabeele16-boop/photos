<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tags';
    public $timestamps = false;
    protected $fillable = ['nom'];

    public function photos() {
        return $this->belongsToMany(Photo::class, 'possede_tag');
    }
}