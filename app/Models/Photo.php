<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'date-event',
        'is_public',
        'cover_image_path',
        'path'
    ];
    public function album(){
        return $this->belongsTo(Album::class);
    }
}
