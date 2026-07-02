<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\BatchInbound;
use App\Models\Rack;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InboundController extends Controller
{
    // List inbound transactions (batch masuk)
    public function index()
    {
        $inbounds = BatchInbound::with(['product', 'purchaseOrder', 'rack'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('inbound.index', compact('inbounds'));
    }

    // Tampilkan form penerimaan barang
    public function create(Request $request)
    {
        $po_id      = $request->query('po_id');
        $selectedPo = null;
        $poDetails  = collect();

        if ($po_id) {
            $selectedPo = PurchaseOrder::with(['supplier', 'details.product'])->find($po_id);

            if (!$selectedPo) {
                return redirect()->route('inbound.create')->with('error', 'PO tidak ditemukan.');
            }

            if ($selectedPo->status !== 'Approved') {
                return redirect()->route('inbound.create')
                    ->with('error', 'Akses Ditolak: PO ini belum disetujui Owner (status: ' . $selectedPo->status . ').');
            }

            // Filter hanya item yang belum terpenuhi seluruhnya
            $poDetails = PurchaseOrderDetail::with('product')
                ->where('po_id', $po_id)
                ->get()
                ->filter(fn($d) => ($d->qty_pesan - $d->qty_diterima) > 0);
        }

        // Daftar PO yang sudah Approved dan belum selesai
        $approvedPos = PurchaseOrder::where('status', 'Approved')
            ->whereHas('details', function ($q) {
                $q->whereColumn('qty_pesan', '>', 'qty_diterima');
            })
            ->with('supplier')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('inbound.create', compact('approvedPos', 'selectedPo', 'poDetails'));
    }

    // Proses penerimaan barang masuk
    public function store(Request $request)
    {
        $request->validate([
            'po_id'                      => 'required|exists:t_purchase_orders,id',
            'items'                      => 'required|array|min:1',
            'items.*.produk_id'          => 'required|exists:m_products,kode_produk',
            'items.*.qty_terima'         => 'required|integer|min:1',
            'items.*.batch_number'       => 'required|string|unique:t_batch_inbounds,batch_number',
            'items.*.expired_date'       => 'required|date|after:today',
        ]);

        $po = PurchaseOrder::findOrFail($request->po_id);

        if ($po->status !== 'Approved') {
            return redirect()->back()->with('error', 'Akses Ditolak: PO ini belum disetujui Owner.');
        }

        $itemsData = $request->items;

        // 1. Validasi jumlah penerimaan vs sisa pesanan
        foreach ($itemsData as $item) {
            $poDetail = PurchaseOrderDetail::where('po_id', $po->id)
                ->where('produk_id', $item['produk_id'])
                ->first();

            if (!$poDetail) {
                return redirect()->back()->withInput()
                    ->with('error', 'Produk ' . $item['produk_id'] . ' tidak ada dalam PO ini.');
            }

            $remaining = $poDetail->qty_pesan - $poDetail->qty_diterima;
            if ((int)$item['qty_terima'] > $remaining) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Gagal: Jumlah penerimaan untuk "' . $poDetail->product->nama_produk .
                    '" melebihi sisa pesanan (Sisa: ' . $remaining . ', Diinput: ' . $item['qty_terima'] . ').'
                );
            }
        }

        DB::beginTransaction();
        try {
            foreach ($itemsData as $item) {
                $qty = (int)$item['qty_terima'];

                // Cari rak dengan ruang terbanyak
                $recommendedRack = Rack::orderByRaw('(kapasitas_maksimum_volume - kapasitas_terpakai) DESC')->first();

                if (!$recommendedRack || ($recommendedRack->kapasitas_maksimum_volume - $recommendedRack->kapasitas_terpakai) < $qty) {
                    throw new \Exception('Kapasitas rak gudang tidak mencukupi untuk ' . $qty . ' unit. Tambah rak atau kurangi jumlah.');
                }

                // Simpan batch inbound
                BatchInbound::create([
                    'batch_number'    => $item['batch_number'],
                    'produk_id'       => $item['produk_id'],
                    'po_id'           => $po->id,
                    'rak_id'          => $recommendedRack->kode_rak,
                    'expired_date'    => $item['expired_date'],
                    'stok_awal_batch' => $qty,
                    'stok_sisa_batch' => $qty,
                ]);

                // Update qty_diterima di PO detail
                PurchaseOrderDetail::where('po_id', $po->id)
                    ->where('produk_id', $item['produk_id'])
                    ->increment('qty_diterima', $qty);

                // Update kapasitas rak
                $recommendedRack->increment('kapasitas_terpakai', $qty);
            }

            // Cek apakah semua item PO sudah terpenuhi
            $stillOpen = PurchaseOrderDetail::where('po_id', $po->id)
                ->whereColumn('qty_pesan', '>', 'qty_diterima')
                ->exists();

            if (!$stillOpen) {
                $po->status = 'Completed';
                $po->save();
            }

            DB::commit();
            return redirect()->route('inbound.index')
                ->with('success', 'Barang masuk berhasil didaftarkan dan ditempatkan di rak gudang.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
