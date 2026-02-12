<?php
require_once "app/models/ProdukModel.php";

class Produk {
    private $model;

    public function __construct() {
        $this->model = new ProdukModel();
    }

    public function index() {
        $data['produk'] = $this->model->getAll();
        include "app/views/templates/header.php";
        include "app/views/produk/index.php";
        include "app/views/templates/footer.php";
    }

    public function tambah() {
        if ($_POST) {
            $file = $_FILES['thumbnail']['name'];
            move_uploaded_file($_FILES['thumbnail']['tmp_name'], "assets/img/".$file);
            $this->model->insert($_POST, $file);
            header("Location: admin.php?c=produk");
        }

        include "app/views/templates/header.php";
        include "app/views/produk/tambah.php";
        include "app/views/templates/footer.php";
    }

    public function edit() {
        $id = $_GET['id'];
        $produk = $this->model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $thumbnail = $produk['thumbnail'];

            if (!empty($_FILES['thumbnail']['name'])) {
                $file = $_FILES['thumbnail']['name'];
                $tmp  = $_FILES['thumbnail']['tmp_name'];

                move_uploaded_file($tmp, "assets/img/" . $file);
                $thumbnail = $file;
            }

            $this->model->update($id, $_POST, $thumbnail);
            header("Location: admin.php?c=produk");
            exit;
        }

        $data['produk'] = $produk;

        include "app/views/templates/header.php";
        include "app/views/produk/edit.php";
        include "app/views/templates/footer.php";
    }


    public function delete() {
        $this->model->delete($_GET['id']);
        header("Location: admin.php?c=produk");
    }
}
