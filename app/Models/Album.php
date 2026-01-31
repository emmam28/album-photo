<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'date_event',
        'is_public',
        'cover_image_path',
    ];
    public function photos(){
        return $this->hasMany(Photo::class);
    }
}
