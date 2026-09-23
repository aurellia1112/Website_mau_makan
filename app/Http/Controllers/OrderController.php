<?php

namespace App\Http\Controllers;

//Import model yang dibutuhkan
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Menampilkan katalog makanan untuk pelanggan.
     */
    public function index()
    {
        $foods = Food::all();

        return view('customer.index', compact('foods'));
    }

    /**
     * Memproses checkout pesanan pelanggan.
     */
    public function store(Request $request)
    {
        // Validasi data pemesan dan item yang dipilih
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number'  => 'required|integer|min:1',
            'items'         => 'required|array',
            'items.*'       => 'nullable|integer|min:0',
        ]);

        // Ambil hanya menu yang jumlahnya lebih dari 0
        $orderedItems = array_filter(
            $request->items,
            fn($qty) => $qty > 0
        );

        // Jika tidak ada menu yang dipilih
        if (empty($orderedItems)) {
            return back()->with(
                'error',
                'Pilih minimal satu menu makanan!'
            );
        }

        // Gunakan transaction agar data aman
        DB::beginTransaction();

        try {

            // ==========================================
            // 1. SIMPAN DATA ORDER
            // ==========================================

            // membuat order baru dengan status pending
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'table_number'  => $request->table_number,
                'total_price'   => 0,
                'status'        => 'pending',
            ]);

            $totalPrice = 0;

            // ==========================================
            // 2. SIMPAN DETAIL ORDER
            // ==========================================

            // Loop melalui setiap item yang dipesan
            foreach ($orderedItems as $foodId => $quantity) {

                // Cari makanan berdasarkan ID
                $food = Food::findOrFail($foodId);

                // Hitung subtotal
                $subtotal = $food->price * $quantity;

                // Tambahkan ke total keseluruhan
                $totalPrice += $subtotal;

                // Simpan detail pesanan
                OrderDetail::create([
                    'order_id' => $order->id,
                    'food_id'  => $food->id,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);
            }

            // ==========================================
            // 3. UPDATE TOTAL HARGA ORDER
            // ==========================================

            $order->update([
                'total_price' => $totalPrice,
            ]);

            // ==========================================
            // 4. COMMIT TRANSACTION
            // ==========================================

            DB::commit();

            // ==========================================
            // 5. KEMBALI KE HALAMAN MENU
            // ==========================================

            return redirect()
                ->route('customer.index')
                ->with(
                    'success',
                    'Pesanan berhasil dibuat! Nomor Meja: '
                    . $order->table_number
                );

        } catch (\Exception $e) {

            // Batalkan semua perubahan jika terjadi error
            DB::rollBack();

            return back()->with(
                'error',
                'Gagal memproses pesanan: ' . $e->getMessage()
            );
        }
    }

    /**
     * Menampilkan rekap pesanan di Dashboard Admin.
     */
    public function adminDashboard()
    {
        // Ambil semua pesanan terbaru
        // beserta detail makanan
        $orders = Order::with('orderDetails.food')
            ->latest()
            ->get();

        return view('dashboard', compact('orders'));
    }

    /**
     * Update status pesanan oleh Admin.
     */
    public function updateStatus(Request $request, $id)
    {
        // ==========================================
        // VALIDASI STATUS
        // ==========================================

        $request->validate([
            'status' => 'required|in:pending,processing,ready,completed,cancelled',
        ]);

        // ==========================================
        // CARI ORDER
        // ==========================================

        $order = Order::findOrFail($id);

        // ==========================================
        // UPDATE STATUS
        // ==========================================

        $order->update([
            'status' => $request->status,
        ]);

        // ==========================================
        // KEMBALI KE DASHBOARD
        // ==========================================

        return back()->with(
            'success',
            'Status pesanan #' . $order->id .
            ' berhasil diperbarui!'
        );
    }
}