<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Tambah Produk</h1>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    Form Tambah Produk
                </h6>
            </div>

            <div class="card-body">
                <form action="admin.php?c=produk&a=tambah" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label class="font-weight-bold">Thumbnail Produk</label>
                        <input type="file" name="thumbnail" class="form-control-file">
                        <small class="text-muted">Format JPG / PNG</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Masukkan nama kategori" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Harga</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 50000" required>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="admin.php?c=produk" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Produk
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

</div>
