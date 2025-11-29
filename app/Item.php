<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class Item extends Model {

	 protected $fillable = [
        'item_name',
        'item_description',
        'category_id',
        'brand',
        'unit',
        'cost_price',
        'price',
    ];

    public function category()
    {
        return $this->belongsTo(HardwareCategory::class, 'category_id');
    }

}
