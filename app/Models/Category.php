<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'parent_id'];

    // Auto-generate slug from name
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = static::generateUniqueSlug($category->name);
        });

        static::updating(function ($category) {
            $category->slug = static::generateUniqueSlug($category->name);
        });
    }
    public static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;

        $count = 1;

        // check if slug already exists
        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
    // Parent Category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Child Categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->with('children');
    }
    // Category ↔ Products (many-to-many)
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_categories');
    }
    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id')->with('subcategories');

    }
     public function getAllChildrenIds()
    {
        $ids = collect([]);

        foreach ($this->children as $child) {
            $ids->push($child->id);
            $ids = $ids->merge($child->getAllChildrenIds());
        }

        return $ids;
    }

}
