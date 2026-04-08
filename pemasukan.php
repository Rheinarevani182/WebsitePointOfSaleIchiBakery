<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pemasukan</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
  font-family:'Poppins',sans-serif;
  padding:20px;
  background:linear-gradient(135deg,#eef2f3,#dfe9f3);
}

h1{
  text-align:center;
  margin-bottom:20px;
  color:#2c3e50;
}

/* tombol kembali */
.back-btn{
  display:inline-block;
  margin-bottom:15px;
  padding:10px 15px;
  background:#e67e22;
  color:white;
  text-decoration:none;
  border-radius:8px;
}

/* filter */
.filter-box{
  background:white;
  padding:15px;
  border-radius:12px;
  box-shadow:0 4px 10px rgba(0,0,0,0.08);
  margin-bottom:20px;
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  justify-content:space-between;
}

.filter-box input{
  padding:8px;
  border-radius:8px;
  border:1px solid #ccc;
}

.filter-box button{
  padding:8px 15px;
  border:none;
  border-radius:8px;
  background:#3498db;
  color:white;
  cursor:pointer;
}

/* grafik */
.chart-box{
  background:white;
  padding:15px;
  border-radius:12px;
  margin-bottom:20px;
  box-shadow:0 4px 10px rgba(0,0,0,0.08);
  max-width:600px;
  margin-left:auto;
  margin-right:auto;
}

.chart-box canvas{
  max-height:250px;
}

/* table */
table{
  width:100%;
  border-collapse:collapse;
  background:white;
  border-radius:12px;
  overflow:hidden;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th, td{
  padding:12px;
  text-align:center;
}

th{
  background:linear-gradient(135deg,#27ae60,#2ecc71);
  color:white;
}

tr:nth-child(even){background:#f9f9f9;}
tr:hover{background:#f1f7ff;}

.total{
  margin-top:20px;
  font-size:18px;
  font-weight:bold;
  text-align:right;
  background:white;
  padding:15px;
  border-radius:12px;
}

/* tombol detail */
.btn-detail{
  background:#2ecc71;
  color:white;
  border:none;
  padding:6px 10px;
  border-radius:6px;
  cursor:pointer;
}

.btn-detail:hover{
  background:#27ae60;
}
</style>

</head>
<body>

<h1>📊 Data Pemasukan</h1>
<a href="index.php" class="back-btn">⬅ Kembali</a>

<!-- ================= FILTER ================= -->
<form method="GET" class="filter-box">

  <div>
    <label>Tanggal</label><br>
    <input type="date" name="tanggal" value="<?= $_GET['tanggal'] ?? '' ?>">
  </div>

  <div>
    <label>Bulan</label><br>
    <input type="month" name="bulan" value="<?= $_GET['bulan'] ?? '' ?>">
  </div>

  <div style="display:flex;align-items:end;gap:10px;">
    <button type="submit">Filter</button>
    <a href="pemasukan.php">
      <button type="button" style="background:#95a5a6;">Reset</button>
    </a>
  </div>

</form>

<!-- ================= GRAFIK ================= -->
<div class="chart-box">
  <h3 style="text-align:center;margin-bottom:10px;">Grafik Pemasukan Bulanan</h3>
  <canvas id="chart"></canvas>
</div>

<?php
// filter
$where = "";

if(!empty($_GET['tanggal'])){
  $tanggal = $_GET['tanggal'];
  $where = "WHERE DATE(tanggal) = '$tanggal'";
}
elseif(!empty($_GET['bulan'])){
  $bulan = $_GET['bulan'];
  $where = "WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
}

// ambil data
$total_semua = 0;
$res = $conn->query("SELECT * FROM transaksi $where ORDER BY id DESC");
?>

<!-- ================= TABLE ================= -->
<table>
<tr>
  <th>ID</th>
  <th>Tanggal</th>
  <th>Metode</th>
  <th>Total</th>
  <th>Aksi</th>
</tr>

<?php while($r = $res->fetch_assoc()):
$total_semua += $r['total'];
?>

<tr>
  <td><?= $r['id'] ?></td>
  <td><?= $r['tanggal'] ?></td>
  <td><?= $r['metode'] ?></td>
  <td>Rp <?= number_format($r['total']) ?></td>
  <td>
    <a href="detail.php?id=<?= $r['id'] ?>" target="_blank">
      <button class="btn-detail">Detail</button>
    </a>
  </td>
</tr>

<?php endwhile; ?>

</table>

<div class="total">
Total Pemasukan: Rp <?= number_format($total_semua) ?>
</div>

<?php
// data grafik
$grafik = $conn->query("
  SELECT DATE_FORMAT(tanggal,'%Y-%m') as bulan, SUM(total) as total
  FROM transaksi
  GROUP BY bulan
  ORDER BY bulan ASC
");

$bulan = [];
$total = [];

while($g = $grafik->fetch_assoc()){
  $bulan[] = $g['bulan'];
  $total[] = $g['total'];
}
?>

<script>
const ctx = document.getElementById('chart').getContext('2d');

// gradient warna
let gradient = ctx.createLinearGradient(0, 0, 0, 200);
gradient.addColorStop(0, "rgba(46,204,113,0.4)");
gradient.addColorStop(1, "rgba(46,204,113,0)");

new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode($bulan) ?>,
    datasets: [{
      label: 'Pemasukan (Rp)',
      data: <?= json_encode($total) ?>,
      borderColor: "#2ecc71",
      backgroundColor: gradient,
      pointBackgroundColor: "#27ae60",
      pointRadius: 4,
      borderWidth: 3,
      tension: 0.4,
      fill: true
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,

    plugins: {
      legend: {
        labels: { font: { size: 12 } }
      },
      tooltip: {
        callbacks: {
          label: function(context){
            return "Rp " + context.raw.toLocaleString();
          }
        }
      }
    },

    scales: {
      y: {
        ticks: {
          callback: function(value){
            return "Rp " + value.toLocaleString();
          }
        }
      }
    }
  }
});
</script>

</body>
</html>