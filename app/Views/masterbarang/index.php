<!DOCTYPE html>
<html>
<head>
    <title>Master Barang</title>
</head>
<body>
<h2>Data Master Barang</h2>
<table border="1" cellpadding="6">
    <tr>
        <th>PCode</th>
        <th>Nama Barang</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Barcode</th>
    </tr>

    <?php foreach($barang as $row): ?>
    <tr>
        <td><?= $row['PCode'] ?></td>
        <td><?= $row['NamaLengkap'] ?></td>
        <td><?= number_format($row['Harga1c'],0) ?></td>
        <td><?= number_format($row['Harga1b'],0) ?></td>
        <td><?= $row['Barcode1'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
