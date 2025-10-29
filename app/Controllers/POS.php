<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\MasterBarangModel;
use Config\Database; 

class POS extends BaseController
{
    public function index()
    {
        $cart = session()->get('cart') ?? [];
        // hitung total
        $totalBruto = 0; $totalDisc = 0; $totalNet = 0;
        foreach ($cart as $c) {
            $totalBruto += $c['Qty'] * $c['Harga'];
            $totalDisc  += $c['Qty'] * $c['Disc'];
            $totalNet   += $c['Qty'] * $c['Net'];
        }
        return view('pos/index', [
            'cart'        => $cart,
            'kd_store'    => session('kd_store'),
            'totalBruto'  => $totalBruto,
            'totalDisc'   => $totalDisc,
            'totalNet'    => $totalNet,
        ]);
    }

    public function addItem()
    {
    $barcode = trim((string)$this->request->getPost('barcode'));
    if ($barcode === '') return redirect()->to('/pos');

    // ambil barang berdasarkan Barcode1
    $db = \Config\Database::connect();
    $barang = $db->table('masterbarang')
        ->select('PCode, NamaLengkap, Harga1c, Barcode1')
        ->where('Barcode1', $barcode)
        ->get()->getRowArray();

    if (!$barang) {
        return redirect()->to('/pos')->with('err', "Barcode tidak ditemukan: {$barcode}");
    }

    $harga = (int) $barang['Harga1c'];
    // panggil promo
    $promo = $this->getPromoFor($barang['PCode']);

    $disc = 0;
    if ($promo) {
        if ($promo['Jenis'] === 'P') {             // persen
            $disc = (int) round($harga * ($promo['Nilai'] / 100));
        } else {                                    // rupiah
            $disc = (int) round($promo['Nilai']);
        }
        $disc = max(0, min($disc, $harga));
    }
    $net = max(0, $harga - $disc);

    
    $cart = session()->get('cart') ?? [];
    $idx  = array_search($barang['PCode'], array_column($cart, 'PCode'), true);

    if ($idx !== false) {
        $cart[$idx]['Qty']   += 1;
        $cart[$idx]['Harga']  = $harga;
        $cart[$idx]['Disc']   = $disc;  // per unit
        $cart[$idx]['Net']    = $net;   // per unit
    } else {
        $cart[] = [
            'PCode' => $barang['PCode'],
            'Nama'  => $barang['NamaLengkap'],
            'Qty'   => 1,
            'Harga' => $harga, // per unit
            'Disc'  => $disc,  // per unit
            'Net'   => $net,   // per unit
        ];
    }

    session()->set('cart', $cart);
    return redirect()->to('/pos');
    }

    public function updateQty()
    {
        $pcode = (string)$this->request->getPost('pcode');
        $qty   = max(0, (int)$this->request->getPost('qty', FILTER_VALIDATE_INT));

        $cart = session()->get('cart') ?? [];
        $idx  = array_search($pcode, array_column($cart, 'PCode'), true);
        if ($idx !== false) {
            if ($qty === 0) {
                array_splice($cart, $idx, 1);
            } else {
                $cart[$idx]['Qty'] = $qty;
            }
            session()->set('cart', $cart);
        }
        return redirect()->to('/pos');
    }

