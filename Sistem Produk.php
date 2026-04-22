<?php
class Produk {
    public static $jumlahProduk = 0;

    public $nama;
    public $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
        self::$jumlahProduk++;
    }

    public static function totalProduk() {
        return self::$jumlahProduk;
    }
}

class Transaksi {

    final public function prosesTransaksi($produk) {
        echo "Transaksi produk: " . $produk->nama . "<br>";
        echo "Harga: Rp " . $produk->harga . "<br><br>";
    }
}

// BUAT PRODUK
$p1 = new Produk("Bunga Mawar", 50000);
$p2 = new Produk("Buket Wisuda", 100000);
$p3 = new Produk("Parcel Snack", 75000);

// TRANSAKSI
$t = new Transaksi();

$t->prosesTransaksi($p1);
$t->prosesTransaksi($p2);
$t->prosesTransaksi($p3);

// TOTAL PRODUK
echo "Total Produk: " . Produk::totalProduk();
?>