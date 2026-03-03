<?php
require 'db.php';
require 'functions.php';

// Check if ID exists
if (!isset($_GET['id'])) {
    die("No ID provided.");
}

$id = $_GET['id'];

// Fetch record
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// If record not found
if (!$data) {
    die("Record not found.");
}

// When form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    if (!validateNumber($price) || !validateNumber($qty)) {
        die("Price and Quantity must not be negative.");
    }

    $total = computeTotal($price, $qty);

    $sql = "UPDATE transactions 
            SET item=:item, price=:price, qty=:qty, total=:total
            WHERE id=:id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item' => $item,
        ':price' => $price,
        ':qty' => $qty,
        ':total' => $total,
        ':id' => $id
    ]);

    redirect("read.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Edit Transaction</h2>

    <form method="post">
        Item:
        <input type="text" name="item" value="<?= htmlspecialchars($data['item']) ?>" required>

        Price:
        <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>" required>

        Qty:
        <input type="number" name="qty" value="<?= $data['qty'] ?>" required>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="read.php">Back to List</a>
</div>

</body>
</html>