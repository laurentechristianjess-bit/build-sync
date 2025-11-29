<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EstimatedOrder;
use App\Item;
use App\Receipt;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Auth;

class EstimateOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('estimate-order.index');
    }

    public function addItem(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()]);
        }

        $item = Item::find($request->item_id);
        if (!$item) {
            return response()->json(['error' => 'Item not found!']);
        }

        $order = EstimatedOrder::where('user_id', Auth::id())
                               ->where('item_id', $item->id)
                               ->first();

        if ($order) {
            $order->quantity += $request->quantity;
            $order->save();
        } else {
            $order = EstimatedOrder::create([
                'user_id'   => Auth::id(),   
                'item_id'   => $item->id,
                'item_name' => $item->item_name,
                'item_description' => $item->item_description,
                'brand'     => $item->brand,
                'cost_price' => $item->cost_price,
                'unit'      => $item->unit,
                'price'     => $item->price,
                'quantity'  => $request->quantity
            ]);
        }

        return response()->json(['success' => 'Item added to estimated order!', 'item' => $order]);
    }

    
        public function getData(Request $request)
    {
        $query = EstimatedOrder::where('user_id', Auth::id());

       
        if ($request->has('selected_ids')) {
            $query->whereIn('id', $request->selected_ids);
        }

        return Datatables::of($query)
            ->addColumn('action', function($item){
                return '<button class="btn btn-sm btn-danger removeBtn" data-id="'.$item->id.'">Remove</button>';
            })
            ->editColumn('total', function($item){
                return $item->price * $item->quantity;
            })
            ->make(true);
    }
       
            public function removeItem($id)
        {
            $order = EstimatedOrder::where('user_id', Auth::id())->where('id', $id)->first();
            if ($order) {
                $order->delete();
                return response()->json(['success' => 'Item removed!']);
            }
            return response()->json(['error' => 'Item not found!']);
        }

        
        public function placeOrder(Request $request)
    {
        try {
            $itemIds = $request->input('item_ids', []);

            if (empty($itemIds)) {
                return response()->json(['error' => 'No items selected.']);
            }

            // Get selected estimated orders
            $orders = \App\EstimatedOrder::where('user_id', \Auth::id())
                                        ->whereIn('id', $itemIds)
                                        ->get();

            if ($orders->isEmpty()) {
                return response()->json(['error' => 'Selected items not found.']);
            }

            // Calculate total
            $totalAmount = $orders->sum(function($o) {
                return $o->price * $o->quantity;
            });

           
            $receipt = \App\Receipt::create([
                'user_id' => \Auth::id(),
                'ordered_date' => \Carbon\Carbon::now(),
                'status' => 'Reviewing', // Will be changed to 'Approved' later
                'total_amount' => $totalAmount,
            ]);

        
            return response()->json([
                'success' => 'Order placed successfully! Awaiting approval.',
                'receipt_id' => $receipt->id
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to place order: ' . $e->getMessage()]);
        }
    }
}
