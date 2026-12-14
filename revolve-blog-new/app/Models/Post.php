<?php

namespace App\Models;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $fillable=[
        'title',
        'content',

    ];

    public function category()
    {
        return $this->belongsToMany(Category::class,"category_post","post_id","category_id");
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
