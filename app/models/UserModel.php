<?php
class UserModel {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    public function login($username, $password) {
        $q = mysqli_query($this->db, "SELECT * FROM users WHERE username='$username'");
        $user = mysqli_fetch_assoc($q);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
