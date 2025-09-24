# Kelas Barang adalah kelas induk (superclass) untuk semua jenis barang
class Barang:
    # Konstruktor __init__ dengan default value
    # id default -1, nama default string kosong, harga default string kosong
    def __init__(self, id=-1, nama="", harga=""):
        self.id = id        # ID unik barang
        self.nama = nama    # Nama barang
        self.harga = harga  # Harga barang

    # Getter untuk id
    def get_id(self):
        return self.id

    # Getter untuk nama
    def get_nama(self):
        return self.nama

    # Getter untuk harga
    def get_harga(self):
        return self.harga
