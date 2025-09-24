// Hp.java
// Kelas Hp merupakan subclass dari Elektronik
// Artinya Hp mewarisi semua atribut dan metode dari Elektronik, 
// sekaligus menambahkan atribut spesifik untuk smartphone
public class Hp extends Elektronik {
    private String prosesor;  // Tipe prosesor smartphone
    private String ram;       // Kapasitas RAM
    private String storage;   // Kapasitas penyimpanan internal

    // Constructor Hp
    public Hp(int id, String nama, String harga, String merk, String garansi, String daya,
              String prosesor, String ram, String storage) {
        // Memanggil constructor superclass (Elektronik) untuk atribut dasar
        super(id, nama, harga, merk, garansi, daya);
        this.prosesor = prosesor;
        this.ram = ram;
        this.storage = storage;
    }

    // Getter untuk prosesor
    public String getProsesor() { 
        return prosesor; 
    }

    // Getter untuk RAM
    public String getRam() { 
        return ram; 
    }

    // Getter untuk storage
    public String getStorage() { 
        return storage; 
    }
}
