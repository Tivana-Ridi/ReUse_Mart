<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $usertype = $_POST['usertype']; // 'Buyer' or 'Seller'

    try {
        $conn->beginTransaction();

        $userSql = "INSERT INTO User (UserName, UserEmail, UserNumber, UserPassword, UserType) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($userSql);
        $stmt->execute([$username,$email, $phone, $password, $usertype]);
        $userId = $conn->lastInsertId(); // Capture the last inserted user ID

        // Based on UserType, insert into either Seller or Buyer table
        if ($usertype === 'Seller') {
            $sellerSql = "INSERT INTO Seller (SellerId, SellerName, SellerNumber, SellerAddress) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sellerSql);
            $stmt->execute([$userId, $username, $phone, $address]); // Include phone and address
        } elseif ($usertype === 'Buyer') {
            $buyerSql = "INSERT INTO Buyer (BuyerId, BuyerName, BuyerNumber, BuyerAddress) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($buyerSql);
            $stmt->execute([$userId, $username, $phone, $address]);
        }
        $conn->commit();
        echo "User and $usertype registered successfully!";
    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>

<form method="post">
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Phone Number: <input type="text" name="phone" required><br>
    Address: <input type="text" name="address" required><br>
    Password: <input type="password" name="password" required><br>
    User Type: <select name="usertype">
        <option value="Buyer">Buyer</option>
        <option value="Seller">Seller</option>
    </select><br>
    <input type="submit" value="Register">
</form>
