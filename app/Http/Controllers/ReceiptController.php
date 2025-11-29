<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Receipt; 
use App\User;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;

class ReceiptController extends Controller {


	public function __construct()
	{
		$this->middleware('auth');
	}

	public function index(){



		return view('receipt.index');
	}
	  public function getData()
    {
        
        $receipts = Receipt::where('user_id', Auth::id());
        

        return Datatables::of($receipts)
            ->addColumn('action', function ($receipt) {
                return '<button class="btn btn-sm btn-dark viewPDF" data-id="' . $receipt->id . '">View Receipt</button>';
            })
            ->editColumn('ordered_date', function ($receipt) {
                return \Carbon\Carbon::parse($receipt->ordered_date)->format('Y-m-d');
            })
            ->escapeColumns([])
            ->make(true);
    }
        public function viewPDF($id)
    {
        $receipt = Receipt::with(['items', 'user'])->findOrFail($id);

        return response()->json([
            'customer_name' => $receipt->user ? $receipt->user->first_name . ' ' . $receipt->user->last_name : 'N/A',
            'ordered_date' => \Carbon\Carbon::parse($receipt->ordered_date)->format('Y-m-d'),
            'status' => $receipt->status,
            'total_amount' => number_format($receipt->total_amount, 2),
            'items' => $receipt->items->map(function($item) {
                return [
                    'name' => $item->item_name,
                    'brand' => $item->brand,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->total
                ];
            })
        ]);
    }
}