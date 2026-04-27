<?php

namespace App\Models;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\SaleFactory> */
    use HasFactory, SoftDeletes;
    protected $table = 'orders';
    protected $primaryKey = 'order_id';

        protected $fillable = [
            //fields
            'order_status',
            'total_price',
            'total_amount',
            'order_date',
            // foreign keys
            'user_id',
        ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

      public function orderItems()
      {
          return $this->hasMany(OrderItem::class, 'order_id');
      }

}
