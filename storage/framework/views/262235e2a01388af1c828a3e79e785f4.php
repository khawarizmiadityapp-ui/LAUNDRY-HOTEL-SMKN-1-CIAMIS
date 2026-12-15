<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BKU TEFA HTL - <?php echo e($periodeJudul); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.2cm 1.2cm 1.2cm 1.2cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            line-height: 1.3;
            color: #000;
        }
        .header-title {
            text-align: center;
            margin-bottom: 22px;
        }
        .header-title h1, 
        .header-title h2, 
        .header-title h3 {
            margin: 0;
            padding: 1px 0;
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        table.bku-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            font-size: 9.5pt;
        }
        table.bku-table th, 
        table.bku-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: middle;
        }
        table.bku-table th {
            font-weight: bold;
            text-align: center;
            background-color: #fff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .currency-cell {
            white-space: nowrap;
        }
        
        .signature-wrapper {
            margin-top: 35px;
            page-break-inside: avoid;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            page-break-inside: avoid;
        }
        .signature-table td {
            border: none;
            padding: 0 12px;
            vertical-align: top;
            text-align: center;
            font-size: 10pt;
            line-height: 1.35;
        }
        .signature-space {
            height: 62px;
        }
    </style>
</head>
<body>

    <!-- Header / Judul Laporan -->
    <div class="header-title">
        <h1>TEFA PERHOTELAN</h1>
        <h2>BUKU KAS UMUM</h2>
        <h3><?php echo e($periodeJudul); ?></h3>
    </div>

    <!-- Tabel BKU -->
    <table class="bku-table">
        <thead>
            <tr>
                <th style="width: 16%;">Tanggal</th>
                <th style="width: 22%;">Nomor Transaksi</th>
                <th style="width: 25%;">Keterangan</th>
                <th style="width: 6%;">Ref</th>
                <th style="width: 11%;">Penerimaan</th>
                <th style="width: 10%;">Pengeluaran</th>
                <th style="width: 10%;">Saldo</th>
            </tr>
        </thead>
        <tbody>
            <!-- Saldo Awal -->
            <tr>
                <td class="text-left"><?php echo e($tanggalAwalFormatted); ?></td>
                <td class="text-center">-</td>
                <td class="text-left font-bold"><?php echo e($saldoAwalLabel); ?></td>
                <td class="text-center">-</td>
                <td class="text-right currency-cell font-bold">
                    <?php echo e($saldoAwal > 0 ? 'Rp ' . number_format($saldoAwal, 0, ',', '.') : 'Rp 0'); ?>

                </td>
                <td class="text-right currency-cell">Rp -</td>
                <td class="text-right currency-cell font-bold">
                    <?php echo e($saldoAwal > 0 ? 'Rp ' . number_format($saldoAwal, 0, ',', '.') : 'Rp 0'); ?>

                </td>
            </tr>

            <!-- Daftar Transaksi & Pengeluaran -->
            <?php $__currentLoopData = $ledgerItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="text-left"><?php echo e($item['tanggal']); ?></td>
                <td class="text-center"><?php echo e($item['no_bukti']); ?></td>
                <td class="text-left"><?php echo e($item['keterangan']); ?></td>
                <td class="text-center"><?php echo e($item['ref']); ?></td>
                <td class="text-right currency-cell">
                    <?php echo e($item['debet'] > 0 ? 'Rp ' . number_format($item['debet'], 0, ',', '.') : ''); ?>

                </td>
                <td class="text-right currency-cell">
                    <?php echo e($item['kredit'] > 0 ? 'Rp ' . number_format($item['kredit'], 0, ',', '.') : ''); ?>

                </td>
                <td class="text-right currency-cell font-bold" style="<?php echo e($item['saldo'] < 0 ? 'color: #b91c1c;' : ''); ?>">
                    <?php if($item['saldo'] < 0): ?>
                        -Rp <?php echo e(number_format(abs($item['saldo']), 0, ',', '.')); ?>

                    <?php else: ?>
                        Rp <?php echo e(number_format($item['saldo'], 0, ',', '.')); ?>

                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <!-- Total -->
            <tr class="font-bold" style="background-color: #f8fafc;">
                <td colspan="4" class="text-center">TOTAL KAS (PENERIMAAN & PENGELUARAN)</td>
                <td class="text-right currency-cell">Rp <?php echo e(number_format($totalPenerimaanKumulatif ?? ($saldoAwal + $totalDebet), 0, ',', '.')); ?></td>
                <td class="text-right currency-cell"><?php echo e($totalKredit > 0 ? 'Rp ' . number_format($totalKredit, 0, ',', '.') : 'Rp -'); ?></td>
                <td class="text-right currency-cell font-bold" style="<?php echo e($saldoAkhir < 0 ? 'color: #b91c1c;' : ''); ?>">
                    <?php if($saldoAkhir < 0): ?>
                        -Rp <?php echo e(number_format(abs($saldoAkhir), 0, ',', '.')); ?>

                    <?php else: ?>
                        Rp <?php echo e(number_format($saldoAkhir, 0, ',', '.')); ?>

                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Ringkasan Penutupan Kas -->
    <table style="width: 100%; margin-top: 14px; border-collapse: collapse; font-size: 9pt;">
        <tr>
            <td style="width: 55%; vertical-align: top; border: none; padding-right: 15px;">
                <?php if(isset($rekapPembayaran)): ?>
                <table style="width: 100%; border-collapse: collapse; font-size: 8.5pt; margin-bottom: 8px;">
                    <thead>
                        <tr>
                            <th colspan="3" style="border: 1px solid #000; padding: 3px 6px; background-color: #f1f5f9; text-align: left;">REKAPAN METODE PEMBAYARAN PERIODE INI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="border: 1px solid #000; padding: 3px 6px;">1. Tunai (Cash / Tn)</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;"><?php echo e($rekapPembayaran['tunai_count']); ?> Trx</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">Rp <?php echo e(number_format($rekapPembayaran['tunai_total'], 0, ',', '.')); ?></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 3px 6px;">2. QRIS (Scan Barcode)</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;"><?php echo e($rekapPembayaran['qris_count']); ?> Trx</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">Rp <?php echo e(number_format($rekapPembayaran['qris_total'], 0, ',', '.')); ?></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid #000; padding: 3px 6px;">3. Transfer Bank (TF)</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;"><?php echo e($rekapPembayaran['transfer_count']); ?> Trx</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">Rp <?php echo e(number_format($rekapPembayaran['transfer_total'], 0, ',', '.')); ?></td>
                        </tr>
                        <tr style="font-weight: bold; background-color: #f8fafc;">
                            <td style="border: 1px solid #000; padding: 3px 6px;">Total Penerimaan Lunas</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: center;"><?php echo e($rekapPembayaran['lunas_count']); ?> Trx</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: right;">Rp <?php echo e(number_format($rekapPembayaran['lunas_total'], 0, ',', '.')); ?></td>
                        </tr>
                        <?php if(($rekapPembayaran['belum_bayar_count'] ?? 0) > 0): ?>
                        <tr>
                            <td style="border: 1px solid #000; padding: 3px 6px; color: #b91c1c;">Piutang (Belum Lunas)</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: center; color: #b91c1c;"><?php echo e($rekapPembayaran['belum_bayar_count']); ?> Trx</td>
                            <td style="border: 1px solid #000; padding: 3px 6px; text-align: right; color: #b91c1c;">Rp <?php echo e(number_format($rekapPembayaran['belum_bayar_total'], 0, ',', '.')); ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <?php endif; ?>

                <?php if($saldoAkhir < 0): ?>
                    <div style="padding: 7px 10px; background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 4px; color: #991b1b; font-size: 8pt; line-height: 1.4;">
                        <strong>Catatan Kas Defisit:</strong> Total pengeluaran periode ini (Rp <?php echo e(number_format($totalKredit, 0, ',', '.')); ?>) melebihi penerimaan kas (Rp <?php echo e(number_format($totalPenerimaanKumulatif ?? ($saldoAwal + $totalDebet), 0, ',', '.')); ?>). Masukkan <em>Saldo Awal Kas / Modal Kas Operasional</em> pada filter unduh BKU jika terdapat modal kas fisik di laci kasir.
                    </div>
                <?php endif; ?>
            </td>
            <td style="width: 42%; vertical-align: top; border: none;">
                <table style="width: 100%; border-collapse: collapse; font-size: 8.5pt;">
                    <tr>
                        <td style="padding: 2px 4px; border: none;">Saldo Awal Kas</td>
                        <td style="padding: 2px 4px; border: none; text-align: right;">: Rp <?php echo e(number_format($saldoAwal, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 4px; border: none;">Penerimaan Periode Ini</td>
                        <td style="padding: 2px 4px; border: none; text-align: right;">: Rp <?php echo e(number_format($totalDebet, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 4px; border: none;">Pengeluaran Periode Ini</td>
                        <td style="padding: 2px 4px; border: none; text-align: right;">: Rp <?php echo e(number_format($totalKredit, 0, ',', '.')); ?></td>
                    </tr>
                    <tr style="font-weight: bold; border-top: 1px solid #000;">
                        <td style="padding: 3px 4px; border: none;">Sisa Saldo Kas Akhir</td>
                        <td style="padding: 3px 4px; border: none; text-align: right; <?php echo e($saldoAkhir < 0 ? 'color: #b91c1c;' : ''); ?>">
                            : <?php echo e($saldoAkhir < 0 ? '-Rp ' . number_format(abs($saldoAkhir), 0, ',', '.') : 'Rp ' . number_format($saldoAkhir, 0, ',', '.')); ?>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-wrapper">
        <table class="signature-table">
            <tr>
                <td style="width: 50%;">
                    Mengetahui :<br>
                    Pimpinan BLUD,
                    <div class="signature-space"></div>
                    <strong>H. Cepy Wahyudin, A.Md, S.Kom, M.Kom</strong><br>
                    NIP. 19840825 201001 1 001
                </td>
                <td style="width: 50%;">
                    &nbsp;<br>
                    Manajer/Ketua,
                    <div class="signature-space"></div>
                    <strong>Dini Yudi Kasimamora, S.Tr.Par</strong><br>
                    NIP. 19930311 202012 2 022
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\LAUNDRY-HOTEL-SMKN-1-CIAMIS\resources\views/admin/pdf/bku.blade.php ENDPATH**/ ?>