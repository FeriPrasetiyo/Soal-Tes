<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">
<div class="container">
  <h4 class="mb-3">Laporan Penjualan per Outlet</h4>

  <form class="row g-2 mb-3" method="get" action="/report">
    <div class="col-auto">
      <label class="form-label">Dari</label>
      <input type="date" name="from" value="<?= esc($from) ?>" class="form-control">
    </div>
    <div class="col-auto">
      <label class="form-label">Sampai</label>
      <input type="date" name="to" value="<?= esc($to) ?>" class="form-control">
    </div>
    <div class="col-auto">
      <label class="form-label">Outlet</label>
      <select name="kdstore" class="form-select">
        <option value="">Semua</option>
        <?php foreach ($outlets as $o): ?>
          <option value="<?= esc($o) ?>" <?= $kdstore===$o?'selected':''; ?>><?= esc($o) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-auto align-self-end">
      <button class="btn btn-primary">Terapkan</button>
      <a class="btn btn-outline-secondary" href="/report">Reset</a>
      <a class="btn btn-success"
         href="/report/export?from=<?= urlencode((string)$from) ?>&to=<?= urlencode((string)$to) ?>&kdstore=<?= urlencode((string)$kdstore) ?>">
        Export CSV
      </a>
    </div>
  </form>

  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>Outlet</th>
        <th>Jumlah Transaksi</th>
        <th>Total Penjualan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($summary)): ?>
      <tr><td colspan="4" class="text-center">Tidak ada data</td></tr>
    <?php endif; ?>
    <?php foreach ($summary as $s): ?>
      <tr>
        <td><?= esc($s['KdStore']) ?></td>
        <td class="text-end"><?= number_format((int)$s['JumlahTransaksi'], 0, ',', '.') ?></td>
        <td class="text-end"><?= number_format((float)$s['TotalPenjualan'], 0, ',', '.') ?></td>
        <td>
          <a class="btn btn-sm btn-primary"
            href="/report/detail/<?= esc($s['KdStore']) ?>?from=<?= urlencode((string)$from) ?>&to=<?= urlencode((string)$to) ?>">
            Detail
        </a>

        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
