<?php

namespace App\Http\Controllers\Panel\Inventory;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $items = StockItem::where('property_id', app('current_property')->id)->paginate(50);

        return view('panel.inventory.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku' => 'required|string|max:32',
            'name' => 'required|string',
            'category' => 'required|string',
            'uom' => 'nullable|string',
            'reorder_point' => 'nullable|numeric',
        ]);
        StockItem::create($data + ['property_id' => app('current_property')->id]);

        return back();
    }

    public function recordMovement(Request $request)
    {
        $data = $request->validate([
            'stock_item_id' => 'required|integer|exists:stock_items,id',
            'movement_type' => 'required|in:in,out,adjust,transfer',
            'qty' => 'required|numeric|min:0.01',
            'unit_cost' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);
        $propertyId = app('current_property')->id;
        \DB::transaction(function () use ($data, $request, $propertyId) {
            $item = StockItem::where('property_id', $propertyId)->lockForUpdate()->findOrFail($data['stock_item_id']);
            StockMovement::create($data + ['performed_by_user_id' => $request->user()?->id]);
            $sign = in_array($data['movement_type'], ['out', 'transfer']) ? -1 : 1;
            if ($sign < 0) {
                $item->decrement('current_qty', $data['qty']);
            } else {
                $item->increment('current_qty', $data['qty']);
            }
        });

        return back();
    }
}
