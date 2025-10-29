<!doctype html><html><head>
<meta charset="utf-8"><title>POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-3">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Point of Sales</h4>
    <div>Outlet: <b><?= esc(session('kd_store')) ?></b></div>
  </div>

  <?php if(session()->getFlashdata('err')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('err')) ?></div>
  <?php endif ?>
  <?php if(session()->getFlashdata('msg')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
  <?php endif ?>

  <form class="row g-2 mb-3" method="post" action="/pos/add">
    <div class="col">
      <input class="form-control" name="barcode" placeholder="Scan / input barcode" autofocus>
    </div>
    <div class="col-auto">
      <button class="btn btn-primary">Tambah</button>
    </div>
    <div class="col-auto">
      <a class="btn btn-outline-secondary" href="/pos/clear">Kosongkan</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped table-sm align-middle">
      <thead>
        <tr>
          <th>PCode</th><th>Nama</th>
          <th class="text-center">Qty</th>
          <th class="text-end">Harga</th>
          <th class="text-end">Disc</th>
          <th class="text-end">Net</th>
          <th class="text-end">Subtotal</th>
          <th width="120">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $total=0; foreach(($cart ?? []) as $c): 
          $sub = $c['Qty'] * $c['Net']; $total += $sub; ?>
        <tr>
          <td><?= esc($c['PCode']) ?></td>
          <td><?= esc($c['Nama']) ?></td>
          <td class="text-center">
            <form method="post" action="/pos/qty" class="d-inline">
              <input type="hidden" name="pcode" value="<?= esc($c['PCode']) ?>">
              <input type="number" min="0" name="qty" value="<?= (int)$c['Qty'] ?>" class="form-control form-control-sm" style="width:70px; display:inline-block;">
              <button class="btn btn-sm btn-outline-primary">Ubah</button>
            </form>
          </td>
          <td class="text-end"><?= number_format($c['Harga'],0,',','.') ?></td>
          <td class="text-end"><?= number_format($c['Disc'],0,',','.') ?></td>
          <td class="text-end"><?= number_format($c['Net'],0,',','.') ?></td>
          <td class="text-end"><?= number_format($sub,0,',','.') ?></td>
          <td>
            <form method="post" action="/pos/qty" class="d-inline">
              <input type="hidden" name="pcode" value="<?= esc($c['PCode']) ?>">
              <input type="hidden" name="qty" value="0">
              <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus item?')">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($cart)): ?>
          <tr><td colspan="8" class="text-center text-muted">Cart kosong</td></tr>
        <?php endif; ?>
      </tbody>
      <tfoot>
        <tr><th colspan="6" class="text-end">TOTAL BRUTO</th><th class="text-end"><?= number_format($totalBruto ?? 0,0,',','.') ?></th><th></th></tr>
        <tr><th colspan="6" class="text-end">TOTAL DISKON</th><th class="text-end"><?= number_format($totalDisc ?? 0,0,',','.') ?></th><th></th></tr>
        <tr><th colspan="6" class="text-end">TOTAL NET</th><th class="text-end"><?= number_format($totalNet ?? 0,0,',','.') ?></th><th></th></tr>
      </tfoot>
    </table>
  </div>

  <form method="post" action="/pos/save" class="mt-3">
    <button class="btn btn-success" <?= empty($cart)?'disabled':'' ?>>Simpan Transaksi</button>
  </form>
</div>
</body></html>
