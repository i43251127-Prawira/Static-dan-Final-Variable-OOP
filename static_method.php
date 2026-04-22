<?php
class Math {

    public static function tambah($a, $b) {
        return $a + $b;
    }

    public static function kurang($a, $b) {
        return $a - $b;
    }

    public static function luasPersegi($sisi) {
        return $sisi * $sisi;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Static Method</title>
</head>
<body>

<form method="POST">
    Angka 1: <input type="number" name="a"><br>
    Angka 2: <input type="number" name="b"><br>
    Sisi Persegi: <input type="number" name="sisi"><br>
    <button type="submit">Hitung</button>
</form>

<?php
if(isset($_POST['a'])) {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $sisi = $_POST['sisi'];

    echo "Tambah: " . Math::tambah($a, $b) . "<br>";
    echo "Kurang: " . Math::kurang($a, $b) . "<br>";
    echo "Luas Persegi: " . Math::luasPersegi($sisi);
}
?>

</body>
</html>