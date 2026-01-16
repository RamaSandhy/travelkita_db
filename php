<?php
header('Content-Type: application/json');
$conn = mysqli_connect("localhost", "root", "", "travelkitaa");

if (!$conn) {
    die(json_encode(["error" => "Koneksi Gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $query = mysqli_query($conn, "SELECT * FROM tiket_travel ORDER BY id DESC");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    echo json_encode($data);
} 

if ($method == 'POST') {
    $nama = $_POST['namaPenumpang'] ?? '';
    $rute = $_POST['rute'] ?? '';
    $kursi = $_POST['kursi'] ?? '';
    $harga = $_POST['harga'] ?? '80k';

    $sql = "INSERT INTO tiket_travel (namaPenumpang, rute, kursi, harga) VALUES ('$nama', '$rute', '$kursi', '$harga')";
    if(mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Data Tersimpan"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>