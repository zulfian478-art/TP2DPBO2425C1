// Barang.java
// Kelas Barang adalah superclass (induk) untuk semua jenis barang
public class Barang {
    private int id;       // ID unik barang
    private String nama;  // Nama barang
    private String harga; // Harga barang (disimpan sebagai String)

    // Konstruktor untuk menginisialisasi atribut dasar
    public Barang(int id, String nama, String harga) {
        this.id = id;
        this.nama = nama;
        this.harga = harga;
    }

    // Getter untuk id
    public int getId() { 
        return id; 
    }

    // Getter untuk nama
    public String getNama() { 
        return nama; 
    }

    // Getter untuk harga
    public String getHarga() { 
        return harga; 
    }
}
