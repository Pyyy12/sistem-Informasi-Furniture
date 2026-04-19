<?php
namespace App\Http\Controllers;

use App\Models\Furniture;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $furnitures = Furniture::where('stok', '>', 0)->get();
        return view('welcome', compact('furnitures'));
    }

    public function buy(Request $request)
    {
        $furniture = Furniture::findOrFail($request->furniture_id);

        Order::create([
            'user_id' => Auth::id(),
            'furniture_id' => $furniture->id,
            'jumlah' => $request->jumlah,
            'total_harga' => $furniture->harga * $request->jumlah,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pesanan berhasil dibuat!');
    }
}