<?php
include "koneksi.php";

$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';

$sql = "SELECT * FROM gallery WHERE judul LIKE ? ORDER BY tanggal DESC";
$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("s", $search);
$stmt->execute();
$hasil = $stmt->get_result();

$no = 1;
while ($row = $hasil->fetch_assoc()) {
?>
    <tr>
        <td><?= $no++ ?></td>
        <td>
            <strong><?= $row["judul"] ?></strong>
            <br>pada : <?= $row["tanggal"] ?>
            <br>oleh : <?= $row["username"] ?>
        </td>
        <td>
            <img src="img/<?= $row["gambar"] ?>" class="img-fluid" style="max-width: 150px; height: auto;" alt="Gambar Gallery">
        </td>
        <td>
            <a href="#" title="edit" class="badge rounded-circle text-bg-success p-2" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>">
                <i class="bi bi-pencil" style="font-size: 1.2rem;"></i>
            </a>
            <br><br>
            <a href="#" title="delete" class="badge rounded-circle text-bg-danger p-2" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>">
                <i class="bi bi-x-circle" style="font-size: 1.2rem;"></i>
            </a>

            <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Edit Gallery</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" action="" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                <input type="hidden" name="gambar_lama" value="<?= $row["gambar"] ?>">
                                <div class="mb-3">
                                    <label for="judul" class="form-label">Judul</label>
                                    <input type="text" class="form-control" name="judul" value="<?= $row["judul"] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Ganti Gambar</label>
                                    <input type="file" class="form-control" name="gambar">
                                </div>
                                <div class="mb-3">
                                    <label>Gambar Lama</label><br>
                                    <img src="img/<?= $row["gambar"] ?>" class="img-fluid" width="100">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5">Hapus Gallery</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" action="" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                <input type="hidden" name="gambar" value="<?= $row["gambar"] ?>">
                                Yakin menghapus data <strong><?= $row["judul"] ?></strong>?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <input type="submit" value="hapus" name="hapus" class="btn btn-danger">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </td>
    </tr>
<?php
}
?>