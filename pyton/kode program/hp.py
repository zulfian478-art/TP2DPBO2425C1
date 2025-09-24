from elektronik import Elektronik   # Import class Elektronik (parent class)

# Class Hp (turunan dari Elektronik -> turunan dari Barang)
class Hp(Elektronik):
    # Konstruktor (constructor)
    def __init__(self, id, nama, harga, merk, garansi, daya, prosesor, ram, storage):
        # Panggil konstruktor parent (Elektronik) untuk set atribut dasar
        super().__init__(id, nama, harga, merk, garansi, daya)
        # Atribut tambahan khusus Hp
        self.prosesor = prosesor
        self.ram = ram
        self.storage = storage

    # Getter untuk prosesor
    def get_prosesor(self):
        return self.prosesor

    # Getter untuk RAM
    def get_ram(self):
        return self.ram

    # Getter untuk Storage
    def get_storage(self):
        return self.storage
