<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model {
    protected $fillable = [
        'user_id',
        'ordered_date',
        'status',
        'total_amount',
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    // ✅ This is the critical part
    public function items()
    {
        return $this->hasMany(ReceiptItem::class);
    }

}
