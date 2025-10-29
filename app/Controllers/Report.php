<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class Report extends Controller
{
    public function index()
    {
        $db  = db_connect();
        $req = service('request');
        
        $from    = $req->getGet('from');   // YYYY-MM-DD
        $to      = $req->getGet('to');     // YYYY-MM-DD
        $kdStore = $req->getGet('kdstore'); // mis. "01"

        $where = [];
        $bind  = [];

        if ($from) { $where[] = 'th.Tanggal >= ?'; $bind[] = $from; }
        if ($to)   { $where[] = 'th.Tanggal <= ?'; $bind[] = $to;   }
        if ($kdStore) { $where[] = 'th.KdStore = ?'; $bind[] = $kdStore; }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sql = "
            SELECT th.KdStore,
                   COUNT(DISTINCT th.NoStruk) AS JumlahTransaksi,
                   COALESCE(SUM(th.TotalNilai),0) AS TotalPenjualan
            FROM transaksi_header th
            $whereSql
            GROUP BY th.KdStore
            ORDER BY th.KdStore
        ";
        $summary = $db->query($sql, $bind)->getResultArray();

        $outlets = $db->query("SELECT DISTINCT KdStore FROM transaksi_header ORDER BY KdStore")->getResultArray();
        return view('report/index', [
            'summary' => $summary,
            'outlets' => array_column($outlets, 'KdStore'),
            'from'    => $from,
            'to'      => $to,
            'kdstore' => $kdStore,
        ]);
    }

    public function detail(string $kdstore = null)
    {
    $req = service('request');
    if ($kdstore === null) {
        $kdstore = $req->getGet('kdstore');
    }
    if (empty($kdstore)) {
        return redirect()->to('/report')->with('err', 'Pilih outlet terlebih dahulu.');
    }

    $db   = db_connect();
    $from = $req->getGet('from');
    $to   = $req->getGet('to');

    $where = ['th.KdStore = ?'];
    $bind  = [$kdstore];
    if ($from) { $where[] = 'th.Tanggal >= ?'; $bind[] = $from; }
    if ($to)   { $where[] = 'th.Tanggal <= ?'; $bind[] = $to; }
    $whereSql = 'WHERE ' . implode(' AND ', $where);

    $detail = $db->query("
        SELECT th.NoStruk, th.Tanggal, th.Waktu,
               td.PCode, mb.NamaLengkap,
               td.Qty, td.Harga, td.Disc1, td.Netto
        FROM transaksi_header th
        JOIN transaksi_detail td USING (NoKassa, NoStruk)
        JOIN masterbarang mb ON mb.PCode = td.PCode
        $whereSql
        ORDER BY th.Tanggal DESC, th.NoStruk DESC, td.PCode
    ", $bind)->getResultArray();

    return view('report/detail', [
        'kdstore' => $kdstore,
        'from'    => $from,
        'to'      => $to,
        'detail'  => $detail,
      ]);
    }

    public function exportCsv()
    {
        $db  = db_connect();
        $req = service('request');

        $from    = $req->getGet('from');
        $to      = $req->getGet('to');
        $kdStore = $req->getGet('kdstore');

        $where = [];
        $bind  = [];
        if ($from)    { $where[] = 'th.Tanggal >= ?'; $bind[] = $from; }
        if ($to)      { $where[] = 'th.Tanggal <= ?'; $bind[] = $to;   }
        if ($kdStore) { $where[] = 'th.KdStore = ?';  $bind[] = $kdStore; }
        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $rows = $db->query("
            SELECT th.KdStore,
                   COUNT(DISTINCT th.NoStruk) AS JumlahTransaksi,
                   COALESCE(SUM(th.TotalNilai),0) AS TotalPenjualan
            FROM transaksi_header th
            $whereSql
            GROUP BY th.KdStore
            ORDER BY th.KdStore
        ", $bind)->getResultArray();

        // output CSV
        $filename = 'report_summary_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Outlet','JumlahTransaksi','TotalPenjualan']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['KdStore'], $r['JumlahTransaksi'], $r['TotalPenjualan']]);
        }
        fclose($out);
        exit;
    }
}
