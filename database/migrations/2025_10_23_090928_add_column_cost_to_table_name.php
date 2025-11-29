<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnCostToTableName extends Migration {

	
		public function up()
	{
		Schema::table('estimated_orders', function(Blueprint $table)
		{
			$table->string('cost_price')->nullable()->after('unit');
		});
	}
	public function down()
	{
		Schema::table('estimated_orders', function(Blueprint $table)
		{
			$table->dropColumn('cost_price');
		});
	}

}
