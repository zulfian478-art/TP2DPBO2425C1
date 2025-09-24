// Elektronik.java
// Kelas Elektronik merupakan subclass dari Barang
// Artinya Elektronik mewarisi atribut dan metode dari Barang (id, nama, harga)
// dan menambahkan atribut khusus untuk barang elektronik
public class Elektronik extends Barang {
    private String merk;     // Merk produk elektronik
    private String garansi;  // Lama garansi (misal "1 Tahun")
    private String daya;     // Daya listrik produk (misal "20W")

    // Constructor Elektronik
    public Elektronik(int id, String nama, String harga, String merk, String garansi, String daya) {
        // Memanggil constructor superclass (Barang) untuk inisialisasi id, nama, harga
        super(id, nama, harga);
        this.merk = merk;
        this.garansi = garansi;
        this.daya = daya;
    }

    // Getter untuk merk
    public String getMerk() { 
        return merk; 
    }

    // Getter untuk garansi
    public String getGaransi() { 
        return garansi; 
    }

    // Getter untuk daya
    public String getDaya() { 
        return daya; 
    }
}
