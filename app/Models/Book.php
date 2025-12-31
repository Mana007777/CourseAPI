<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title','author','description','price','thumbnail',
        'category_id','downloads','published_date','file_url','status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
