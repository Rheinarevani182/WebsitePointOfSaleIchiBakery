<?php 
include 'config.php';

// ================= AMANKAN ID =================
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
  die("ID tidak valid");
}

// ================= AMBIL DATA =================
$t = $conn->query("SELECT * FROM transaksi WHERE id=$id")->fetch_assoc();

if(!$t){
  die("Transaksi tidak ditemukan");
}

$d = $conn->query("SELECT * FROM detail WHERE transaksi_id=$id");

$total_qty = 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>

/* STRUK STYLE */
body{
  font-family: 'Courier New', monospace;
  width: 280px;
  margin: auto;
  color: #000;
  font-size: 12px;
}

/* CENTER */
.center{
  text-align: center;
}

/* GARIS */
.line{
  border-top: 1px dashed #000;
  margin: 8px 0;
}

/* FLEX */
.flex{
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* ITEM */
.item{
  margin-bottom: 6px;
}

/* NAMA PRODUK */
.nama{
  font-weight: bold;
}

/* FOOTER */
.footer{
  text-align: center;
  margin-top: 10px;
  font-size: 11px;
}

/* PRINT SETTING */
@media print {
  body{
    margin: 0;
  }
}

</style>
</head>

<body onload="window.print()">

<!-- HEADER -->
<div class="center">
  <img src="logo.png" width="60" onerror="this.style.display='none'"><br>
  <b style="font-size:14px;">KARIS JAYA SHOP</b><br>
  Jl. Dr. Ir. H. Soekarno No.19<br>
  Surabaya<br>
  Telp: 0812345678
</div>

<div class="line"></div>

<!-- INFO -->
<div class="flex">
  <span><?= date('d/m/Y', strtotime($t['tanggal'])) ?></span>
  <span>ID: <?= $t['id'] ?></span>
</div>

<div class="flex">
  <span><?= date('H:i', strtotime($t['tanggal'])) ?></span>
  <span><?= htmlspecialchars($t['metode']) ?></span>
</div>

<div class="line"></div>

<!-- ITEM -->
<?php while($x = $d->fetch_assoc()): 
$total_qty += $x['qty'];
?>

<div class="item">
  <div class="nama"><?= htmlspecialchars($x['nama']) ?></div>
  <div class="flex">
    <span><?= $x['qty'] ?> x <?= number_format($x['harga']) ?></span>
    <span><?= number_format($x['subtotal']) ?></span>
  </div>
</div>

<?php endwhile; ?>

<div class="line"></div>

<!-- TOTAL -->
<div class="flex">
  <span>Total Item</span>
  <span><?= $total_qty ?></span>
</div>

<div class="flex">
  <span>Subtotal</span>
  <span>Rp <?= number_format($t['total']) ?></span>
</div>

<div class="flex" style="font-size:14px;">
  <b>TOTAL</b>
  <b>Rp <?= number_format($t['total']) ?></b>
</div>

<div class="flex">
  <span>Bayar (<?= htmlspecialchars($t['metode']) ?>)</span>
  <span>Rp <?= number_format($t['total']) ?></span>
</div>

<div class="flex">
  <span>Kembali</span>
  <span>Rp 0</span>
</div>

<div class="line"></div>

<!-- FOOTER -->
<div class="footer">
  Terima Kasih 🙏<br>
  Atas Kunjungan Anda<br><br>

  Kritik & Saran:<br>
  www.tokoroti.com
</div>

</body>
</html>