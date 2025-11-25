<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Stok</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .info {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN STOK APOTEK</h1>
        <p>Periode: <?= formatDate($tanggalAwal) ?> - <?= formatDate($tanggalAkhir) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Obat/Alkes</th>
                <th class="text-center">Kategori</th>
                <th class="text-center">Jumlah</th>
                <th class="text-center">Tanggal</th>
                <th>Staff</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporanCetak)): ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; ?>
                <?php foreach ($laporanCetak as $laporan): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= e($laporan['nama_obat']) ?></td>
                        <td class="text-center"><?= e($laporan['kategori']) ?></td>
                        <td class="text-center"><?= $laporan['jumlah'] ?></td>
                        <td class="text-center"><?= formatDate($laporan['tanggal']) ?></td>
                        <td><?= e($laporan['nama_staff']) ?></td>
                        <td><?= $laporan['keterangan'] ? e($laporan['keterangan']) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>

