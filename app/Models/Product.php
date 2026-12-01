<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'code';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $guarded = [];

    public function purchases()
    {
        return $this->belongsToMany(
            Purchase::class,
            'purchase_product',
            'code',
            'purchase_id',
            'code',
            'purchase_id'
        )->withPivot([
            'product_price',
            'product_quantity',
            'product_name'
        ]);
    }
}