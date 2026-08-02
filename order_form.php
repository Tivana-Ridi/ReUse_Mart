<?php
include 'db.php'; // Make sure this points to your database connection script

// Fetch all available items to populate the dropdown
$stmt = $conn->prepare("SELECT ItemId, ItemName, ItemPrice FROM Item WHERE status = 'available'");
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form action="process_order.php" method="post">
    <label for="itemId">Select Item:</label>
    <select name="itemId" required>
        <?php foreach ($items as $item): ?>
            <option value="<?= $item['ItemId'] ?>"><?= htmlspecialchars($item['ItemName']) ?> - $<?= $item['ItemPrice'] ?></option>
        <?php endforeach; ?>
    </select><br>
    
    Quantity: <input type="number" name="quantity" min="1" value="1" required><br>
    Buyer ID: <input type="number" name="buyerId" required placeholder="Enter your Buyer ID"><br>
    Payment Method: 
    <select name="paymentMethod" required>
        <option value="Credit Card">Credit Card</option>
        <option value="PayPal">PayPal</option>
        <option value="Bank Transfer">Bank Transfer</option>
        <option value="COD">Cash on Delivery</option>
        <option value="bKash">bKash</option>
    </select><br>
    
    <input type="submit" value="Place Order">
</form>
