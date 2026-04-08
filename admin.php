<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Produk</title>
<link rel="stylesheet" href="style.css">

<style>
body{
  background:#f4f6f9;
}

/* JUDUL */
h1{
  text-align:center;
  margin-bottom:20px;
}

/* GRID */
.container{
  display:grid;
  grid-template-columns:1fr 2fr;
  gap:20px;
}

/* BOX */
.box{
  background:#fff;
  padding:20px;
  border-radius:15px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* FORM */
.box input{
  width:100%;
  padding:10px;
  border-radius:8px;
  border:1px solid #ccc;
  margin-bottom:10px;
}

/* BUTTON */
button{
  padding:10px;
  border:none;
  border-radius:8px;
  cursor:pointer;
  transition:0.3s;
}

.save{
  background:#27ae60;
  color:white;
}
.save:hover{
  background:#1e874b;
}

.delete{
  background:#e74c3c;
  color:white;
}
.delete:hover{
  background:#c0392b;
}

/* LIST PRODUK */
.item{
  display:flex;
  gap:15px;
  padding:15px;
  border-radius:12px;
  margin-bottom:15px;
  background:#fafafa;
  box-shadow:0 3px 8px rgba(0,0,0,0.05);
  transition:0.3s;
}

.item:hover{
  transform:translateY(-3px);
}

/* GAMBAR */
.img-admin{
  width:90px;
  height:90px;
  object-fit:cover;
  border-radius:10px;
  border:2px solid #eee;
}

/* FORM DALAM ITEM */
.item form{
  margin-top:10px;
}

/* RESPONSIVE */
@media(max-width:768px){
  .container{
    grid-template-columns:1fr;
  }

  .item{
    flex-direction:column;
    align-items:center;
    text-align:center;
  }

  .img-admin{
    width:120px;
    height:120px;
  }
}
</style>

</head>
<body>

<h1>🧑‍💼 Admin Produk</h1>

<div class="container">

<!-- ================= TAMBAH PRODUK ================= -->
<div class="box">
<h2>Tambah Produk</h2>

<form method="POST" enctype="multipart/form-data">
  Nama Produk
  <input name="nama" required autofocus>

  Harga
  <input name="harga" type="number" required>

  Foto
  <input type="file" name="foto" required>

  <button class="save" name="simpan">Simpan</button>
</form>
</div>

<?php
// folder upload
$upload_dir = __DIR__ . "/uploads/";
if(!is_dir($upload_dir)){
  mkdir($upload_dir, 0777, true);
}

// TAMBAH
if(isset($_POST['simpan'])){
  $nama = $conn->real_escape_string($_POST['nama']);
  $harga = $_POST['harga'];

  $allowed = ['jpg','jpeg','png','webp'];
  $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

  if(!in_array($ext, $allowed)){
    echo "<script>alert('Format gambar tidak valid!');</script>";
  } else {

    $file = time()."_".rand(100,999).".".$ext;
    $tmp = $_FILES['foto']['tmp_name'];
    $target = $upload_dir.$file;

    if(move_uploaded_file($tmp,$target)){
      $conn->query("INSERT INTO produk(nama,harga,foto)
      VALUES('$nama','$harga','$file')");
    }

    echo "<script>alert('Produk berhasil ditambahkan'); location='admin.php';</script>";
  }
}
?>

<!-- ================= LIST PRODUK ================= -->
<div class="box">
<h2>Daftar Produk</h2>

<?php
$res = $conn->query("SELECT * FROM produk ORDER BY id DESC");
while($p = $res->fetch_assoc()){
?>

<div class="item">

  <img src="uploads/<?= $p['foto'] ?>" class="img-admin" onerror="this.src='no-image.png'">

  <div style="flex:1;">
    <b style="font-size:16px;"><?= $p['nama'] ?></b><br>
    <span style="color:#27ae60;">Rp <?= number_format($p['harga']) ?></span>

    <form method="POST" enctype="multipart/form-data">

      <input type="hidden" name="id" value="<?= $p['id'] ?>">

      <input name="nama" value="<?= $p['nama'] ?>">
      <input name="harga" type="number" value="<?= $p['harga'] ?>">
      <input type="file" name="foto">

      <button class="save" name="update">Update</button>
      <button class="delete" name="hapus" onclick="return confirm('Yakin hapus?')">Hapus</button>

    </form>
  </div>

</div>

<?php } ?>
</div>

</div>

<?php
// ================= UPDATE =================
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $nama = $conn->real_escape_string($_POST['nama']);
  $harga = $_POST['harga'];

  if($_FILES['foto']['name'] != ""){

    $allowed = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    if(in_array($ext,$allowed)){

      $data = $conn->query("SELECT foto FROM produk WHERE id=$id")->fetch_assoc();
      $old = $upload_dir.$data['foto'];
      if(file_exists($old)) unlink($old);

      $file = time()."_".rand(100,999).".".$ext;
      $tmp = $_FILES['foto']['tmp_name'];
      $target = $upload_dir.$file;

      if(move_uploaded_file($tmp,$target)){
        $conn->query("UPDATE produk 
        SET nama='$nama', harga='$harga', foto='$file' 
        WHERE id=$id");
      }
    }

  } else {
    $conn->query("UPDATE produk 
    SET nama='$nama', harga='$harga' 
    WHERE id=$id");
  }

  echo "<script>alert('Produk diupdate'); location='admin.php';</script>";
}

// ================= HAPUS =================
if(isset($_POST['hapus'])){
  $id = $_POST['id'];

  $data = $conn->query("SELECT foto FROM produk WHERE id=$id")->fetch_assoc();
  $file = $upload_dir.$data['foto'];

  if(file_exists($file)) unlink($file);

  $conn->query("DELETE FROM produk WHERE id=$id");

  echo "<script>alert('Produk dihapus'); location='admin.php';</script>";
}
?>

</body>
</html>