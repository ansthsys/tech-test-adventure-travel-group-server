<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        "order_id",
        "product_name",
        "product_category",
        "product_price",
        "product_description",
        "product_image_url",
        "quantity",
        "total_price",
    ];

    public function Order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
}
