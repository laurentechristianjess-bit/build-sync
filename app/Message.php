<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class Message extends Model {

	 protected $fillable = ['user_id', 'title', 'body', 'link', 'is_read'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

	public function latestReceipt()
	{
		return $this->hasOne('App\Receipt', 'user_id', 'user_id')
					->where('status', 'Approved')
					->latest('ordered_date');
	}

}
