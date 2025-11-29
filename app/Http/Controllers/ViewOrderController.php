<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Receipt;
use App\Message;
use PDF;
use Yajra\Datatables\Datatables;

class ViewOrderController extends Controller
{
    public function index()
    {
        return view('view-order.index');
    }

    public function getData()
    {
        $orders = Receipt::with('user')->select('receipts.*');

        return Datatables::of($orders)
            ->addColumn('customer_name', function ($order) {
                return $order->user
                    ? $order->user->first_name . ' ' . $order->user->last_name
                    : 'N/A';
            })
            ->addColumn('action', function ($order) {
                return '
                   <div class="d-flex flex-wrap gap-2 mab-3">
                    <button class="btn btn-info btn-sm viewBtn" data-id="' . $order->id . '">View Order</button>
                    <button class="btn btn-success btn-sm approveBtn" data-id="' . $order->id . '">Approve</button>
                    <button class="btn btn-danger btn-sm deleteBtn" data-id="' . $order->id . '">Delete</button>
                    <button class="btn btn-warning btn-sm rejectBtn" data-id="' . $order->id . '">Reject</button>
                   </div>
                ';
            })
            ->editColumn('ordered_date', function ($order) {
                return \Carbon\Carbon::parse($order->ordered_date)->format('Y-m-d');
            })
            ->escapeColumns([])
            ->make(true);
    }

        public function approve($id)
    {
        $receipt = Receipt::with('user')->findOrFail($id);

        
        $receipt->status = 'Approved';
        $receipt->save();
        $orders = \App\EstimatedOrder::where('user_id', $receipt->user_id)->get();

    
        foreach ($orders as $order) {
            $receipt->items()->create([
                'item_id' => $order->item_id,
                'item_name' => $order->item_name,
                'item_description' => $order->item_description,
                'brand' => $order->brand,
                'unit' => $order->unit,
                'cost_price' => $order->cost_price,
                'price' => $order->price,
                'quantity' => $order->quantity,
                'total' => $order->price * $order->quantity,
            ]);
        }

        
        \App\EstimatedOrder::where('user_id', $receipt->user_id)->delete();

        
        $pdf = \PDF::loadView('view-order.pdf', ['receipt' => $receipt])
                    ->setPaper('A4', 'portrait');

        $fileName = 'Receipt_' . $receipt->id . '.pdf';
        $savePath = public_path('receipts/' . $fileName);

        if (!file_exists(public_path('receipts'))) {
            mkdir(public_path('receipts'), 0775, true);
        }

        $pdf->save($savePath);

        $link = url('receipts/' . $fileName);

       
        \App\Message::create([
            'user_id' => $receipt->user_id,
            'title'   => 'Your Order Has Been Approved!',
            'body'    => 'Hello ' . $receipt->user->first_name . ', your order has been approved.',
            'link'    => $link,
            'is_read' => 0,
        ]);

        return response()->json(['success' => 'Order approved and receipt items added!']);
    }

    public function reject($id)
    {
        $receipt = Receipt::find($id);
        if ($receipt) {
            $receipt->status = 'Rejected';
            $receipt->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }

    public function delete($id)
    {
        $order = Receipt::findOrFail($id);
        $order->delete();
        return response()->json(['success' => 'Order deleted successfully!']);
    }

    public function viewOrder($id)
    {
        $receipt = Receipt::with(['items', 'user'])->findOrFail($id);

        $data = [
            'id' => $receipt->id,
            'customer_name' => $receipt->user
                ? $receipt->user->first_name . ' ' . $receipt->user->last_name
                : 'N/A',
            'ordered_date' => \Carbon\Carbon::parse($receipt->ordered_date)->format('Y-m-d'),
            'status' => $receipt->status,
            'total_amount' => number_format($receipt->total_amount, 2),
            'items' => $receipt->items->map(function ($item) {
                return [
                    'name' => $item->item_name,
                    'brand' => $item->brand,
                    'unit'  => $item->unit,
                    'description' => $item->item_description,
                    'quantity' => $item->quantity,
                    'cost_price' => $item->cost_price,
                    'price' => (float) $item->price,
                    'subtotal' => (float) $item->total,
                ];
            })->values(),
        ];

        return response()->json(['success' => true, 'data' => $data]);
    }

   
    public function downloadPDF($id, $download = false)
    {
        $receipt = Receipt::with(['items', 'user'])->findOrFail($id);
        $pdf = PDF::loadView('view-order.pdf', compact('receipt'))->setPaper('A4', 'portrait');

        if ($download) {
            return $pdf->download('Receipt_' . $receipt->id . '.pdf');
        }
        return $pdf->stream('Receipt_' . $receipt->id . '.pdf');
    }
}
