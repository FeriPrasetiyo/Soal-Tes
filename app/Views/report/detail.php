<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Detail Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">
<div class="container">
  <h4>Detail Penjualan Outlet <?= esc($kdstore) ?></h4>
  <p class="text-muted mb-2">
    Periode:
    <?= esc($from ?: 'awal') ?> s/d <?= esc($to ?: 'akhir') ?>
  </p>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>NoStruk</th><th>Tanggal</th><th>Waktu</th>
        <th>PCode</th><th>Nama Barang</th>
        <th class="text-end">Qty</th>
        <th class="text-end">Harga</th>
        <th class="text-end">Diskon</th>
        <th class="text-end">Netto</th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($detail)): ?>
      <tr><td colspan="9" class="text-center">Tidak ada data</td></tr>
    <?php endif; ?>
    <?php foreach ($detail as $d): ?>
      <tr>
        <td><?= esc($d['NoStruk']) ?></td>
        <td><?= esc($d['Tanggal']) ?></td>
        <td><?= esc($d['Waktu']) ?></td>
        <td><?= esc($d['PCode']) ?></td>
        <td><?= esc($d['NamaLengkap']) ?></td>
        <td class="text-end"><?= number_format((float)$d['Qty'],0,',','.') ?></td>
        <td class="text-end"><?= number_format((float)$d['Harga'],0,',','.') ?></td>
        <td class="text-end"><?= number_format((float)$d['Disc1'],0,',','.') ?></td>
        <td class="text-end"><?= number_format((float)$d['Netto'],0,',','.') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <a href="/report" class="btn btn-secondary">Kembali</a>
</div>
</body>
</html>
