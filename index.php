<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>POS Toko Roti</title>
<link rel="stylesheet" href="style.css">

<style>

/* ===== GLOBAL ===== */
body{
  font-family:'Poppins', sans-serif;
  background:#f4f6f9;
  margin:0;
  padding:20px;
}

h1{
  text-align:center;
  margin-bottom:10px;
}

.link{
  display:inline-block;
  margin-bottom:15px;
  padding:10px 15px;
  background:#3498db;
  color:white;
  text-decoration:none;
  border-radius:8px;
}

/* ===== GRID ===== */
.grid{
  display:grid;
  grid-template-columns:2fr 1fr;
  gap:20px;
}

/* ===== PRODUK ===== */
.products{
  background:white;
  padding:15px;
  border-radius:12px;
  box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.products h2{
  margin-bottom:10px;
}

.products .card{
  width:140px;
  display:inline-block;
  margin:10px;
  background:#fff;
  border-radius:12px;
  padding:10px;
  text-align:center;
  cursor:pointer;
  box-shadow:0 3px 8px rgba(0,0,0,0.1);
  transition:0.2s;
}

.products .card:hover{
  transform:scale(1.05);
}

.products img{
  width:100%;
  border-radius:10px;
}

/* ===== CART ===== */
.cart{
  background:white;
  padding:15px;
  border-radius:12px;
  box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.cart h2{
  margin-bottom:10px;
}

/* ITEM */
.cart-item{
  background:#fdfdfd;
  padding:10px;
  border-radius:10px;
  margin-bottom:10px;
  border:1px solid #eee;
}

.cart-top{
  display:flex;
  justify-content:space-between;
  font-weight:bold;
}

.cart-bottom{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-top:5px;
}

/* QTY */
.qty-control{
  display:flex;
  gap:5px;
}

.qty-control button{
  padding:4px 8px;
  background:#eee;
  border-radius:6px;
}

.qty-control button:hover{
  background:#ddd;
}

/* DELETE */
.remove-btn{
  background:#e74c3c;
  color:white;
  padding:4px 8px;
  border-radius:6px;
}

/* ===== BUTTON ===== */
button{
  padding:10px;
  border:none;
  border-radius:8px;
  cursor:pointer;
  width:100%;
  margin-top:5px;
}

button.active{
  background:#27ae60;
  color:white;
}

button:disabled{
  background:#ccc;
  color:#666;
}

/* ===== CASH BOX ===== */
.cash-box{
  background:#f9f9f9;
  padding:10px;
  border-radius:10px;
  margin-top:10px;
}

.cash-box input{
  width:100%;
  padding:8px;
  border-radius:6px;
  border:1px solid #ccc;
}

/* ===== RESPONSIVE ===== */
@media(max-width:800px){
  .grid{
    grid-template-columns:1fr;
  }
}

</style>
</head>

<body>

<h1>🍞 POS Toko Roti</h1>
<a class="link" href="pemasukan.php">📊 Lihat Pemasukan</a>

<div class="grid">

<!-- PRODUK -->
<div class="products">
<h2>Produk</h2>

<?php
$res = $conn->query("SELECT * FROM produk");
while($p = $res->fetch_assoc()){
?>
<div class="card" onclick="addToCart(<?= $p['id'] ?>,'<?= htmlspecialchars($p['nama'],ENT_QUOTES) ?>',<?= $p['harga'] ?>)">
  <img src="uploads/<?= $p['foto'] ?>" onerror="this.src='no-image.png'">
  <p><?= $p['nama'] ?><br>Rp <?= number_format($p['harga']) ?></p>
</div>
<?php } ?>
</div>

<!-- CART -->
<div class="cart">
<h2>Keranjang</h2>

<div id="cart"></div>

<hr>

<h3>Total: Rp <span id="total">0</span></h3>

<h3>Metode Pembayaran</h3>
<select id="method" onchange="handleMethod()" style="width:100%;padding:8px;border-radius:6px;">
  <option value="">-- Pilih Metode --</option>
  <option value="Cash">Cash</option>
  <option value="QRIS">QRIS</option>
  <option value="DANA">DANA</option>
</select>

<!-- CASH -->
<div id="cashBox" class="cash-box" style="display:none;">
  <label>Uang Bayar</label>
  <input type="number" id="bayar" oninput="hitungKembalian()">

  <br><br>

  <label>Kembalian</label>
  <input type="text" id="kembalian" readonly>
</div>

<button id="btnSimpan" onclick="saveTransaction()" disabled>Simpan</button>
<button id="btnPrint" onclick="printStruk()" disabled>Cetak Struk</button>

</div>
</div>

<script>
let cart = [];
let lastID = null;

// METHOD
function handleMethod(){
    let method = document.getElementById("method").value;
    document.getElementById("cashBox").style.display =
        method === "Cash" ? "block" : "none";
    updateButtons();
}

// HITUNG
function hitungKembalian(){
    let bayar = parseInt(document.getElementById("bayar").value) || 0;
    let total = cart.reduce((sum, i)=>sum+i.price*i.qty,0);

    let kembali = bayar - total;

    document.getElementById("kembalian").value =
        kembali >= 0 ? "Rp " + kembali.toLocaleString() : "Kurang!";
}

// BUTTON
function updateButtons(){
    let method = document.getElementById("method").value;

    if(cart.length>0 && method!=""){
        btnSimpan.disabled=false;
        btnSimpan.classList.add("active");
    }else{
        btnSimpan.disabled=true;
        btnSimpan.classList.remove("active");
    }
}

// CART
function addToCart(id,name,price){
    let item = cart.find(i=>i.id===id);
    item ? item.qty++ : cart.push({id,name,price,qty:1});
    renderCart();
}

function plusItem(i){ cart[i].qty++; renderCart(); }
function minusItem(i){
    cart[i].qty--;
    if(cart[i].qty<=0) cart.splice(i,1);
    renderCart();
}
function removeItem(i){ cart.splice(i,1); renderCart(); }

// RENDER
function renderCart(){
    let div = document.getElementById("cart");
    let total=0;

    if(cart.length===0){
        div.innerHTML="<p style='text-align:center'>Keranjang kosong</p>";
        document.getElementById("total").innerText="0";
        updateButtons();
        return;
    }

    let html="";
    cart.forEach((item,i)=>{
        let sub=item.price*item.qty;
        total+=sub;

        html+=`
        <div class="cart-item">
          <div class="cart-top">
            <span>${item.name}</span>
            <span>Rp ${sub.toLocaleString()}</span>
          </div>
          <div class="cart-bottom">
            <div class="qty-control">
              <button onclick="minusItem(${i})">➖</button>
              ${item.qty}
              <button onclick="plusItem(${i})">➕</button>
            </div>
            <button class="remove-btn" onclick="removeItem(${i})">✕</button>
          </div>
        </div>`;
    });

    div.innerHTML=html;
    document.getElementById("total").innerText=total.toLocaleString();

    hitungKembalian();
    updateButtons();
}

// SIMPAN
function saveTransaction(){
    let method = document.getElementById("method").value;
    let total = cart.reduce((s,i)=>s+i.price*i.qty,0);

    let bayar = document.getElementById("bayar").value || 0;
    let kembali = bayar - total;

    if(method==="Cash" && bayar < total){
        alert("Uang tidak cukup!");
        return;
    }

    fetch("save_transaksi.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({cart,total,method,bayar,kembali})
    })
    .then(res=>res.json())
    .then(data=>{
        if(!data.id){
            alert("Gagal simpan!");
            return;
        }

        lastID=data.id;

        btnSimpan.disabled=true;
        btnPrint.disabled=false;
        btnPrint.classList.add("active");

        alert("Berhasil! Klik CETAK STRUK");
    });
}

// CETAK
function printStruk(){
    window.open("struk.php?id="+lastID,"_blank");

    cart=[];
    renderCart();
    document.getElementById("method").value="";
    document.getElementById("bayar").value="";
    document.getElementById("kembalian").value="";
    document.getElementById("cashBox").style.display="none";

    btnPrint.disabled=true;
    btnPrint.classList.remove("active");

    updateButtons();
}
</script>

</body>
</html>