<?php
include 'db.php'; // Database connection file

// Handle the invoice selection and payment submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['invoiceId'])) {
    $invoiceId = $_POST['invoiceId'];
    $enteredAmount = $_POST['amount'] ?? 0;

    // Fetch the invoice details to check status and amount
    $stmt = $conn->prepare("SELECT PaymentStatus, PaymentAmount, PaymentMethod FROM Invoice WHERE InvoiceId = ?");
    $stmt->execute([$invoiceId]);
    $invoice = $stmt->fetch();

    if ($invoice && $invoice['PaymentStatus'] == 'Unpaid') {
        // Check if the entered amount matches the invoice amount
        if ($enteredAmount == $invoice['PaymentAmount']) {
            // Update invoice to Paid if amounts match
            $updateStmt = $conn->prepare("UPDATE Invoice SET PaymentStatus = 'Paid' WHERE InvoiceId = ?");
            $updateStmt->execute([$invoiceId]);
            echo "Payment successful! Thank you.";
        } else {
            echo "Payment failed: The amount entered does not match the invoice amount.";
        }
    } else {
        echo "Invoice already paid or does not exist.";
    }
}

// Form to select an invoice
?>
<form method="post">
    <label for="invoiceId">Select Invoice:</label>
    <select name="invoiceId" onchange="this.form.submit()">
        <option value="">Select an invoice</option>
        <?php
        $stmt = $conn->prepare("SELECT InvoiceId FROM Invoice WHERE PaymentStatus = 'Unpaid'");
        $stmt->execute();
        $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($invoices as $invoice) {
            echo "<option value=\"{$invoice['InvoiceId']}\"". (isset($_POST['invoiceId']) && $_POST['invoiceId'] == $invoice['InvoiceId'] ? ' selected' : '') .">Invoice #{$invoice['InvoiceId']}</option>";
        }
        ?>
    </select>
</form>

<?php
// If an invoice is selected, show the payment details
if (!empty($_POST['invoiceId'])) {
    $stmt = $conn->prepare("SELECT PaymentMethod, PaymentAmount FROM Invoice WHERE InvoiceId = ?");
    $stmt->execute([$_POST['invoiceId']]);
    $selectedInvoice = $stmt->fetch();

    if ($selectedInvoice) {
        echo "<h3>Payment Details for Invoice #{$_POST['invoiceId']}</h3>";
        echo "<p>Method: <strong>{$selectedInvoice['PaymentMethod']}</strong></p>";
        echo "<p>Amount Due: <strong>\${$selectedInvoice['PaymentAmount']}</strong></p>";

        // Form for making a payment
        ?>
        <form method="post">
            <input type="hidden" name="invoiceId" value="<?php echo $_POST['invoiceId']; ?>">
            <label for="amount">Enter Payment Amount:</label>
            <input type="number" name="amount" required><br>
            <input type="submit" value="Make Payment">
        </form>
        <?php
    }
}
?>
