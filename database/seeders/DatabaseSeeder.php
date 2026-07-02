<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Rack;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\BatchInbound;
use App\Models\Outbound;
use App\Models\OutboundDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $owner = User::firstOrCreate(['email' => 'owner@nexstock.com'], [
            'name' => 'Owner NexStock',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        $admin = User::firstOrCreate(['email' => 'admin@nexstock.com'], [
            'name' => 'Admin Gudang NexStock',
            'password' => Hash::make('password'),
            'role' => 'admin_gudang',
        ]);

        User::firstOrCreate(['email' => 'staff@nexstock.com'], [
            'name' => 'Staff Gudang NexStock',
            'password' => Hash::make('password'),
            'role' => 'staff_gudang',
        ]);

        // 2. Kategori
        $katMakanan = Category::firstOrCreate(['nama_kategori' => 'Makanan']);
        $katMinuman = Category::firstOrCreate(['nama_kategori' => 'Minuman']);
        $katSnack   = Category::firstOrCreate(['nama_kategori' => 'Snack & Camilan']);

        // 3. Rak Gudang
        $rak = [];
        $raks = [
            ['kode_rak' => 'RAK-A1', 'kapasitas_maksimum_volume' => 2000, 'kapasitas_terpakai' => 0],
            ['kode_rak' => 'RAK-A2', 'kapasitas_maksimum_volume' => 2000, 'kapasitas_terpakai' => 0],
            ['kode_rak' => 'RAK-B1', 'kapasitas_maksimum_volume' => 1500, 'kapasitas_terpakai' => 0],
            ['kode_rak' => 'RAK-B2', 'kapasitas_maksimum_volume' => 1500, 'kapasitas_terpakai' => 0],
            ['kode_rak' => 'RAK-C1', 'kapasitas_maksimum_volume' => 1000, 'kapasitas_terpakai' => 0],
        ];
        foreach ($raks as $r) {
            $rak[$r['kode_rak']] = Rack::firstOrCreate(['kode_rak' => $r['kode_rak']], [
                'kapasitas_maksimum_volume' => $r['kapasitas_maksimum_volume'],
                'kapasitas_terpakai'        => $r['kapasitas_terpakai'],
            ]);
        }

        // 4. Supplier
        $sup1 = Supplier::firstOrCreate(['nama_supplier' => 'PT Indofood Sukses Makmur'],    ['kontak' => '021-5795-8822']);
        $sup2 = Supplier::firstOrCreate(['nama_supplier' => 'PT Mayora Indah Tbk'],          ['kontak' => '021-5557-8899']);
        $sup3 = Supplier::firstOrCreate(['nama_supplier' => 'CV Sumber Pangan Nusantara'],   ['kontak' => '031-887-5566']);
        $sup4 = Supplier::firstOrCreate(['nama_supplier' => 'PT Garudafood Putra Putri Jaya'], ['kontak' => '0274-514-4433']);

        // 5. Produk (F&B Distributor) - hanya insert jika belum ada
        $productsData = [
            ['kode_produk' => 'PRD-MKN-001', 'nama_produk' => 'Indomie Goreng Original',    'kategori_id' => $katMakanan->id, 'harga_beli' => 3200,  'stok_minimum' => 50,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MKN-002', 'nama_produk' => 'Indomie Soto Mie',           'kategori_id' => $katMakanan->id, 'harga_beli' => 3200,  'stok_minimum' => 50,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MKN-003', 'nama_produk' => 'Sarimi Isi 2 Ayam Bawang',  'kategori_id' => $katMakanan->id, 'harga_beli' => 4500,  'stok_minimum' => 30,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MKN-004', 'nama_produk' => 'Supermi Go Goreng',          'kategori_id' => $katMakanan->id, 'harga_beli' => 2800,  'stok_minimum' => 40,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MKN-005', 'nama_produk' => 'Pop Mie Rasa Ayam',          'kategori_id' => $katMakanan->id, 'harga_beli' => 5500,  'stok_minimum' => 30,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MNM-001', 'nama_produk' => 'Aqua 600ml',                 'kategori_id' => $katMinuman->id, 'harga_beli' => 2500,  'stok_minimum' => 100, 'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MNM-002', 'nama_produk' => 'Teh Botol Sosro 450ml',      'kategori_id' => $katMinuman->id, 'harga_beli' => 4200,  'stok_minimum' => 60,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MNM-003', 'nama_produk' => 'Pocari Sweat 500ml',         'kategori_id' => $katMinuman->id, 'harga_beli' => 6500,  'stok_minimum' => 40,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-MNM-004', 'nama_produk' => 'Mizone Leci 500ml',          'kategori_id' => $katMinuman->id, 'harga_beli' => 5800,  'stok_minimum' => 40,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-SNK-001', 'nama_produk' => 'Chitato Sapi Panggang 68g',  'kategori_id' => $katSnack->id,   'harga_beli' => 8500,  'stok_minimum' => 30,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-SNK-002', 'nama_produk' => 'Piattos Keju 65g',           'kategori_id' => $katSnack->id,   'harga_beli' => 8000,  'stok_minimum' => 25,  'uom' => 'Pcs'],
            ['kode_produk' => 'PRD-SNK-003', 'nama_produk' => 'Biskuat Energy 40g',         'kategori_id' => $katSnack->id,   'harga_beli' => 3500,  'stok_minimum' => 50,  'uom' => 'Pcs'],
        ];

        foreach ($productsData as $p) {
            if (!Product::find($p['kode_produk'])) {
                Product::create($p);
            }
        }

        // 6. Purchase Orders — hanya jika belum ada
        if (PurchaseOrder::count() === 0) {
            // PO-1: Completed
            $po1 = PurchaseOrder::create([
                'po_number'   => 'PO-20260601-IFOOD',
                'supplier_id' => $sup1->id,
                'status'      => 'Completed',
                'total_harga' => (3200 * 200) + (3200 * 150) + (4500 * 100),
                'created_by'  => $admin->id,
                'created_at'  => Carbon::create(2026, 6, 1),
                'updated_at'  => Carbon::create(2026, 6, 1),
            ]);
            PurchaseOrderDetail::insert([
                ['po_id' => $po1->id, 'produk_id' => 'PRD-MKN-001', 'qty_pesan' => 200, 'qty_diterima' => 200],
                ['po_id' => $po1->id, 'produk_id' => 'PRD-MKN-002', 'qty_pesan' => 150, 'qty_diterima' => 150],
                ['po_id' => $po1->id, 'produk_id' => 'PRD-MKN-003', 'qty_pesan' => 100, 'qty_diterima' => 100],
            ]);

            // PO-2: Completed
            $po2 = PurchaseOrder::create([
                'po_number'   => 'PO-20260610-MAYORA',
                'supplier_id' => $sup2->id,
                'status'      => 'Completed',
                'total_harga' => (2500 * 300) + (4200 * 200),
                'created_by'  => $admin->id,
                'created_at'  => Carbon::create(2026, 6, 10),
                'updated_at'  => Carbon::create(2026, 6, 10),
            ]);
            PurchaseOrderDetail::insert([
                ['po_id' => $po2->id, 'produk_id' => 'PRD-MNM-001', 'qty_pesan' => 300, 'qty_diterima' => 300],
                ['po_id' => $po2->id, 'produk_id' => 'PRD-MNM-002', 'qty_pesan' => 200, 'qty_diterima' => 200],
            ]);

            // PO-3: Completed
            $po3 = PurchaseOrder::create([
                'po_number'   => 'PO-20260618-GARUDA',
                'supplier_id' => $sup4->id,
                'status'      => 'Completed',
                'total_harga' => (8500 * 100) + (8000 * 80) + (3500 * 150),
                'created_by'  => $admin->id,
                'created_at'  => Carbon::create(2026, 6, 18),
                'updated_at'  => Carbon::create(2026, 6, 18),
            ]);
            PurchaseOrderDetail::insert([
                ['po_id' => $po3->id, 'produk_id' => 'PRD-SNK-001', 'qty_pesan' => 100, 'qty_diterima' => 100],
                ['po_id' => $po3->id, 'produk_id' => 'PRD-SNK-002', 'qty_pesan' => 80,  'qty_diterima' => 80],
                ['po_id' => $po3->id, 'produk_id' => 'PRD-SNK-003', 'qty_pesan' => 150, 'qty_diterima' => 150],
            ]);

            // PO-4: Approved (siap diterima)
            $po4 = PurchaseOrder::create([
                'po_number'   => 'PO-20260625-SUMBER',
                'supplier_id' => $sup3->id,
                'status'      => 'Approved',
                'total_harga' => (2800 * 120) + (5500 * 60),
                'created_by'  => $admin->id,
                'created_at'  => Carbon::create(2026, 6, 25),
                'updated_at'  => Carbon::create(2026, 6, 25),
            ]);
            PurchaseOrderDetail::insert([
                ['po_id' => $po4->id, 'produk_id' => 'PRD-MKN-004', 'qty_pesan' => 120, 'qty_diterima' => 0],
                ['po_id' => $po4->id, 'produk_id' => 'PRD-MKN-005', 'qty_pesan' => 60,  'qty_diterima' => 0],
            ]);

            // PO-5: Pending Approval
            $po5 = PurchaseOrder::create([
                'po_number'   => 'PO-20260628-IFOOD2',
                'supplier_id' => $sup1->id,
                'status'      => 'Pending Approval',
                'total_harga' => (5800 * 100) + (6500 * 80),
                'created_by'  => $admin->id,
                'created_at'  => Carbon::create(2026, 6, 28),
                'updated_at'  => Carbon::create(2026, 6, 28),
            ]);
            PurchaseOrderDetail::insert([
                ['po_id' => $po5->id, 'produk_id' => 'PRD-MNM-004', 'qty_pesan' => 100, 'qty_diterima' => 0],
                ['po_id' => $po5->id, 'produk_id' => 'PRD-MNM-003', 'qty_pesan' => 80,  'qty_diterima' => 0],
            ]);

            // PO-6: Draft
            $po6 = PurchaseOrder::create([
                'po_number'   => 'PO-20260702-DRAFT',
                'supplier_id' => $sup2->id,
                'status'      => 'Draft',
                'total_harga' => (3200 * 200),
                'created_by'  => $admin->id,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);
            PurchaseOrderDetail::insert([
                ['po_id' => $po6->id, 'produk_id' => 'PRD-MKN-001', 'qty_pesan' => 200, 'qty_diterima' => 0],
            ]);
        }

        // 7. Batch Inbound — hanya jika belum ada
        if (BatchInbound::count() === 0) {
            $po1 = PurchaseOrder::where('po_number', 'PO-20260601-IFOOD')->first();
            $po2 = PurchaseOrder::where('po_number', 'PO-20260610-MAYORA')->first();
            $po3 = PurchaseOrder::where('po_number', 'PO-20260618-GARUDA')->first();

            $batches = [
                ['batch_number' => 'BTC-IF-0601-001', 'produk_id' => 'PRD-MKN-001', 'po_id' => $po1->id, 'rak_id' => 'RAK-A1', 'expired_date' => '2027-06-01', 'stok_awal_batch' => 120, 'stok_sisa_batch' => 95,  'ts' => Carbon::create(2026,6,1)],
                ['batch_number' => 'BTC-IF-0601-002', 'produk_id' => 'PRD-MKN-001', 'po_id' => $po1->id, 'rak_id' => 'RAK-A2', 'expired_date' => '2026-12-01', 'stok_awal_batch' => 80,  'stok_sisa_batch' => 30,  'ts' => Carbon::create(2026,6,1)],
                ['batch_number' => 'BTC-IF-0601-003', 'produk_id' => 'PRD-MKN-002', 'po_id' => $po1->id, 'rak_id' => 'RAK-A1', 'expired_date' => '2027-03-15', 'stok_awal_batch' => 150, 'stok_sisa_batch' => 130, 'ts' => Carbon::create(2026,6,1)],
                ['batch_number' => 'BTC-IF-0601-004', 'produk_id' => 'PRD-MKN-003', 'po_id' => $po1->id, 'rak_id' => 'RAK-B1', 'expired_date' => '2027-01-20', 'stok_awal_batch' => 100, 'stok_sisa_batch' => 85,  'ts' => Carbon::create(2026,6,1)],
                ['batch_number' => 'BTC-MY-0610-001', 'produk_id' => 'PRD-MNM-001', 'po_id' => $po2->id, 'rak_id' => 'RAK-B2', 'expired_date' => '2027-12-10', 'stok_awal_batch' => 180, 'stok_sisa_batch' => 140, 'ts' => Carbon::create(2026,6,10)],
                ['batch_number' => 'BTC-MY-0610-002', 'produk_id' => 'PRD-MNM-001', 'po_id' => $po2->id, 'rak_id' => 'RAK-C1', 'expired_date' => '2027-06-10', 'stok_awal_batch' => 120, 'stok_sisa_batch' => 90,  'ts' => Carbon::create(2026,6,10)],
                ['batch_number' => 'BTC-MY-0610-003', 'produk_id' => 'PRD-MNM-002', 'po_id' => $po2->id, 'rak_id' => 'RAK-B2', 'expired_date' => '2027-06-10', 'stok_awal_batch' => 200, 'stok_sisa_batch' => 155, 'ts' => Carbon::create(2026,6,10)],
                ['batch_number' => 'BTC-GF-0618-001', 'produk_id' => 'PRD-SNK-001', 'po_id' => $po3->id, 'rak_id' => 'RAK-A2', 'expired_date' => '2026-12-18', 'stok_awal_batch' => 100, 'stok_sisa_batch' => 85,  'ts' => Carbon::create(2026,6,18)],
                ['batch_number' => 'BTC-GF-0618-002', 'produk_id' => 'PRD-SNK-002', 'po_id' => $po3->id, 'rak_id' => 'RAK-B1', 'expired_date' => '2026-12-18', 'stok_awal_batch' => 80,  'stok_sisa_batch' => 70,  'ts' => Carbon::create(2026,6,18)],
                ['batch_number' => 'BTC-GF-0618-003', 'produk_id' => 'PRD-SNK-003', 'po_id' => $po3->id, 'rak_id' => 'RAK-C1', 'expired_date' => '2027-03-18', 'stok_awal_batch' => 150, 'stok_sisa_batch' => 125, 'ts' => Carbon::create(2026,6,18)],
            ];

            foreach ($batches as $b) {
                BatchInbound::create([
                    'batch_number'    => $b['batch_number'],
                    'produk_id'       => $b['produk_id'],
                    'po_id'           => $b['po_id'],
                    'rak_id'          => $b['rak_id'],
                    'expired_date'    => $b['expired_date'],
                    'stok_awal_batch' => $b['stok_awal_batch'],
                    'stok_sisa_batch' => $b['stok_sisa_batch'],
                    'created_at'      => $b['ts'],
                    'updated_at'      => $b['ts'],
                ]);
            }

            // Sinkronkan kapasitas rak berdasarkan stok sisa yang sudah tersimpan
            Rack::where('kode_rak', 'RAK-A1')->update(['kapasitas_terpakai' => 95 + 130]);   // 225
            Rack::where('kode_rak', 'RAK-A2')->update(['kapasitas_terpakai' => 30 + 85]);    // 115
            Rack::where('kode_rak', 'RAK-B1')->update(['kapasitas_terpakai' => 85 + 70]);    // 155
            Rack::where('kode_rak', 'RAK-B2')->update(['kapasitas_terpakai' => 140 + 155]);  // 295
            Rack::where('kode_rak', 'RAK-C1')->update(['kapasitas_terpakai' => 90 + 125]);   // 215
        }

        // 8. Outbound Transactions — hanya jika belum ada
        if (Outbound::count() === 0) {
            $outboundData = [
                [
                    'outbound_number' => 'OUT-20260605-0001',
                    'tujuan'          => 'Toko Pak Budi — Jl. Sudirman No. 12, Jakarta',
                    'tanggal_keluar'  => '2026-06-05',
                    'details' => [
                        ['produk_id' => 'PRD-MKN-001', 'batch_number' => 'BTC-IF-0601-002', 'qty_keluar' => 20],
                    ],
                ],
                [
                    'outbound_number' => 'OUT-20260612-0001',
                    'tujuan'          => 'Minimarket Cemara — Jl. Gatot Subroto, Bandung',
                    'tanggal_keluar'  => '2026-06-12',
                    'details' => [
                        ['produk_id' => 'PRD-MNM-001', 'batch_number' => 'BTC-MY-0610-002', 'qty_keluar' => 30],
                        ['produk_id' => 'PRD-MNM-002', 'batch_number' => 'BTC-MY-0610-003', 'qty_keluar' => 25],
                    ],
                ],
                [
                    'outbound_number' => 'OUT-20260620-0001',
                    'tujuan'          => 'Swalayan Harapan — Jl. Ahmad Yani, Surabaya',
                    'tanggal_keluar'  => '2026-06-20',
                    'details' => [
                        ['produk_id' => 'PRD-SNK-001', 'batch_number' => 'BTC-GF-0618-001', 'qty_keluar' => 15],
                        ['produk_id' => 'PRD-SNK-002', 'batch_number' => 'BTC-GF-0618-002', 'qty_keluar' => 10],
                    ],
                ],
                [
                    'outbound_number' => 'OUT-20260625-0001',
                    'tujuan'          => 'Alfamart Cabang Depok — Jl. Margonda No. 5',
                    'tanggal_keluar'  => '2026-06-25',
                    'details' => [
                        ['produk_id' => 'PRD-MKN-001', 'batch_number' => 'BTC-IF-0601-002', 'qty_keluar' => 30],
                        ['produk_id' => 'PRD-MKN-002', 'batch_number' => 'BTC-IF-0601-003', 'qty_keluar' => 20],
                        ['produk_id' => 'PRD-MKN-003', 'batch_number' => 'BTC-IF-0601-004', 'qty_keluar' => 15],
                    ],
                ],
                [
                    'outbound_number' => 'OUT-20260628-0001',
                    'tujuan'          => 'Indomaret Tangerang — Jl. MH Thamrin No. 8',
                    'tanggal_keluar'  => '2026-06-28',
                    'details' => [
                        ['produk_id' => 'PRD-SNK-003', 'batch_number' => 'BTC-GF-0618-003', 'qty_keluar' => 25],
                        ['produk_id' => 'PRD-MNM-001', 'batch_number' => 'BTC-MY-0610-001', 'qty_keluar' => 40],
                    ],
                ],
                [
                    'outbound_number' => 'OUT-20260701-0001',
                    'tujuan'          => 'Toko Sinar Harapan — Jl. Pemuda No. 44, Semarang',
                    'tanggal_keluar'  => '2026-07-01',
                    'details' => [
                        ['produk_id' => 'PRD-MKN-001', 'batch_number' => 'BTC-IF-0601-001', 'qty_keluar' => 25],
                        ['produk_id' => 'PRD-MNM-002', 'batch_number' => 'BTC-MY-0610-003', 'qty_keluar' => 20],
                    ],
                ],
            ];

            foreach ($outboundData as $od) {
                $outbound = Outbound::create([
                    'outbound_number' => $od['outbound_number'],
                    'tujuan'          => $od['tujuan'],
                    'tanggal_keluar'  => $od['tanggal_keluar'],
                    'created_at'      => Carbon::parse($od['tanggal_keluar']),
                    'updated_at'      => Carbon::parse($od['tanggal_keluar']),
                ]);

                foreach ($od['details'] as $det) {
                    OutboundDetail::create([
                        'outbound_id'  => $outbound->id,
                        'produk_id'    => $det['produk_id'],
                        'batch_number' => $det['batch_number'],
                        'qty_keluar'   => $det['qty_keluar'],
                    ]);
                }
            }
        }
    }
}
