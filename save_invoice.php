<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "pharmacy";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("DB Error: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);

$invoice_no = $data["invoice_no"];
$date = $data["date"];
$patient = $data["patient"];
$phone = $data["phone"];

// items already contain drugCode, productName, qty, price, amount
$items = json_encode($data["items"], JSON_UNESCAPED_UNICODE);

// total
$total = $data["total"];

$sql = "INSERT INTO invoices (invoice_no, date, patient, phone, items, total)
        VALUES ('$invoice_no', '$date', '$patient', '$phone', '$items', '$total')";

if($conn->query($sql)){
    echo "ok";
} else {
    echo "error: " . $conn->error;
}

$conn->close();
?>
