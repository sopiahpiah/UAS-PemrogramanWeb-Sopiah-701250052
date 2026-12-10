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

    public function getDaftar()
    {
        return $this->daftar;
    }

    public function getSisaSlot()
    {
        return $this->kapasitas - count($this->daftar);
    }
}	
}