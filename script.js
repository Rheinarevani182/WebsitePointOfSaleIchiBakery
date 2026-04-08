let cart = [];
let lastID = null;

function addToCart(name, price){
  const item = cart.find(i=>i.name===name);
  if(item){ item.qty++; }
  else{ cart.push({name, price, qty:1}); }
  renderCart();
}

function renderCart(){
  let html = "";
  let total = 0;
  cart.forEach(i=>{
    html += `<p>${i.name} x${i.qty} = ${i.price*i.qty}</p>`;
    total += i.price*i.qty;
  });
  document.getElementById("cart").innerHTML = html;
  document.getElementById("total").innerText = total;
}

function saveTransaction(){
  let total = document.getElementById("total").innerText;
  let method = document.getElementById("method").value;

  fetch("api.php",{
    method:"POST",
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({total, method})
  }).then(res=>res.json())
  .then(data=>{
    lastID = data.id;
    alert("Transaksi disimpan, silakan cek pembayaran lalu cetak struk");
  });
}

function printStruk(){
  if(!lastID){ alert("Simpan transaksi dulu!"); return; }
  window.open("struk.php?id="+lastID, "_blank");
}
