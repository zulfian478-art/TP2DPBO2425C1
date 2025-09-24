from barang import Barang

# Kelas Elektronik adalah subclass dari Barang
# Ini artinya Elektronik mewarisi semua atribut dan metode dari Barang
class Elektronik(Barang):
    # Konstruktor __init__ menerima tambahan atribut spesifik elektronik:
    # merk, garansi, dan daya
    def __init__(self, id, nama, harga, merk, garansi, daya):
        # Memanggil konstruktor superclass (Barang) untuk inisialisasi id, nama, harga
        super().__init__(id, nama, harga)
        self.merk = merk        # Merk produk elektronik
        self.garansi = garansi  # Lama garansi dalam bulan/tahun
        self.daya = daya        # Daya listrik/consumption produk (misal watt)

    # Getter untuk merk
    def get_merk(self):
        return self.merk

    # Getter untuk garansi
    def get_garansi(self):
        return self.garansi

    # Getter untuk daya
    def get_daya(self):
        return self.daya
