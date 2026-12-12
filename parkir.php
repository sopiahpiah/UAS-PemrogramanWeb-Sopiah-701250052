<?php
require_once 'kendaraan.php';

class parkir
{
	private $daftar = [];
	private $kapasitas = 10;

    public function tambahKendaraan($plat, $jenis, $jamMasuk)
    {
        $plat = strtoupper(trim($plat));

        if ($plat == '') {
            return "Plat nomor wajib diisi.";
        }

        if (!is_numeric($jamMasuk) || $jamMasuk < 0 || $jamMasuk > 23) {
            return "Jam masuk harus 0 sampai 23.";
        }

        if (count($this->daftar) >= $this->kapasitas) {
            return "Parkir sudah penuh.";
        }

        foreach ($this->daftar as $kendaraan) {
            if ($kendaraan->getPlat() == $plat) {
                return "Kendaraan $plat sudah terparkir.";
            }
        }

        $this->daftar[] = new kendaraan($plat, $jenis, $jamMasuk);
        return "Kendaraan $plat berhasil masuk.";
    }
    public function keluarKendaraan($plat, $jamKeluar)
    {
        foreach ($this->daftar as $i => $kendaraan) {
            if ($kendaraan->getPlat() == $plat) {
                $jamMasuk = $kendaraan->getJamMasuk();

                if (!is_numeric($jamKeluar) || $jamKeluar < $jamMasuk || $jamKeluar > 23) {
                    return "Jam keluar harus $jamMasuk sampai 23.";
                }

                switch ($kendaraan->getJenis()) {
                    case 'SUV':
                        $tarif = 4000;
                        break;
                    case 'Pickup':
                        $tarif = 5000;
                        break;
                    case 'minibus':
                        $tarif = 4500;
                        break;
                    default:
                        $tarif = 3000;

                }

                $lama = max(1, (int) $jamKeluar - $jamMasuk);
                $biaya = $lama * $tarif;
                array_splice($this->daftar, $i, 1);

                return "$plat keluar. Lama $lama jam, biaya Rp " . number_format($biaya, 0, ',', '.');
            }
        }

        return "Kendaraan tidak ditemukan.";
    }


    public function getDaftar()
    {
        return $this->daftar;
    }

    public function getSisaSlot()
    {
        return $this->kapasitas - count($this->daftar);
    }
}	
