<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category_product;
use App\Models\TransaksiPenjualan;
use App\Models\Member; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index(): View
    {
        // Statistik untuk dashboard atas
        $pendapatanHariIni = TransaksiPenjualan::whereDate('created_at', today())->sum('total_harga');
        $jumlahTransaksiHariIni = TransaksiPenjualan::whereDate('created_at', today())->count();
        $rataRataOrder = $jumlahTransaksiHariIni > 0 ? $pendapatanHariIni / $jumlahTransaksiHariIni : 0;

        // Load relasi member agar bisa menampilkan nama member dan detail produk di tabel/popup
        $transaksis = TransaksiPenjualan::with(['details.product', 'member'])->latest()->paginate(10);
        
        return view('transaksi.index', compact(
            'transaksis', 
            'pendapatanHariIni', 
            'jumlahTransaksiHariIni',
            'rataRataOrder'
        ));
    }

    public function create(): View
    {
        $products = Product::orderBy('title')->get();
        $categories = Category_product::all();
        // Ambil member aktif untuk pilihan di dropdown kasir
        $members = Member::where('status', 'Active')->orderBy('name')->get(); 
        
        return view('transaksi.create', compact('products', 'categories', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_kasir'        => 'required|string|max:50',
            'metode_pembayaran' => 'required|in:Cash,QRIS,Card',
            'member_id'         => 'nullable|exists:members,id', 
            'products'          => 'required|array|min:1',
            'products.*.id'     => 'required|integer|exists:products,id',
            'products.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // Generate Nomor Invoice Otomatis: INV-YYYYMMDD-Urutan
            $countToday = TransaksiPenjualan::whereDate('created_at', today())->count() + 1;
            $invoiceId = 'INV-' . date('Ymd') . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

            $transaksi = new TransaksiPenjualan();
            $transaksi->nama_kasir = $request->nama_kasir;
            $transaksi->member_id = $request->member_id; 
            $transaksi->nama_pembeli = $request->nama_pembeli;
            $transaksi->metode_pembayaran = $request->metode_pembayaran;
            // Jika Anda menambahkan kolom invoice_id di database, gunakan line ini:
            // $transaksi->invoice_id = $invoiceId; 
            $transaksi->total_harga = 0;
            $transaksi->save();

            $grandTotal = 0;
            foreach ($request->products as $productData) {
                $product = Product::find($productData['id']);
                $subtotal = $product->price * $productData['jumlah'];
                
                $transaksi->details()->create([
                    'id_product' => $product->id,
                    'jumlah_pembelian' => $productData['jumlah'],
                    'subtotal_harga' => $subtotal,
                ]);
                $grandTotal += $subtotal;
            }

            $transaksi->total_harga = $grandTotal;
            $transaksi->save();

            // === LOGIKA POIN MEMBER ===
            if ($request->member_id) {
                $member = Member::find($request->member_id);
                // Rumus: Setiap kelipatan Rp 10.000 dapat 1 Poin
                $poinBaru = floor($grandTotal / 10000);
                if ($poinBaru > 0) {
                    $member->increment('points', $poinBaru);
                }
            }
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi Berhasil! Poin member telah diperbarui.');
    }

    public function show(string $id): View
    {
        $transaksi = TransaksiPenjualan::with(['details.product', 'member'])->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        // Validasi
        $request->validate([
            'nama_kasir' => 'required|string|max:50',
            'metode_pembayaran' => 'required|in:Cash,QRIS,Card',
            'member_id' => 'nullable|exists:members,id',
            'products' => 'nullable|array',
        ]);
        
        DB::transaction(function () use ($request, $id) {
            $transaksi = TransaksiPenjualan::findOrFail($id);
            
            // Catatan: Mengubah total harga pada transaksi yang sudah ada 
            // idealnya harus menghitung ulang (revert & re-add) poin member.
            // Namun untuk tahap awal, kita update data dasarnya saja.
            $transaksi->update([
                'nama_kasir' => $request->nama_kasir,
                'member_id' => $request->member_id,
                'nama_pembeli' => $request->nama_pembeli,
                'metode_pembayaran' => $request->metode_pembayaran
            ]);

            if ($request->has('products')) {
                $transaksi->details()->delete(); 
                $grandTotal = 0;
                foreach ($request->products as $productData) {
                    $product = Product::find($productData['id']);
                    $subtotal = $product->price * $productData['jumlah'];
                    $transaksi->details()->create([
                        'id_product' => $product->id,
                        'jumlah_pembelian' => $productData['jumlah'],
                        'subtotal_harga' => $subtotal,
                    ]);
                    $grandTotal += $subtotal;
                }
                $transaksi->total_harga = $grandTotal;
                $transaksi->save();
            }
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui!');
    }
    
    public function destroy(string $id): RedirectResponse
    {
        $transaksi = TransaksiPenjualan::findOrFail($id);
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}