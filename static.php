<?php
class Counter {
    public static $jumlah = 0;

    public function __construct() {
        self::$jumlah++;
    }

    public static function reset() {
        self::$jumlah = 0;
    }

    public static function tampilkan() {
        echo "Jumlah: " . self::$jumlah . "<br>";
    }
}

// BEFORE RESET
new Counter();
new Counter();
new Counter();
new Counter();
new Counter();

echo "Sebelum reset:<br>";
Counter::tampilkan();

// AFTER RESET
Counter::reset();

echo "Setelah reset:<br>";
Counter::tampilkan();
?>