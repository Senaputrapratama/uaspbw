<?php
include "koneksi.php";
include "upload_foto.php";
if (!isset($_SESSION['id'])) {
    $user_sess = $_SESSION['username'];
    $sql_id = "SELECT id, foto FROM user WHERE username = '$user_sess'";
    $res_id = $conn->query($sql_id);
    $data_sess = $res_id->fetch_assoc();
    $_SESSION['id'] = $data_sess['id'];
    $_SESSION['foto'] = $data_sess['foto'];
}

$id = $_SESSION['id'];

if (isset($_POST['simpan'])) {
    $password_baru = $_POST['password_baru'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];
    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
            if ($_POST['foto_lama'] != '' && file_exists('img/' . $_POST['foto_lama'])) {
                unlink('img/' . $_POST['foto_lama']);
            }
        } else {
            echo "<script>alert('" . $cek_upload['message'] . "');</script>";
            die;
        }
    } else {
        $gambar = $_POST['foto_lama'];
    }
    if ($password_baru == '') {
        $stmt = $conn->prepare("UPDATE user SET foto = ? WHERE id = ?");
        $stmt->bind_param("si", $gambar, $id);
    } else {
        $password_hash = md5($password_baru);
        $stmt = $conn->prepare("UPDATE user SET password = ?, foto = ? WHERE id = ?");
        $stmt->bind_param("ssi", $password_hash, $gambar, $id);
    }

    $simpan = $stmt->execute();
    if ($simpan) {
        $_SESSION['foto'] = $gambar; 
        echo "<script>alert('Update Profil Sukses'); document.location='admin.php?page=profile';</script>";
    } else {
        echo "<script>alert('Update Profil Gagal'); document.location='admin.php?page=profile';</script>";
    }
    $stmt->close();
}

$sql = "SELECT * FROM user WHERE id = '$id'";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4 class="mb-4 text-secondary">profile</h4>
            <form method="post" action="" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="username" class="form-label text-secondary">Username</label>
                    <input type="text" class="form-control" name="username" value="<?= $data['username'] ?>" readonly>
                </div>
                <div class="mb-3">
                    <label for="password_baru" class="form-label text-secondary">Ganti Password</label>
                    <input type="password" class="form-control" name="password_baru" placeholder="Tuliskan Password Baru Jika Ingin Mengganti Password Saja">
                </div>
                <div class="mb-3">
                    <label for="gambar" class="form-label text-secondary">Ganti Foto Profil</label>
                    <input type="file" class="form-control" name="gambar">
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Foto Profil Saat Ini</label><br>
                    <?php
                    if ($data['foto'] != '' && file_exists('img/' . $data['foto'])) {
                        $img_src = "img/" . $data['foto'];
                    } else {
                        $img_src = "https://api.dicebear.com/9.x/avataaars/svg?seed=" . $data['username'];
                    }
                    ?>
                    <img src="<?= $img_src ?>" class="img-thumbnail rounded" style="width: 150px; height: 150px; object-fit: cover;">
                    <input type="hidden" name="foto_lama" value="<?= $data['foto'] ?>">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary" name="simpan">simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>