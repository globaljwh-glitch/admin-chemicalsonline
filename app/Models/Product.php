<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'slug',
        'variant',
        'price',
        'sku',
        'vendor',
        'option_1',
        'option_2',
        'option_3',
        'status',
        'product_no',
        'retired_product_no',
        'supplier',
        'cas_no',
        'synonyms',
        'applications',
        'characteristics',
        'recommended_use',
        'grade',
        'form',
        'prohibited_uses',
        'appearance',
        'auto_ignition_temperature',
        'boiling_point',
        'color',
        'density',
        'flash_point',
        'kinematic_viscosity',
        'lower_explosion_limit',
        'melting_point',
        'odor',
        'partition_coefficient',
        'ph_value',
        'relative_density',
        'relative_vapor_density',
        'upper_explosion_limit',
        'vapor_pressure',
        'type',
        'solubility_water',
        'dynamic_viscosity',
        'evaporation_rate',
        'freezing_point',
        'odor_threshold',
        'inci',
        'benefits'
    ];

    protected $appends = ['image_url'];
    

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories', 'product_id', 'category_id')
            ->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function documents()
    {
        return $this->hasMany(ProductDocument::class);
    }

    public function image()
    {
        return $this->hasOne(ProductImage::class)->oldest();
    }

    public function getImageUrlAttribute()
    {
        if ($this->relationLoaded('image') && $this->image) {
            return $this->image->full_url;
        }

        return asset('storage/products/no-image.png');
    }
}
