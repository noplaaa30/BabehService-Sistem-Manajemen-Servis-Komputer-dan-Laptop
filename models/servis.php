<?php
require_once 'transaksi.php';

// 1. INHERITANCE (Pewarisan)
class Servis extends Transaksi
{
    // 2. ENCAPSULATION (Enkapsulasi - Access Modifier 'private')
    private function buatNomorTiket()
    {
        $ym = date('Ym');
        $prefix = "SRV-{$ym}-";

        $query = mysqli_query(
            $this->conn,
            "SELECT MAX(CAST(SUBSTRING_INDEX(nomor_servis, '-', -1) AS UNSIGNED)) AS urut_terakhir
             FROM servis
             WHERE nomor_servis LIKE '{$prefix}%'"
        );
        $row = mysqli_fetch_assoc($query);
        $urutTerakhir = (int)($row['urut_terakhir'] ?? 0);
        $urut = str_pad($urutTerakhir + 1, 3, '0', STR_PAD_LEFT);

        return "{$prefix}{$urut}";
    }

    // 3. POLYMORPHISM (Polimorfisme - Method Overriding)
    public function hitungTotal($biayaJasa, $hargaPart = 0)
    {
        return $biayaJasa + $hargaPart + $this->getBiayaAdmin();
    }

    // 4. DESAIN & ANALISIS ALGORITMA: Greedy Load Balancing + Hybrid Skill Matching
    // Kompleksitas Waktu: O(t), t = jumlah teknisi aktif | Ruang: O(1)
    public function pilihTeknisiGreedy($keluhan)
    {
        $keluhanLower = strtolower(trim($keluhan));
        $batasBeban   = 5; // Batas antrean sebelum kasus umum boleh dioper

        // Daftar kata kunci kasus spesifik/berat yang WAJIB dipegang ahlinya
        $kataWajibAhli = [
            'software', 'os', 'windows', 'install', 'driver', 'virus',
            'motherboard', 'chip', 'ic', 'short', 'bios', 'mati total'
        ];

        $isWajibAhli = false;
        foreach ($kataWajibAhli as $kw) {
            if (strpos($keluhanLower, $kw) !== false) {
                $isWajibAhli = true;
                break;
            }
        }

        $sql = "SELECT t.id_teknisi, t.nama_teknisi, t.keahlian,
                COUNT(s.id_servis) AS beban_aktif
                FROM teknisi t
                LEFT JOIN servis s
                  ON t.id_teknisi = s.id_teknisi
                  AND s.status IN ('Menunggu', 'Diproses')
                WHERE t.status = 'aktif'
                GROUP BY t.id_teknisi";

        $result = mysqli_query($this->conn, $sql);

        $terbaikCocok         = null; // Prioritas 1: keahlian cocok & belum overload (atau wajib ahli)
        $terbaikCocokOverload = null; // Cadangan sesama ahli (khusus wajib ahli jika semua overload)
        $terbaikCadangan      = null; // Prioritas 2: antrean terkecil dari semua teknisi aktif

        while ($t = mysqli_fetch_assoc($result)) {
            $keahlianLower = strtolower(trim($t['keahlian']));
            $beban = (int)$t['beban_aktif'];

            // Cek kecocokan kata keahlian dengan keluhan
            // Mendukung input keahlian dipisah koma/spasi (contoh: "Hardware, Keyboard, SSD")
            $isCocok = false;
            if ($keahlianLower !== '' && $keluhanLower !== '') {
                $kataKeahlian = preg_split('/[\s,\/]+/', $keahlianLower);
                foreach ($kataKeahlian as $kata) {
                    if (strlen($kata) >= 3 && strpos($keluhanLower, $kata) !== false) {
                        $isCocok = true;
                        break;
                    }
                }
            }

            if ($isCocok) {
                // Pilih sebagai prioritas utama jika wajib ahli ATAU antrean belum mencapai batas
                if ($isWajibAhli || $beban < $batasBeban) {
                    if ($terbaikCocok === null || $beban < $terbaikCocok['beban']) {
                        $terbaikCocok = [
                            'id'    => $t['id_teknisi'],
                            'beban' => $beban
                        ];
                    }
                }

                // Simpan juga cadangan sesama ahli (dipakai jika kasus wajib ahli & semua overload)
                if ($terbaikCocokOverload === null || $beban < $terbaikCocokOverload['beban']) {
                    $terbaikCocokOverload = [
                        'id'    => $t['id_teknisi'],
                        'beban' => $beban
                    ];
                }
            }

            // Greedy Choice 2 (Fallback): Antrean terkecil dari semua teknisi aktif
            if ($terbaikCadangan === null || $beban < $terbaikCadangan['beban']) {
                $terbaikCadangan = [
                    'id'    => $t['id_teknisi'],
                    'beban' => $beban
                ];
            }
        }

        if ($terbaikCocok !== null) {
            return $terbaikCocok['id'];
        }
        // Jika kasus wajib ahli dan ada ahlinya (meski overload), tetap kunci ke ahlinya
        if ($isWajibAhli && $terbaikCocokOverload !== null) {
            return $terbaikCocokOverload['id'];
        }
        // Selain itu (kasus umum overload / tidak ada keahlian cocok), oper ke yang paling kosong
        return $terbaikCadangan ? $terbaikCadangan['id'] : null;
    }

