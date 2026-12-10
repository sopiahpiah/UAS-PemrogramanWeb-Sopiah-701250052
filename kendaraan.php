<?php
class kendaraan
{
	private $plat;
	private $jenis;
	private $jamMasuk;

	public function __construct($plat, $jenis, $jamMasuk)
    {
        $this->plat = strtoupper(trim($plat));
        $this->jenis = $jenis;
        $this->jamMasuk = (int) $jamMasuk;
    }

    public function getPlat()
    {
        return $this->plat;
    }

    public function getJenis()
    {
        return $this->jenis;
    }

    public function getJamMasuk()
    {
        return $this->jamMasuk;
    }
}