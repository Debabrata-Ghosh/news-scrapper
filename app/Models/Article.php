<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['source_id', 'author', 'title', 'description', 'url', 'published_at', 'category'];

    public function source()
    {
        return $this->belongsTo(Source::class);
    }
}
