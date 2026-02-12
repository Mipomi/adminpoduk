<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Data Produk</h1>

<a href="admin.php?c=produk&a=tambah" class="btn btn-primary mb-3">
Tambah Produk
</a>

<div class="card shadow mb-4">
<div class="card-body">
<table class="table table-bordered">
<tr>
<th>Thumbnail</th>
<th>Kategori</th>
<th>Produk</th>
<th>Harga</th>
<th>Aksi</th>
</tr>

<?php foreach($data['produk'] as $p): ?>
<tr>
<td><img src="assets/img/<?= $p['thumbnail'] ?>" width="60"></td>
<td><?= $p['kategori'] ?></td>
<td><?= $p['nama_produk'] ?></td>
<td><?= number_format($p['harga']) ?></td>
<td>
<a class="btn btn-sm btn-warning" href="admin.php?c=produk&a=edit&id=<?= $p['id'] ?>">Edit</a>
<a class="btn btn-sm btn-danger" href="admin.php?c=produk&a=delete&id=<?= $p['id'] ?>">Hapus</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>
</div>

</div>
