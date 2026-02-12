<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Total Produk
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    <?= $totalProduk ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Produk Bulan Ini
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    <?= $produkBulanIni ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Kategori Terbanyak
                </div>
                <div class="h6 mb-0 font-weight-bold text-gray-800">
                    <?= $topKategori['kategori'] ?> (<?= $topKategori['total'] ?> produk)
                </div>

            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            Produk Masuk Tahun <?= $tahunDipilih ?>
        </h6>

        <form method="GET" class="mb-0">
            <select name="tahun" class="form-control form-control-sm" onchange="this.form.submit()">
                <?php foreach ($listTahun as $t): ?>
                    <option value="<?= $t ?>" <?= ($t==$tahunDipilih)?'selected':'' ?>>
                        <?= $t ?>
                    </option>
                <?php endforeach ?>
            </select>
        </form>
    </div>

    <div class="card-body">
        <canvas id="produkChart"></canvas>
    </div>
</div>

    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Persentase Produk
                </h6>
            </div>
            <div class="card-body">
                <div style="height:260px;">
                    <canvas id="persentaseChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    new Chart(document.getElementById("produkChart"), {
        type: 'line',
        data: {
            labels: <?= json_encode($bulan) ?>,
            datasets: [{
                label: "Produk",
                data: <?= json_encode($jumlahBulanan) ?>,
                borderColor: "#4e73df",
                backgroundColor: "rgba(78,115,223,.1)",
                fill: true,
                tension: 0.4,
                pointRadius: 4
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    new Chart(document.getElementById("persentaseChart"), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($kategori) ?>,
            datasets: [{
                data: <?= json_encode($jumlahKategori) ?>,
                backgroundColor: [
                    "#4e73df",
                    "#1cc88a",
                    "#36b9cc",
                    "#f6c23e",
                    "#e74a3b",
                    "#858796"
                ],
                borderWidth: 0
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '65%',
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            }
            
        }
    });

});
</script>
