<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class EstimatedOrder extends Model {

	protected $fillable = [
        'item_id', 'item_name', 'brand','unit','item_description', 'price','cost_price', 'quantity','user_id'
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
