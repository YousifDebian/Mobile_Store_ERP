<?php

namespace App\Models;

use App\models\OrderItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use SoftDeletes , HasFactory;
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    protected $fillable = [
        //fields
        'SKU',
        'name',
        'description',
        'cost_price',
        'quantity',
        // foreign keys
        'inventory_id',
    ];

     protected $dates = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'inventory_id');
    }

     public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }
}
