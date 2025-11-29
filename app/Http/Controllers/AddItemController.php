<?php namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Item;
use Validator;
use App\HardwareCategory;
use Yajra\Datatables\Datatables;

class AddItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // optional: remove if not using login
    }

    public function index()
    {
        $categories = HardwareCategory::all();
        return view('add-item.index', compact('categories'));
    }
	public function getData()
	{
		$items = Item::leftJoin('hardware_categories', 'items.category_id', '=', 'hardware_categories.id')
			->select([
				'items.id',
				'items.item_name',
				'items.item_description',
				'hardware_categories.category as category_name',
				'items.brand',
				'items.cost_price',
				'items.unit',
				'items.price',
			]);

		return Datatables::of($items)
			
			->addColumn('checkbox', function ($item) {
				return '<input type="checkbox" class="itemCheckbox" value="' . $item->id . '">';
			})

			
			->addColumn('action', function ($item) {
				return '
					<div class="d-flex justify-content-center gap-1">
						<button class="btn btn-sm bi bi-pencil-square editBtn" data-id="' . $item->id . '">
						</button>
						<button class="btn btn-sm bi bi-trash deleteBtn" data-id="' . $item->id . '">
						</button>
					</div>
				';
			})

			->escapeColumns([])
			->make(true);
	}


	public function store(Request $request)
	{
		
		$validator = Validator::make($request->all(), [
			'item_name' => 'required',
			'item_description' => 'required',
			'category_id' => 'required|exists:hardware_categories,id',
			'brand' => 'required',
			'unit' => 'required',
			'cost_price'=> 'required|numeric',
			'price' => 'required|numeric',
		]);

		// Check if validation fails
		if ($validator->fails()) {
			return response()->json([
				'error' => $validator->errors()->first(),
			], 422);
		}

		
		$item = Item::create([
			'item_name' => $request->item_name,
			'item_description' => $request->item_description,
			'category_id' => $request->category_id,
			'brand' => $request->brand,
			'unit' => $request->unit,
			'cost_price' => $request->cost_price,
			'price' => $request->price,
		]);

		return response()->json([
			'success' => 'Item added successfully!',
			'item' => $item
		]);
	}

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return response()->json($item);
    }

		public function update(Request $request, $id)
	{
		try {
			$item = Item::findOrFail($id);

			$item->update([
				'item_name' => $request->item_name,
				'item_description' => $request->item_description,
				'category_id' => $request->category_id,
				'brand' => $request->brand,
				'unit' => $request-> unit,
				'cost_price' => $request->cost_price,
				'price' => $request->price,
			]);

			return response()->json(['success' => 'Item updated successfully!']);
		} catch (\Exception $e) {
			return response()->json(['error' => $e->getMessage()]);
		}
	}

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted successfully!']);
    }

		public function addCategory(Request $request)
	{
		try {
			HardwareCategory::create([
				'category' => $request->category,
				'subcategory' => $request->subcategory,
			]);
			return response()->json(['success' => 'Category added successfully!']);
		} catch (\Exception $e) {
			return response()->json(['error' => $e->getMessage()]);
		}
	}
		public function deleteMultiple(Request $request)
	{
		$ids = $request->get('ids');

		if (!empty($ids)) {
			Item::whereIn('id', $ids)->delete();
			return response()->json(['message' => 'Selected items deleted successfully!']);
		}

		return response()->json(['message' => 'No items selected.']);
	}

}
