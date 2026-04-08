<?php
include 'config.php';
$data=json_decode(file_get_contents("php://input"),true);

$conn->query("INSERT INTO transaksi(total,metode) VALUES('{$data['total']}','{$data['method']}')");
$id=$conn->insert_id;

foreach($data['cart'] as $c){
 $conn->query("INSERT INTO detail(transaksi_id,produk_id,nama,qty,harga,subtotal)
 VALUES('$id','{$c['id']}','{$c['name']}','{$c['qty']}','{$c['price']}','".($c['qty']*$c['price'])."')");
}

echo json_encode(["id"=>$id]);
