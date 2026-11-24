<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['name', 'slug', 'seo_title', 'seo_description', 'description', 'seo_content', 'canonical', 'html'];
}