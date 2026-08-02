<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debugging output
    echo "<pre>POST Data: "; print_r($_POST); echo "</pre>";
    
    $itemId = $_POST['itemId'];
    $quantity = $_POST['quantity'];
    $buyerId = $_POST['buyerId'];
    $paymentMethod = $_POST['paymentMethod'];


    try {
        // Start transaction
        $conn->beginTransaction();

        // Insert order
        $orderSql = "INSERT INTO Orders (OrderDate, OrderQuantity, BuyerId) VALUES (NOW(), ?, ?)";
        $stmt = $conn->prepare($orderSql);
        $stmt->execute([$quantity, $buyerId]);
        $orderId = $conn->lastInsertId();

        // Fetch item price
        $stmt = $conn->prepare("SELECT ItemPrice FROM Item WHERE ItemId = ?");
        $stmt->execute([$itemId]);
        $itemPrice = $stmt->fetchColumn();

        // Calculate total price
        $totalPrice = $quantity * $itemPrice;

        // Insert invoice
     // Insert invoice
     $invoiceSql = "INSERT INTO Invoice (PaymentStatus, PaymentAmount, PaymentMethod, OrderId, BuyerId) VALUES ('Unpaid', ?, ?, ?, ?)";
     $stmt = $conn->prepare($invoiceSql);
     $stmt->execute([$totalPrice, $paymentMethod, $orderId, $buyerId]);


        // Commit transaction
        $conn->commit();

        echo "Order placed and invoice created successfully!";
    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>
