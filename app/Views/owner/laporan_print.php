<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan - Street Culture</title>
    <style>
        /* Mengatur ukuran kertas fisik */
        @page {
            size: A4 portrait;
            margin: 1cm;
            /* Margin luar kertas */
        }

        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            font-size: 10pt;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        .container {
            width: 100%;
            /* Memastikan container tidak melebihi lebar kertas A4 (~19cm setelah margin) */
            max-width: 19cm;
            margin: auto;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24pt;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .laporan-title {
            text-align: center;
            text-decoration: underline;
            text-transform: uppercase;
            margin-bottom: 15px;
            font-size: 12pt;
        }

        .info-laporan {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 9pt;
        }

        /* --- PERBAIKAN TABEL AGAR TIDAK TERPOTONG --- */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            /* Kunci lebar kolom */
            margin-bottom: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background-color: #f0f0f0 !important;
            padding: 8px 4px;
            font-size: 8.5pt;
            text-transform: uppercase;
        }

        td {
            padding: 6px 4px;
            word-wrap: break-word;
            /* Paksa teks turun jika kepanjangan */
            overflow: hidden;
        }

        /* Atur spesifik lebar kolom agar pas 100% */
        .col-no {
            width: 30px;
        }

        .col-order {
            width: 90px;
        }

        .col-nama {
            width: auto;
        }

        /* Biarkan nama pelanggan fleksibel */
        .col-metode {
            width: 82px;
        }

        .col-tgl {
            width: 78px;
        }

        .col-status {
            width: 72px;
        }

        .col-total {
            width: 105px;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .fw-bold {
            font-weight: bold;
        }

        .footer-container {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }

        .footer-ttd {
            width: 200px;
            text-align: center;
        }

        .signature-space {
            height: 60px;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            /* Menghindari pemutusan baris di tengah tabel */
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h1>STREET CULTURE</h1>
            <p>High Quality Apparel & Streetwear Supply</p>
            <p>Subang, Jawa Barat | Instagram: @streetculture.id</p>
        </div>

        <h3 class="laporan-title">Laporan Rekapitulasi Penjualan</h3>

        <div class="info-laporan">
            <div><strong>Periode:</strong>
                <?= $start ? date('d/m/Y', strtotime($start)) : 'Semua' ?> -
                <?= $end ? date('d/m/Y', strtotime($end)) : 'Sekarang' ?>
            </div>
            <div><strong>Tanggal Cetak:</strong>
                <?= date('d/m/Y H:i') ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th class="col-order">No. Pesanan</th>
                    <th class="col-nama">Nama Pelanggan</th>
                    <th class="col-metode">Metode</th>
                    <th class="col-tgl">Tanggal</th>
                    <th class="col-status">Status</th>
                    <th class="col-total">Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pesanan)): ?>
                    <?php $no = 1;
                    foreach ($pesanan as $p):
                        $metodeLabel = \App\Models\PesananModel::paymentMethodLabel(
                            \App\Models\PesananModel::normalizePaymentMethod($p['metode_pembayaran'] ?? null)
                        );
                    ?>
                        <tr>
                            <td class="text-center">
                                <?= $no++ ?>
                            </td>
                            <td class="text-center fw-bold">#SC-
                                <?= str_pad($p['id'], 5, '0', STR_PAD_LEFT) ?>
                            </td>
                            <td>
                                <?= esc($p['nama_pelanggan'] ?: 'Pelanggan Umum') ?>
                            </td>
                            <td class="text-center" style="font-size: 8pt;">
                                <?= esc($metodeLabel) ?>
                            </td>
                            <td class="text-center">
                                <?= date('d/m/Y', strtotime($p['tanggal'])) ?>
                            </td>
                            <td class="text-center" style="font-size: 8pt;">
                                <?= esc(strtoupper((string) $p['status'])) ?>
                            </td>
                            <td class="text-end">Rp
                                <?= number_format($p['total'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background-color: #f8f9fa !important;">
                        <td colspan="6" class="text-end fw-bold">TOTAL PENDAPATAN BERSIH</td>
                        <td class="text-end fw-bold">Rp
                            <?= number_format($totalPendapatan, 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="footer-container">
            <div class="footer-ttd">
                <p>Subang,
                    <?= date('d F Y') ?>
                </p>
                <p>Authorized Signature,</p>
                <div class="signature-space"></div>
                <p><strong>( Edwin Rangga Putra )</strong></p>
                <p style="font-size: 8pt; margin-top: -5px;">Founder & Owner Street Culture</p>
            </div>
        </div>
    </div>
</body>

</html>