<?php
class DashboardModel{
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    public function getTahun() {
        $q = mysqli_query(
            $this->db,
            "SELECT DISTINCT YEAR(created_at) tahun 
             FROM produk 
             ORDER BY tahun DESC"
        );

        $tahun = [];
        while ($r = mysqli_fetch_assoc($q)) {
            $tahun[] = $r['tahun'];
        }
        return $tahun;
    }

    public function countProduk() {
        $q = mysqli_query($this->db,"SELECT COUNT(*) total FROM produk");
        $r = mysqli_fetch_assoc($q);
        return (int) $r['total'];
    }
    
    public function produkPerKategori($tahun) {

    $q = mysqli_query($this->db, "
        SELECT kategori, COUNT(*) total
        FROM produk
        WHERE YEAR(created_at) = '$tahun'
        GROUP BY kategori
        ORDER BY total DESC
    ");

    $kategori = [];
    $jumlah   = [];

    while ($r = mysqli_fetch_assoc($q)) {
        $kategori[] = $r['kategori'];
        $jumlah[]   = (int)$r['total'];
    }

    return [
        'kategori' => $kategori,
        'jumlah'   => $jumlah
    ];
}


    public function produkPerBulan($tahun) {

    $bulanLabel = [
        1=>"Jan",2=>"Feb",3=>"Mar",4=>"Apr",5=>"Mei",6=>"Jun",
        7=>"Jul",8=>"Agu",9=>"Sep",10=>"Okt",11=>"Nov",12=>"Des"
    ];

    $bulan = $jumlah = [];
    for ($i=1; $i<=12; $i++) {
        $bulan[]  = $bulanLabel[$i];
        $jumlah[] = 0;
    }

    $q = mysqli_query($this->db, "
        SELECT MONTH(created_at) bulan, COUNT(*) total
        FROM produk
        WHERE YEAR(created_at) = $tahun
        GROUP BY MONTH(created_at)
        ORDER BY bulan
    ");

    while ($r = mysqli_fetch_assoc($q)) {
        $jumlah[(int)$r['bulan'] - 1] = (int)$r['total'];
    }

    return compact('bulan','jumlah');
}


    public function produkBulanIni() {
        $q = mysqli_query($this->db,"
            SELECT COUNT(*) total
            FROM produk
            WHERE MONTH(created_at) = MONTH(CURDATE())
            AND YEAR(created_at) = YEAR(CURDATE())
        ");
        return mysqli_fetch_assoc($q)['total'];
    }

    public function kategoriTerbanyak() {
        $q = mysqli_query($this->db,"
            SELECT kategori, COUNT(*) total
            FROM produk
            GROUP BY kategori
            ORDER BY total DESC
            LIMIT 1
        ");
        return mysqli_fetch_assoc($q);
    }

}