<?php
header("Content-Type: application/json");
error_reporting(0);

$conn = new mysqli("localhost", "root", "", "pharmacy");

$name = $_GET['name'] ?? '';

if ($name == "") {
    echo json_encode(["status" => "empty"]);
    exit;
}

$q = $conn->query("SELECT * FROM invoices 
                   WHERE patient LIKE '%$name%' 
                   ORDER BY id DESC");

if ($q->num_rows == 0) {
    echo json_encode(["status" => "notfound"]);
    exit;
}

$allBills = [];

while ($inv = $q->fetch_assoc()) {

    // Decode items stored inside invoice table
    $storedItems = json_decode($inv["items"], true);
    $convertedItems = [];

    if ($storedItems && is_array($storedItems)) {
        foreach ($storedItems as $it) {
            $convertedItems[] = [
                "drugCode" => $it["drugcode"] ?? "",
                "productName" => $it["name"] ?? "",
                "qty" => $it["qty"] ?? "",
                "price" => $it["price"] ?? "",
                "amount" => $it["amount"] ?? ""
            ];
        }
    }

    $allBills[] = [
        "invoice" => $inv,
        "items" => $convertedItems
    ];
}

echo json_encode([
    "status" => "ok",
    "bills" => $allBills
]);
?>
