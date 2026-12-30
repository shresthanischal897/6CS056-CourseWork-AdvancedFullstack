<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'description',
        'isbn',
        'cover_url',
        'page_count',
        'published_date',
        'google_books_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function readingLists()
    {
        return $this->hasMany(ReadingList::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}