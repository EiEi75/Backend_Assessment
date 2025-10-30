<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name','sku','price','stock'];
    protected $casts = ['price' => 'decimal:2'];

    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
