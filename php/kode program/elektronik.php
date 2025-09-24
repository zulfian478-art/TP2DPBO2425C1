<?php
require_once "barang.php"; // Memanggil kelas induk Barang

// Kelas Elektronik merupakan turunan (child) dari Barang
// Menambahkan atribut khusus barang elektronik: merk, garansi, dan daya
class Elektronik extends Barang {
    // Atribut khusus elektronik
    protected $merk;
    protected $garansi;
    protected $daya;

    // Konstruktor
    // Memanggil konstruktor parent (Barang) untuk id, nama, harga
    // Menambahkan merk, garansi, dan daya
    public function __construct($id, $nama, $harga, $merk, $garansi, $daya) {
        parent::__construct($id, $nama, $harga);
        $this->merk = $merk;
        $this->garansi = $garansi;
        $this->daya = $daya;
    }

    // ================ GETTER ================
    public function getMerk() { return $this->merk; }
    public function getGaransi() { return $this->garansi; }
    public function getDaya() { return $this->daya; }

    // ================ SETTER ================
    public function setMerk($merk) { $this->merk = $merk; }
    public function setGaransi($garansi) { $this->garansi = $garansi; }
    public function setDaya($daya) { $this->daya = $daya; }
}
?>
