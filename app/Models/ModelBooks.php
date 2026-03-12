<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ModelBooks;
use App\Models\ModelReviews;

class ModelBooks extends Model
{

    protected $table = 'books';

    public function reviews()
    {
        return $this->hasMany(ModelReviews::class, 'book_id');
    }

    public $timestamps = false;

    protected $fillable = [
        
          'book_name',
          'book_author',
          'book_year',
          'book_genre'
    ];
}
