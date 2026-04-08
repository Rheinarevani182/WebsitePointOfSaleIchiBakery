<?php
include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

// VALIDASI
if(!$data){
    echo json_encode(["error"=>"Data kosong"]);
    exit;
}

$total   = (int)$data['total'];
$method  = $conn->real_escape_string($data['method']);
$cart    = $data['cart'];

$bayar   = isset($data['bayar']) ? (int)$data['bayar'] : 0;
$kembali = isset($data['kembali']) ? (int)$data['kembali'] : 0;

// VALIDASI CART
if(empty($cart) || $method == ""){
    echo json_encode(["error"=>"Data tidak lengkap"]);
    exit;
}

// VALIDASI KHUSUS CASH
if($method === "Cash"){
    if($bayar < $total){
        echo json_encode(["error"=>"Uang kurang"]);
        exit;
    }
}

// ================= SIMPAN TRANSAKSI =================
$query = "INSERT INTO transaksi (tanggal, metode, total, bayar, kembali)
          VALUES (NOW(), '$method', '$total', '$bayar', '$kembali')";

if(!$conn->query($query)){
    echo json_encode([
        "error" => "Gagal simpan transaksi",
        "debug" => $conn->error
    ]);
    exit;
}

// AMBIL ID
$id = $conn->insert_id;

// ================= SIMPAN DETAIL =================
foreach($cart as $item){

    $nama = $conn->real_escape_string($item['name']);
    $harga = (int)$item['price'];
    $qty = (int)$item['qty'];
    $subtotal = $harga * $qty;

    $conn->query("INSERT INTO detail (transaksi_id, nama, harga, qty, subtotal)
                  VALUES ('$id', '$nama', '$harga', '$qty', '$subtotal')");
}

// ================= RESPONSE =================
echo json_encode([
    "id" => $id,
    "status" => "success"
]);