    public function clearCart()
    {
        session()->remove('cart');
        return redirect()->to('/pos');
    }
   public function saveTransaction()
    {

    $cart = session()->get('cart') ?? [];
    if (empty($cart)) {
        return redirect()->to('/pos')->with('err', 'Cart kosong.');
    }

    $kdStore = (string) (session('kd_store') ?? '01');
    $nowDate = date('Y-m-d');
    $nowTime = date('H:i:s');
    $noKassa = '001';
    $noStruk = date('ymdHis');

    // 3) Hitung total
    $totalItem  = 0;
    $totalBruto = 0.0; 
    $totalDisc  = 0.0; 
    $totalNet   = 0.0; 

    foreach ($cart as $row) {
        $qty    = (int)   ($row['Qty']   ?? 0);
        $harga  = (float) ($row['Harga'] ?? 0);
        $discU  = (float) ($row['Disc']  ?? 0);
        $netU   = (float) ($row['Net']   ?? max(0, $harga - $discU));

        $totalItem  += $qty;
        $totalBruto += $harga * $qty;
        $totalDisc  += $discU * $qty;
        $totalNet   += $netU * $qty;
    }

    $db = \Config\Database::connect();
    $db->transStart();

    $db->table('transaksi_header')->insert([
        'NoKassa'         => $noKassa,
        'Gudang'          => null,
        'NoStruk'         => $noStruk,
        'Tanggal'         => $nowDate,
        'Waktu'           => $nowTime,
        'Kasir'           => session('username'),
        'KdStore'         => $kdStore,
        'TotalItem'       => $totalItem,
        'TotalNilaiPem'   => $totalBruto,   // bruto
        'TotalNilai'      => $totalNet,     // net
        'TotalBayar'      => $totalNet,     // asumsi bayar full tunai
        'Kembali'         => 0,
        'Point'           => 0,
        'Tunai'           => $totalNet,
        'KKredit'         => 0,
        'KDebit'          => 0,
        'GoPay'           => 0,
        'Voucher'         => 0,
        'VoucherTravel'   => 0,
        'Discount'        => $totalDisc,    // total diskon transaksi
        'Status'          => '1',
        'DPP'             => null,
        'TAX'             => null,
        'KdMeja'          => '000',
        'userdisc'        => '',
        'nilaidisc'       => 0,
        'statuskomisi'    => '0',
        'statuskomisi_khusus' => '0',
    ]);

    foreach ($cart as $row) {
        $qty    = (int)   $row['Qty'];
        $harga  = (float) $row['Harga'];
        $discU  = (float) ($row['Disc'] ?? 0);   // diskon per unit
        $netU   = (float) ($row['Net']  ?? max(0, $harga - $discU));

        $db->table('transaksi_detail')->insert([
            'NoKassa'        => $noKassa,
            'Gudang'         => null,
            'NoStruk'        => $noStruk,
            'Tanggal'        => $nowDate,
            'Waktu'          => $nowTime,
            'Kasir'          => session('username'),
            'KdStore'        => $kdStore,
            'PCode'          => $row['PCode'],
            'Qty'            => $qty,
            'Berat'          => 0,
            'Harga'          => $harga,
            'Disc1'          => $discU * $qty, // total diskon baris
            'Jenis1'         => 'R',           // R = rupiah (bukan persen)
            'Netto'          => $netU * $qty,  // total net baris
            'Hpp'            => 0,
            'Status'         => '1',
            'Keterangan'     => '',
            'Service_charge' => 0,
            'Komisi'         => 0,
            'PPN'            => 0,
            'Printer'        => '01',
            'KdMeja'         => '000',
            'KdAgent'        => '0000',
        ]);
    }

    $db->transComplete();

    if (! $db->transStatus()) {
        return redirect()->to('/pos')->with('err', 'Gagal simpan transaksi.');
    }

    session()->remove('cart');
    return redirect()->to('/pos')->with('msg', "Transaksi tersimpan. NoStruk: {$noStruk} (Outlet {$kdStore})");
  }

    private function getPromoFor(string $pcode): ?array
    {
    $db = \Config\Database::connect();
    $row = $db->query("
        SELECT dd.Jenis, dd.Nilai, dh.Ketentuan
        FROM discountheader dh
        JOIN discountdetail dd USING (NoTrans)
        WHERE dh.Status = '1'
          AND CURDATE() BETWEEN dh.TglAwal AND dh.TglAkhir
          AND dd.PCode = ?
        ORDER BY dh.TglAwal DESC
        LIMIT 1
    ", [$pcode])->getRowArray();

    if (!$row) return null;

    $ket  = (string)($row['Ketentuan'] ?? '');
    $nowH = (int) date('G');             // 0..23
    $nowD = strtoupper(date('D'));       // MON..SUN

    // HARI=MON-SUN atau HARI=MON,TUE,FRI
    if (preg_match('/HARI=([A-Z,\-]+)/', $ket, $m)) {
        $token = $m[1]; $days = [];
        if (strpos($token, '-') !== false) {
            [$start, $end] = explode('-', $token, 2);
            $map = ['MON','TUE','WED','THU','FRI','SAT','SUN'];
            $i1 = array_search($start, $map, true);
            $i2 = array_search($end,   $map, true);
            if ($i1 !== false && $i2 !== false) {
                $days = $i1 <= $i2
                    ? array_slice($map, $i1, $i2 - $i1 + 1)
                    : array_merge(array_slice($map, $i1), array_slice($map, 0, $i2 + 1));
            }
        } elseif (strpos($token, ',') !== false) {
            $days = array_map('trim', explode(',', $token));
        }
        if (!empty($days) && !in_array($nowD, $days, true)) return null;
    }

    if (preg_match('/JAM=(\d+)-(\d+)/', $ket, $m)) {
        $start = (int) $m[1]; $end = (int) $m[2];
        if ($nowH < $start || $nowH > $end) return null;
    }

    return ['Jenis' => $row['Jenis'], 'Nilai' => (float)$row['Nilai']];
    }
}
