<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;


    protected $fillable=[
        'name',
        'description',
    ];


    public function post()
    {
        return $this->hasMany(Post::class,"category_post","category_id","post_id");
    }


}
