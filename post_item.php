<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $itemName = $_POST['itemName'];
    $itemDescription = $_POST['itemDescription'];
    $itemPrice = $_POST['itemPrice'];
    $sellerId = $_POST['sellerId']; // This should come from session or login system
    $categoryId = $_POST['categoryId'];

    // Check if SellerId exists
    $checkSeller = $conn->prepare("SELECT * FROM Seller WHERE SellerId = ?");
    $checkSeller->execute([$sellerId]);
    if ($checkSeller->rowCount() == 0) {
        echo "Error: Seller ID does not exist.";
        exit; // Stop the script if seller ID is not valid
    }

    $sql = "INSERT INTO Item (ItemName, ItemDescription, ItemPrice, SellerId, CategoryId) VALUES (?, ?, ?, ?, ?)";
    
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([$itemName, $itemDescription, $itemPrice, $sellerId, $categoryId]);
        echo "Item posted successfully!";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<form method="post">
    Item Name: <input type="text" name="itemName" required><br>
    Description: <textarea name="itemDescription" required></textarea><br>
    Price: <input type="number" name="itemPrice" required><br>
    Seller ID: <input type="number" name="sellerId" required><br>
    Category ID: <input type="number" name="categoryId" required><br>
    <input type="submit" value="Post Item">
</form>
