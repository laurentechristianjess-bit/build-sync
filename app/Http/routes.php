<?php




/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::get('/', 'WelcomeController@index');

Route::get('home', 'HomeController@index');

Route::get('/auth/login', 'Auth\AuthController@index');
Route::post('/auth/login', 'Auth\AuthController@login');
Route::get('/logout', 'Auth\AuthController@getLogout');





Route::controllers([
	'auth' => 'Auth\AuthController',
	'password' => 'Auth\PasswordController',
]);


/*Shop*/
Route::get('/shop', 'ShopController@index');
Route::get('/shop/data', 'ShopController@getData');  

/*Receipt*/
Route::get('/receipt', 'ReceiptController@index');
Route::get('/receipt/data', 'ReceiptController@getData');
Route::get('receipts/pdf/{id}', 'ReceiptController@viewPDF');

/*Estimated-order*/
Route::get('/estimate-order', 'EstimateOrderController@index');
Route::get('/estimate-order/data', 'EstimateOrderController@getData');
Route::post('/estimate-order/add', 'EstimateOrderController@addItem');
Route::delete('/estimate-order/remove/{id}', 'EstimateOrderController@removeItem');
Route::post('/estimate-order/place', 'EstimateOrderController@placeOrder');


/*Client*/
Route::get('/add-client', 'AddClientController@index');
Route::post('/add-client', 'AddClientController@addClient');
Route::get('/add-client/data', 'AddClientController@getData');
Route::delete('add-client/delete/{id}', 'AddClientController@delete');
Route::get('add-client/edit/{id}', 'AddClientController@edit');
Route::post('add-client/update/{id}', 'AddClientController@update');



/*Add-Item*/
Route::get('add-item', 'AddItemController@index');
Route::get('add-item/data', 'AddItemController@getData');
Route::post('add-item', 'AddItemController@store');
Route::get('add-item/edit/{id}', 'AddItemController@edit');
Route::post('add-item/update/{id}', 'AddItemController@update');
Route::delete('add-item/delete/{id}', 'AddItemController@destroy');
Route::post('add-category', 'AddItemController@addCategory');
Route::post('add-item/delete-multiple', 'AddItemController@deleteMultiple');

/*View-Order*/

Route::get('/view-order', 'ViewOrderController@index');
Route::get('/view-order/data', 'ViewOrderController@getData');
Route::post('/view-order/approve/{id}', 'ViewOrderController@approve');
Route::post('/view-order/reject/{id}', 'ViewOrderController@reject');
Route::delete('/view-order/delete/{id}', 'ViewOrderController@delete');
Route::get('/view-order/view/{id}', 'ViewOrderController@viewOrder');
Route::get('/view-order/pdf/{id}', 'ViewOrderController@downloadPDF');
Route::get('view-order/pdf/view/{id}', 'ViewOrderController@downloadPDF');


/*message*/
Route::get('/message', 'MessageController@index');
Route::get('/messages/{id}', 'MessageController@show');
Route::delete('/messages/delete/{id}', 'MessageController@delete');

/*product-inventory*/
Route::get('/product-inventory', 'ProductInventoryController@profitDashboard');