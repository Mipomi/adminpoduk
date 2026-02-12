<?php
require_once "app/models/DashboardModel.php";

class Dashboard {
    private $model;

    public function __construct() {
        $this->model = new DashboardModel();
        
    }

    public function index() {
        $tahunDipilih = $_GET['tahun'] ?? date('Y');
        $listTahun = $this->model->getTahun();

        $totalProduk    = $this->model->countProduk();
        $produkBulanIni = $this->model->produkBulanIni();
        $topKategori    = $this->model->kategoriTerbanyak();

        $dataGrafik = $this->model->produkPerBulan($tahunDipilih);
        $bulan  = $dataGrafik['bulan'];
        $jumlahBulanan = $dataGrafik['jumlah'];;


        $persen = $this->model->produkPerKategori($tahunDipilih);
        $kategori = $persen['kategori'];
        $jumlahKategori = $persen['jumlah'];

        include "app/views/templates/header.php";
        include "app/views/dashboard/index.php";
        include "app/views/templates/footer.php";
    }
}

