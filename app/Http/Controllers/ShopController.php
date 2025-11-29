<?php namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Item;
use App\HardwareCategory;
use Yajra\Datatables\Datatables;
class ShopController extends Controller {


	
    public function __construct()
    {
        $this->middleware('auth');
    }

    
    public function index()
    {
        $categories = HardwareCategory::all();
        return view('shop.index', compact('categories'));
    }

		
	  public function getData(Request $request)
    {
        $items = Item::with('category')->select('items.*');

        
        if ($request->has('category_id') && $request->category_id != '') {
            $items->where('category_id', $request->category_id);
        }

        return Datatables::of($items)
            ->addColumn('category_name', function($item){
                return $item->category ? $item->category->category : 'No Category';
            })
            ->addColumn('action', function($item){
                return '<button class="btn btn-sm btn-dark addToCart" data-id="'.$item->id.'">Add to Cart</button>';
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value'] != '') {
                    $search = $request->search['value'];
                    $query->where(function($q) use ($search) {
                        $q->where('item_name', 'like', "%{$search}%")
                          ->orWhere('brand', 'like', "%{$search}%")
                          ->orWhere('unit', 'likr', "%{$search}%")
                          ->orWhere('price', 'like', "%{$search}%")
                          ->orWhereHas('category', function($q2) use ($search) {
                              $q2->where('category', 'like', "%{$search}%");
                          });
                    });
                }
            })
            ->escapeColumns([])
            ->make(true);
    }
    
}