<?php
require_once '../config/cek_session.php';
require_once '../config/koneksi.php';

// Amankan teks dari potensi CSV Formula Injection saat dibuka di Excel
function safeCsv($value)
{
    $str = trim((string)($value ?? ''));
    if ($str === '' || $str === '-') {
        return '-';
    }
    if (in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $str;
    }
    return $str;
}

// Query gabungan: servis + pelanggan + teknisi + total sparepart + pembayaran
// Pakai subquery GROUP BY supaya 1 tiket tetap 1 baris (tidak dobel)
$sql = "SELECT
            s.nomor_servis,
            p.nama_pelanggan,
            p.no_hp,
            s.jenis_perangkat,
            s.merek,
            s.keluhan,
            s.tindakan,
            t.nama_teknisi,
            s.status,
            s.biaya_jasa,
            COALESCE(ds.total_sparepart, 0) AS total_sparepart,
            COALESCE(pay.total_bayar, 0) AS total_bayar,
            pay.metode_bayar
        FROM servis s
        LEFT JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
        LEFT JOIN teknisi t ON s.id_teknisi = t.id_teknisi
        LEFT JOIN (
            SELECT id_servis, SUM(jumlah * harga_satuan) AS total_sparepart
            FROM detail_servis
            GROUP BY id_servis
        ) ds ON s.id_servis = ds.id_servis
        LEFT JOIN (
            SELECT id_servis, SUM(jumlah_bayar) AS total_bayar, MAX(metode) AS metode_bayar
            FROM pembayaran
            GROUP BY id_servis
        ) pay ON s.id_servis = pay.id_servis
        ORDER BY s.id_servis DESC";

$result = mysqli_query($conn, $sql);
if (!$result) {
    http_response_code(500);
    exit("Gagal mengambil data servis.");
}

// Header HTTP agar browser langsung mendownload file
$namaFile = 'data_servis_' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// BOM UTF-8 agar karakter terbaca rapi di Excel
fwrite($output, "\xEF\xBB\xBF");

// Pemisah titik koma (;) agar otomatis terpisah kolom di Excel regional Indonesia
$delimiter = ';';

// Judul kolom
fputcsv($output, [
    'Nomor Servis',
    'Nama Pelanggan',
    'No. HP',
    'Jenis Perangkat',
    'Merek',
    'Keluhan',
    'Tindakan',
    'Teknisi',
    'Status Servis',
    'Biaya Jasa',
    'Biaya Sparepart',
    'Total Biaya',
    'Total Dibayar',
    'Status Bayar',
    'Metode Bayar'
], $delimiter, '"', '\\');

// Isi data baris demi baris
while ($row = mysqli_fetch_assoc($result)) {
    $biayaJasa      = (float)$row['biaya_jasa'];
    $biayaSparepart = (float)$row['total_sparepart'];
    $totalBiaya     = $biayaJasa + $biayaSparepart;
    $totalBayar     = (float)$row['total_bayar'];
    $statusBayar    = ($totalBayar > 0 && $totalBayar >= $totalBiaya) ? 'Lunas' : 'Belum Lunas';

    // Supaya angka 0 di depan No. HP tidak terpotong di Excel
    $noHpRaw = str_replace('"', '', trim((string)($row['no_hp'] ?? '')));
    $noHp    = $noHpRaw !== '' ? '="' . $noHpRaw . '"' : '-';

    fputcsv($output, [
        safeCsv($row['nomor_servis']),
        safeCsv($row['nama_pelanggan']),
        $noHp,
        safeCsv($row['jenis_perangkat']),
        safeCsv($row['merek']),
        safeCsv($row['keluhan']),
        safeCsv($row['tindakan']),
        safeCsv($row['nama_teknisi'] ?: 'Belum Ditentukan'),
        safeCsv($row['status']),
        $biayaJasa,
        $biayaSparepart,
        $totalBiaya,
        $totalBayar,
        $statusBayar,
        safeCsv($row['metode_bayar'])
    ], $delimiter, '"', '\\');
}

fclose($output);
exit;