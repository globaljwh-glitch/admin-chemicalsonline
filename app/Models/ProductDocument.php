<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDocument extends Model
{
    use HasFactory;
protected $table = 'product_documents';
    protected $fillable = [
        'product_id',
        'document_type',   // 1 = Technical, 2 = Product
        'name',
        'file',
        'status',           // 1 = Active, 2 = Inactive
    ];
}
