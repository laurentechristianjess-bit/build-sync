<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class ClientPassword extends Model {

	protected $table = 'client_passwords';
	protected $fillable = ['client_id', 'plain_password'];

}
