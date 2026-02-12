<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Edit Produk</h1>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Form Edit Produk
                </h6>
            </div>

            <div class="card-body">
                <form action="admin.php?c=produk&a=edit&id=<?= $data['produk']['id'] ?>"
                      method="POST"
                      enctype="multipart/form-data">

                    <div class="form-group">
                        <label class="font-weight-bold">Thumbnail Saat Ini</label><br>
                        <img src="assets/img/<?= $data['produk']['thumbnail'] ?>"
                             class="img-thumbnail mb-2"
                             style="max-width: 180px;">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Ganti Thumbnail</label>
                        <input type="file" name="thumbnail" class="form-control-file">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Kategori</label>
                        <input type="text"
                               name="kategori"
                               class="form-control"
                               value="<?= $data['produk']['kategori'] ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Nama Produk</label>
                        <input type="text"
                               name="nama_produk"
                               class="form-control"
                               value="<?= $data['produk']['nama_produk'] ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Harga</label>
                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="<?= $data['produk']['harga'] ?>"
                               required>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="admin.php?c=produk" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Produk
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

</div>
