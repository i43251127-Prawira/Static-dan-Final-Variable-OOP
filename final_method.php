<?php
class Sistem {

    final public function login() {
        echo "Login berhasil<br>";
    }
}

class User extends Sistem {

    // ERROR kalau override
    // public function login() {}

    public function akses() {
        echo "User mengakses sistem";
    }
}

$user = new User();
$user->login();
$user->akses();
?>