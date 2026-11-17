<?php

namespace App\Http\Controllers\Panel\Hk;

use App\Http\Controllers\Controller;
use App\Models\MinibarConsumption;
use App\Models\MinibarProduct;
use App\Models\MinibarStock;
use App\Models\Room;
use App\Services\Hk\MinibarService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MinibarController extends Controller
{
    public function __construct(protected MinibarService $svc) {}

    public function index()
    {
        $propertyId = app('current_property')->id;
        $products = MinibarProduct::where('property_id', $propertyId)->orderBy('name')->get();

        return view('panel.hk.minibar-products', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:beverage,snack,alcohol,other',
            'selling_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:32',
        ]);

        // HH-FIX: harga jual tidak boleh di bawah harga modal.
        if ((float) ($request->cost_price ?? 0) > 0 && (float) $request->selling_price < (float) $request->cost_price) {
            throw ValidationException::withMessages(['selling_price' => 'Harga jual tidak boleh di bawah harga modal.']);
        }

        MinibarProduct::create([
            'property_id' => app('current_property')->id,
            'name' => $request->name,
            'category' => $request->category,
            'selling_price' => $request->selling_price,
            'cost_price' => $request->cost_price ?? 0,
            'sku' => $request->sku,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Produk minibar berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $product = MinibarProduct::where('property_id', app('current_property')->id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:beverage,snack,alcohol,other',
            'selling_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:32',
            'is_active' => 'boolean',
        ]);

        // HH-FIX: harga jual tidak boleh di bawah harga modal.
        $newCost = $request->filled('cost_price') ? (float) $request->cost_price : (float) ($product->cost_price ?? 0);
        if ($newCost > 0 && (float) $request->selling_price < $newCost) {
            throw ValidationException::withMessages(['selling_price' => 'Harga jual tidak boleh di bawah harga modal.']);
        }

        $product->update($request->only(['name', 'category', 'selling_price', 'cost_price', 'sku', 'is_active']));

        return back()->with('success', 'Produk minibar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = MinibarProduct::where('property_id', app('current_property')->id)->findOrFail($id);
        $product->delete();

        return back()->with('success', 'Produk minibar berhasil dihapus.');
    }

    public function rooms()
    {
        $propertyId = app('current_property')->id;
        // HH-FIX: relasi minibarStocks + kolom number (bukan room_number).
        $rooms = Room::where('property_id', $propertyId)
            ->where('is_active', true)
            ->with(['roomType', 'minibarStocks' => fn ($q) => $q->with('product')])
            ->orderBy('number')
            ->get();
        $products = MinibarProduct::where('property_id', $propertyId)->where('is_active', true)->orderBy('name')->get();

        return view('panel.hk.minibar-rooms', compact('rooms', 'products'));
    }

    public function roomStock($id)
    {
        $propertyId = app('current_property')->id;
        $room = Room::where('property_id', $propertyId)->findOrFail($id);
        $stocks = MinibarStock::where('room_id', $id)->with('product')->get();
        $products = MinibarProduct::where('property_id', $propertyId)->where('is_active', true)->orderBy('name')->get();
        $consumptions = MinibarConsumption::where('room_id', $id)
            ->with(['product', 'reservation.primaryGuest'])
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return view('panel.hk.minibar-room-stock', compact('room', 'stocks', 'products', 'consumptions'));
    }

    public function record(Request $request)
    {
        $propertyId = app('current_property')->id;
        $request->validate([
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')->where('property_id', $propertyId)],
            'reservation_id' => ['required', 'integer', Rule::exists('reservations', 'id')->where('property_id', $propertyId)],
            'items' => 'required|array|min:1',
            // HH-FIX: hanya produk aktif milik properti ini yang bisa dikonsumsi.
            'items.*.product_id' => ['required', 'integer', Rule::exists('minibar_products', 'id')->where('property_id', $propertyId)->where('is_active', true)],
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $this->svc->recordConsumption(
            $request->room_id,
            $request->reservation_id,
            $request->items,
            (int) auth()->id()
        );

        return back()->with('success', 'Konsumsi minibar berhasil dicatat dan ditagihkan ke folio.');
    }

    public function restock(Request $request)
    {
        $request->validate([
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')->where('property_id', app('current_property')->id)],
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:minibar_products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $this->svc->restock($request->room_id, $request->items);

        return back()->with('success', 'Stok minibar berhasil diisi ulang.');
    }
}
