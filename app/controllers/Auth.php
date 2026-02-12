<?php
require_once "app/models/UserModel.php";

class Auth {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
        if (session_status() == PHP_SESSION_NONE) session_start();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model->login($username, $password);
            if ($user) {
                $_SESSION['user'] = $user;
                header('Location: index.php'); // redirect ke dashboard
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        }

        include "app/views/auth/login.php";
    }

    public function logout() {
    session_start();
    session_unset();
    session_destroy();

    header("Location: index.php?c=auth&a=login");
    exit;
}

}
