<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ModelBooks;
use App\Models\ModelReviews;

class ModelReviews extends Model
{
    protected $table = 'reviews';

    public function book()
    {
        return $this->belongsTo(ModelBooks::class, 'book_id');
    }

    public $timestamps = false;

    protected $fillable = [
          'book_id',
          'comment',
          'rating'
    ];
}
