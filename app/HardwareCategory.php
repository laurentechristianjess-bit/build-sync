<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class HardwareCategory extends Model {

	 protected $fillable = [
        'category',
        'subcategory',
    ];

    public function items()
    {
        return $this->hasMany(Item::class, 'category_id');
    }

}
