#include <iostream>
#include <string>
#include "barang.cpp" // inheritance dari Barang
using namespace std;

// =======================
// Class Elektronik (Turunan dari Barang)
// menambahkan atribut khusus barang elektronik
// =======================
class Elektronik : public Barang {
private:
    string merk;     // Merk elektronik
    string garansi;  // Lama garansi
    string daya;     // Konsumsi daya

public:
    // Konstruktor
    Elektronik(int id, string nama, string harga,
               string merk, string garansi, string daya)
        : Barang(id, nama, harga) // panggil konstruktor Barang
    {
        this->merk = merk;
        this->garansi = garansi;
        this->daya = daya;
    }

    // Getter (pakai const)
    string getMerk() const { return merk; }
    string getGaransi() const { return garansi; }
    string getDaya() const { return daya; }

    // Setter
    void setMerk(string merk) { this->merk = merk; }
    void setGaransi(string garansi) { this->garansi = garansi; }
    void setDaya(string daya) { this->daya = daya; }
};