    // 5. ABSTRACTION & POLYMORPHISM (Realisasi Kontrak Abstract Method)
    public function simpan($data)
    {
        $nomorServis = $this->buatNomorTiket();
        $idPelanggan = $data['id_pelanggan'] ?? '';

    if (empty($idPelanggan)) {
            $nama   = mysqli_real_escape_string($this->conn, $data['nama_pelanggan']);
            $hp     = mysqli_real_escape_string($this->conn, $data['no_hp']);
            $alamat = mysqli_real_escape_string($this->conn, $data['alamat'] ?? '');
            mysqli_query($this->conn, "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES ('$nama', '$hp', '$alamat')");
            $idPelanggan = mysqli_insert_id($this->conn);
        } else {
            $idPelanggan = (int)$idPelanggan;
        }

        // Mendukung 1 sparepart maupun banyak sparepart (array id_sparepart[])
        $rawParts = $data['id_sparepart'] ?? [];
        if (!is_array($rawParts)) {
            $rawParts = [$rawParts];
        }

        // Buang pilihan kosong & gabungkan jika ada sparepart sama dipilih lebih dari 1x
        $partIds = [];
        foreach ($rawParts as $p) {
            $idInt = (int)$p;
            if ($idInt > 0) {
                $partIds[] = $idInt;
            }
        }
        $jumlahPerPart = array_count_values($partIds);

        $listPart       = [];
        $totalHargaPart = 0;
        foreach ($jumlahPerPart as $idPartInt => $qty) {
            $qPart = mysqli_query($this->conn, "SELECT harga FROM sparepart WHERE id_sparepart = $idPartInt");
            $dPart = mysqli_fetch_assoc($qPart);
            if ($dPart) {
                $harga = (float)$dPart['harga'];
                $totalHargaPart += ($harga * $qty);
                $listPart[] = [
                    'id'    => $idPartInt,
                    'qty'   => $qty,
                    'harga' => $harga
                ];
            }
        }

        $totalInput = (float)$data['total_biaya'];
        $biayaJasa  = max(0, $totalInput - $totalHargaPart);

        $keluhan = mysqli_real_escape_string($this->conn, $data['keluhan']);

        // Jika teknisi dikosongkan di form, jalankan Algoritma Greedy otomatis
        if (empty($data['id_teknisi'])) {
            $idGreedy  = $this->pilihTeknisiGreedy($data['keluhan']);
            $idTeknisi = $idGreedy !== null ? (int)$idGreedy : "NULL";
        } else {
            $idTeknisi = (int)$data['id_teknisi'];
        }

        $jenis    = mysqli_real_escape_string($this->conn, $data['jenis_perangkat']);
        $merek    = mysqli_real_escape_string($this->conn, $data['merek']);
        $tindakan = mysqli_real_escape_string($this->conn, $data['tindakan'] ?? '');
        $status   = mysqli_real_escape_string($this->conn, $data['status'] ?? 'Menunggu');

        $sql = "INSERT INTO servis (nomor_servis, id_pelanggan, id_teknisi, jenis_perangkat, merek, keluhan, tindakan, status, biaya_jasa) 
                VALUES ('$nomorServis', '$idPelanggan', $idTeknisi, '$jenis', '$merek', '$keluhan', '$tindakan', '$status', '$biayaJasa')";

        if (mysqli_query($this->conn, $sql)) {
            $idServis = mysqli_insert_id($this->conn);

            // Simpan semua sparepart yang dipilih & kurangi stok sesuai jumlahnya
            foreach ($listPart as $part) {
                $idPartInt = $part['id'];
                $qty       = $part['qty'];
                $harga     = $part['harga'];

                mysqli_query(
                    $this->conn,
                    "INSERT INTO detail_servis (id_servis, id_sparepart, jumlah, harga_satuan)
                     VALUES ($idServis, $idPartInt, $qty, '$harga')"
                );
                mysqli_query(
                    $this->conn,
                    "UPDATE sparepart SET stok = GREATEST(0, stok - $qty)
                     WHERE id_sparepart = $idPartInt"
                );
            }

            if (($data['pembayaran'] ?? '') === 'Lunas') {
                mysqli_query($this->conn, "INSERT INTO pembayaran (id_servis, jumlah_bayar, metode) VALUES ($idServis, '$totalInput', 'Tunai')");
            }
            return true;
        }
        return false;
    }
}