<?php
namespace App\Http\Controllers;

use App\Models\Furniture;
use App\Models\Order;
use App\Models\SuratJalan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSales = Order::where('status', 'selesai')->sum('total_harga');
        $orders = Order::with(['user', 'furniture'])->latest()->take(5)->get();
        return view('admin.dashboard', compact('totalSales', 'orders'));
    }

    // CRUD Furniture
    public function indexFurniture()
    {
        $furnitures = Furniture::all();
        return view('admin.furniture.index', compact('furnitures'));
    }

    public function storeFurniture(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image'
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('furniture', 'public');
        }

        Furniture::create($validated);
        return back()->with('success', 'Furniture berhasil ditambah.');
    }

    public function updateFurniture(Request $request, Furniture $furniture)
    {
        $furniture->update($request->all());
        return back()->with('success', 'Furniture berhasil diubah.');
    }

    public function destroyFurniture(Furniture $furniture)
    {
        $furniture->delete();
        return back()->with('success', 'Furniture berhasil dihapus.');
    }

    // Menu Surat Jalan
    public function indexSuratJalan()
    {
        $suratJalans = SuratJalan::with('order.user')->get();
        return view('admin.surat-jalan.index', compact('suratJalans'));
    }
}