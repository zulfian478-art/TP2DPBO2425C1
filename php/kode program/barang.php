<?php
// Kelas induk (parent) Barang
// Merepresentasikan barang umum dengan atribut dasar: id, nama, dan harga
class Barang {
    // Atribut protected: hanya bisa diakses oleh class ini dan turunannya
    protected $id;
    protected $nama;
    protected $harga;

    // Konstruktor dengan parameter default
    // Jika objek dibuat tanpa parameter, id = -1, nama = "", harga = ""
    public function __construct($id = -1, $nama = "", $harga = "") {
        $this->id = $id;
        $this->nama = $nama;
        $this->harga = $harga;
    }

    // ================= GETTER =================
    // Getter untuk mengambil nilai ID barang
    public function getId() { return $this->id; }

    // Getter untuk mengambil nama barang
    public function getNama() { return $this->nama; }

    // Getter untuk mengambil harga barang
    public function getHarga() { return $this->harga; }

    // ================= SETTER =================
    // Setter untuk mengubah nilai ID barang
    public function setId($id) { $this->id = $id; }

    // Setter untuk mengubah nama barang
    public function setNama($nama) { $this->nama = $nama; }

    // Setter untuk mengubah harga barang
    public function setHarga($harga) { $this->harga = $harga; }
}
?>
