<?php
$sql1 = "SELECT * FROM article ORDER BY tanggal DESC";
$hasil1 = $conn->query($sql1);
$jumlah_article = $hasil1->num_rows;

$sql2 = "SELECT * FROM gallery ORDER BY tanggal DESC";
$hasil2 = $conn->query($sql2);
$jumlah_gallery = $hasil2->num_rows;

$foto_profil = $_SESSION['foto']; 
$username = $_SESSION['username'];

if ($foto_profil != '' && file_exists("img/$foto_profil")) {
    $img_src = "img/$foto_profil";
} else {
    $img_src = "https://api.dicebear.com/9.x/avataaars/svg?seed=" . $username;
}
?>

<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
    <div class="col-md-12 text-center mb-4">
        <h4 class="text-secondary">Selamat Datang,</h4>
        <h1 class="text-danger fw-bold mb-4"><?= $username ?></h1>
        
        <div class="position-relative d-inline-block">
            <img src="<?= $img_src ?>" class="rounded-circle border border-danger border-3 shadow" style="width: 200px; height: 200px; object-fit: cover;">
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 mb-5 bg-body-tertiary rounded h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title text-secondary"><i class="bi bi-newspaper"></i> Article</h5> 
                </div>
                <span class="badge rounded-circle text-bg-danger p-3 fs-4"><?php echo $jumlah_article; ?></span>
            </div>
        </div>
    </div> 
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 mb-5 bg-body-tertiary rounded h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title text-secondary"><i class="bi bi-camera"></i> Gallery</h5> 
                </div>
                <span class="badge rounded-circle text-bg-danger p-3 fs-4"><?php echo $jumlah_gallery; ?></span>
            </div>
        </div>
    </div> 
</div>