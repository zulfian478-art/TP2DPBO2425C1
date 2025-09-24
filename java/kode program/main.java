// Main.java
import java.util.ArrayList;
import java.util.Scanner;

public class Main {
    // Fungsi untuk menampilkan tabel HP secara rapi
    public static void tampilkanTabel(ArrayList<Hp> daftarHp) {
        // Garis pembatas atas
        System.out.println("==============================================================================================================");
        
        // Header tabel
        System.out.printf("%-5s %-15s %-10s %-12s %-12s %-8s %-20s %-8s %-10s\n",
                "ID", "Nama", "Harga", "Merk", "Garansi", "Daya", "Prosesor", "RAM", "Storage");
        System.out.println("==============================================================================================================");

        // Menampilkan setiap objek Hp di daftarHp
        for (Hp hp : daftarHp) {
            System.out.printf("%-5d %-15s %-10s %-12s %-12s %-8s %-20s %-8s %-10s\n",
                    hp.getId(), hp.getNama(), hp.getHarga(),
                    hp.getMerk(), hp.getGaransi(), hp.getDaya(),
                    hp.getProsesor(), hp.getRam(), hp.getStorage());
        }

        // Garis pembatas bawah
        System.out.println("==============================================================================================================");
    }

    public static void main(String[] args) {
        ArrayList<Hp> daftarHp = new ArrayList<>(); // List untuk menyimpan data HP
        Scanner sc = new Scanner(System.in);

        // Data awal HP
        daftarHp.add(new Hp(1, "iPhone", "1500", "Apple", "1 Tahun", "20W", "A16 Bionic", "6GB", "128GB"));
        daftarHp.add(new Hp(2, "Galaxy S22", "1200", "Samsung", "2 Tahun", "25W", "Exynos 2200", "8GB", "256GB"));
        daftarHp.add(new Hp(3, "Redmi Note", "300", "Xiaomi", "1 Tahun", "33W", "Snapdragon 695", "6GB", "128GB"));
        daftarHp.add(new Hp(4, "Pixel 7", "800", "Google", "2 Tahun", "20W", "Tensor G2", "8GB", "128GB"));
        daftarHp.add(new Hp(5, "ROG Phone", "1000", "Asus", "2 Tahun", "65W", "Snapdragon 8 Gen 2", "16GB", "512GB"));

        int pilihan;
        do {
            // Menu utama
            System.out.println("\n=== MENU TOKO HP ===");
            System.out.println("1. Tampilkan Semua HP");
            System.out.println("2. Tambah HP Baru");
            System.out.println("3. Keluar");
            System.out.print("Pilih menu: ");
            pilihan = sc.nextInt();
            sc.nextLine(); // membersihkan newline

            if (pilihan == 1) {
                // Menampilkan tabel HP
                tampilkanTabel(daftarHp);
            } 
            else if (pilihan == 2) {
                // Input data HP baru
                int id;
                String nama, harga, merk, garansi, daya, prosesor, ram, storage;

                System.out.print("Masukkan ID        : "); id = sc.nextInt(); sc.nextLine();
                System.out.print("Masukkan Nama      : "); nama = sc.nextLine();
                System.out.print("Masukkan Harga     : "); harga = sc.nextLine();
                System.out.print("Masukkan Merk      : "); merk = sc.nextLine();
                System.out.print("Masukkan Garansi   : "); garansi = sc.nextLine();
                System.out.print("Masukkan Daya      : "); daya = sc.nextLine();
                System.out.print("Masukkan Prosesor  : "); prosesor = sc.nextLine();
                System.out.print("Masukkan RAM       : "); ram = sc.nextLine();
                System.out.print("Masukkan Storage   : "); storage = sc.nextLine();

                // Menambahkan objek Hp baru ke daftarHp
                daftarHp.add(new Hp(id, nama, harga, merk, garansi, daya, prosesor, ram, storage));
                System.out.println("\nData HP berhasil ditambahkan!");
            }

        } while (pilihan != 3); // Loop sampai user memilih keluar

        System.out.println("Program selesai.");
        sc.close(); // Menutup scanner
    }
}
