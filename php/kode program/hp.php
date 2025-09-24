<?php
require_once "elektronik.php"; // Memanggil kelas Elektronik (parent)

// Kelas Hp adalah turunan dari Elektronik
// Menambahkan atribut khusus smartphone: prosesor, RAM, storage
class Hp extends Elektronik {
    private $prosesor;
    private $ram;
    private $storage;

    // Konstruktor
    // Memanggil konstruktor parent (Elektronik) untuk id, nama, harga, merk, garansi, daya
    // Menambahkan atribut spesifik prosesor, ram, storage
    public function __construct($id, $nama, $harga, $merk, $garansi, $daya, $prosesor, $ram, $storage) {
        parent::__construct($id, $nama, $harga, $merk, $garansi, $daya);
        $this->prosesor = $prosesor;
        $this->ram = $ram;
        $this->storage = $storage;
    }

    // ================ GETTER ================
    public function getProsesor() { return $this->prosesor; }
    public function getRam() { return $this->ram; }
    public function getStorage() { return $this->storage; }

    // ================ SETTER ================
    public function setProsesor($prosesor) { $this->prosesor = $prosesor; }
    public function setRam($ram) { $this->ram = $ram; }
    public function setStorage($storage) { $this->storage = $storage; }
}
?>
