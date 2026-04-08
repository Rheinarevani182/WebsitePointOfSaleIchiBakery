<?php
include 'config.php';

$id = $_GET['id'];

$t = $conn->query("SELECT * FROM transaksi WHERE id=$id")->fetch_assoc();
$d = $conn->query("SELECT * FROM detail WHERE transaksi_id=$id");

$total_qty = 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Detail Transaksi</title>

<style>
body{
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg,#eef2f3,#dfe9f3);
  padding:20px;
}

/* CARD */
.card{
  max-width:400px;
  margin:auto;
  background:white;
  border-radius:15px;
  padding:20px;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* HEADER */
.header{
  text-align:center;
  margin-bottom:10px;
}

.header h2{
  margin:0;
}

/* LINE */
.line{
  border-top:1px dashed #999;
  margin:10px 0;
}

/* FLEX */
.flex{
  display:flex;
  justify-content:space-between;
  margin:3px 0;
}

/* ITEM */
.item{
  margin-bottom:8px;
}

/* TOTAL */
.total{
  font-weight:bold;
  font-size:16px;
}

/* BUTTON */
.back-btn{
  display:block;
  text-align:center;
  margin-top:15px;
  padding:10px;
  background:#e67e22;
  color:white;
  border-radius:8px;
  text-decoration:none;
}

.back-btn:hover{
  background:#d35400;
}
</style>

</head>
<body>

<div class="card">

<div class="header">
  <h2>🍞 KARIS JAYA SHOP</h2>
  <small>Detail Transaksi</small>
</div>

<div class="line"></div>

<div class="flex">
  <span>ID</span>
  <span><?= $t['id'] ?></span>
</div>

<div class="flex">
  <span>Tanggal</span>
  <span><?= $t['tanggal'] ?></span>
</div>

<div class="flex">
  <span>Metode</span>
  <span><?= $t['metode'] ?></span>
</div>

<div class="line"></div>

<!-- ITEM -->
<?php while($x = $d->fetch_assoc()):
$total_qty += $x['qty'];
?>

<div class="item">
  <div><b><?= $x['nama'] ?></b></div>
  <div class="flex">
    <span><?= $x['qty'] ?> x <?= number_format($x['harga']) ?></span>
    <span>Rp <?= number_format($x['subtotal']) ?></span>
  </div>
</div>

<?php endwhile; ?>

<div class="line"></div>

<div class="flex">
  <span>Total Item</span>
  <span><?= $total_qty ?></span>
</div>

<div class="flex total">
  <span>Total</span>
  <span>Rp <?= number_format($t['total']) ?></span>
</div>

<!-- CASH INFO -->
<?php if($t['metode'] == "Cash"): ?>
<div class="line"></div>

<div class="flex">
  <span>Bayar</span>
  <span>Rp <?= number_format($t['bayar']) ?></span>
</div>

<div class="flex">
  <span>Kembali</span>
  <span>Rp <?= number_format($t['kembali']) ?></span>
</div>
<?php endif; ?>

<div class="line"></div>

<div style="text-align:center;">
  Terima Kasih 🙏
</div>

<a href="pemasukan.php" class="back-btn">⬅ Kembali ke Pemasukan</a>

</div>

</body>
</html>