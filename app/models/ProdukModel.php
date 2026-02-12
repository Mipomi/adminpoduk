<?php
class ProdukModel {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    public function getAll() {
        return mysqli_query($this->db,"SELECT * FROM produk");
    }

    public function getById($id) {
        return mysqli_fetch_assoc(
            mysqli_query($this->db,"SELECT * FROM produk WHERE id=$id")
        );
    }

    public function insert($data, $thumbnail) {
        mysqli_query($this->db,
            "INSERT INTO produk 
            (thumbnail,kategori,nama_produk,harga)
            VALUES (
                '$thumbnail',
                '$data[kategori]',
                '$data[nama_produk]',
                '$data[harga]'
            )"
        );
    }

    public function update($id, $data, $thumbnail) {
        mysqli_query($this->db,
            "UPDATE produk SET
            thumbnail='$thumbnail',
            kategori='$data[kategori]',
            nama_produk='$data[nama_produk]',
            harga='$data[harga]'
            WHERE id=$id"
        );
    }
    

    public function delete($id) {
        mysqli_query($this->db,"DELETE FROM produk WHERE id=$id");
    }

}
