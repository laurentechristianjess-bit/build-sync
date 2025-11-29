<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class ReceiptItem extends Model {
     protected $fillable = [
        'receipt_id',
        'item_name',
        'item_id',
        'item_description',
        'brand',
        'unit',
        'cost_price',
        'quantity',
        'price',
        'total',
    ];

    public function receipt()
    {
        return $this->belongsTo('App\Receipt', 'receipt_id', 'id');
    }

}
