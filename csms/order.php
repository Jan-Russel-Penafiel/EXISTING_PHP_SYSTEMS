<?php
// Start session
session_start();

// Check if customer is already logged in
if (!isset($_SESSION['email'])) {
    echo "Customer not logged in.";
    exit;
}

// Use session email for the customer
$email = $_SESSION['email']; // Changed from $id to $email

// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // PHPMailer autoload

// Database connection
$servername = "localhost"; 
$username = "root";        
$password = "0922";            
$dbname = "csms"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch menu items
$sql = "SELECT * FROM menu";
$result = $conn->query($sql);

$menu_items = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menu_items[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'quantity' => $row['quantity'],
            'info' => $row['info']
        ];
    }
}

// Get order details from form
if (!isset($_POST['quantity']) || empty($_POST['quantity'])) {
    echo "No items ordered.";
    exit;
}

$order_items = $_POST['quantity'];
$total_amount = 0;
$order_details = [];

foreach ($order_items as $item_id => $quantity) {
    foreach ($menu_items as $item) {
        if ($item['id'] == $item_id) {
            // Skip items with 0 or invalid quantity, but don't exit
            if ($quantity <= 0) {
                continue;
            }
            
            // Check if the quantity is within available stock
            if ($quantity > $item['quantity']) {
                echo "Invalid quantity for item: " . htmlspecialchars($item['name']);
                exit;
            }
            
            $total_price = $item['price'] * $quantity;
            $order_details[] = [
                'name' => $item['name'],
                'quantity' => $quantity,
                'price' => number_format($total_price, 2)
            ];
            $total_amount += $total_price;

            // Update the menu quantity in the database
            $new_quantity = $item['quantity'] - $quantity;
            $update_sql = "UPDATE menu SET quantity = ? WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("ii", $new_quantity, $item['id']);
            $stmt->execute();
            $stmt->close();
        }
    }
}

// If you want to show the order details or process further:
if (!empty($order_details)) {
    // You can display or process the order details here
    echo "Order total: " . number_format($total_amount, 2);
    // More code to handle order confirmation or further processing...
} else {
    echo "No valid items in the order.";
}


// Fetch customer's email from database
$sql = "SELECT email FROM customer WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email); // Changed from $id to $email
$stmt->execute();
$stmt->bind_result($customer_email);
$stmt->fetch();
$stmt->close();

// Check if email is fetched
if (!$customer_email) {
    echo "Customer email not found.";
    exit;
}

// Validate email
if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.";
    exit;
}

// Email settings
$subject = 'Your Food Order Receipt';
$from_email = 'penafielliezl1122@gmail.com'; 
$from_name = 'Your Restaurant Name';

// Create email body
$order_summary = '<h2>Your Order Receipt</h2>';
$order_summary .= '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
$order_summary .= '<tr><th>Item</th><th>Quantity</th><th>Price</th></tr>';
foreach ($order_details as $order_item) {
    $order_summary .= '<tr>';
    $order_summary .= '<td>' . htmlspecialchars($order_item['name']) . '</td>';
    $order_summary .= '<td>' . $order_item['quantity'] . '</td>';
    $order_summary .= '<td>Php ' . $order_item['price'] . '</td>';
    $order_summary .= '</tr>';
}
$order_summary .= '<tr><td colspan="2" style="text-align: right;"><strong>Total Amount:</strong></td><td><strong>Php ' . number_format($total_amount, 2) . '</strong></td></tr>';
$order_summary .= '</table>';

echo '<div class="order-container">';
echo '<div class="order-summary">';
echo '<h2>Order Summary</h2>';
echo $order_summary;  // This is your existing order summary table
echo '</div>';

echo '<div class="payment-section">';
echo '<h3>Complete Your Payment</h3>';
echo '<div class="payment-options">';
echo '<div class="gcash-option">';
echo '<img src="https://www.gcash.com/wp-content/uploads/2019/05/GCash-Logo-PNG-1024x1024.png" alt="GCash Logo" class="gcash-logo">';
echo '<form action="https://gcash.com" method="get" target="_blank">';
echo '<button type="submit" class="gcash-button">Pay with GCash</button>';
echo '</form>';
echo '</div>';

echo '<div class="manual-payment">';
echo '<h4>Manual Payment Details</h4>';
echo '<div class="payment-details">';
echo '<p><i class="fas fa-mobile-alt"></i> GCash Number: <strong>09677726912</strong></p>';
echo '<p><i class="fas fa-envelope"></i> Send payment confirmation to: <strong>support@yourrestaurant.com</strong></p>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';

// Feedback section with catering theme
echo '<div class="feedback-section">';
echo '<h3>Share Your Experience</h3>';
echo '<form action="send_feedback.php" method="POST" class="feedback-form">';
echo '<div class="rating-container">';
echo '<p>How would you rate our catering service?</p>';
echo '<div class="star-rating">';
for ($i = 5; $i >= 1; $i--) {
    echo "<input type='radio' id='star$i' name='rating' value='$i'>";
    echo "<label for='star$i'><i class='fas fa-star'></i></label>";
}
echo '</div>';
echo '</div>';
echo '<textarea name="feedback" placeholder="Tell us about your catering experience..."></textarea>';
echo '<button type="submit" class="submit-feedback">Submit Feedback</button>';
echo '</form>';
echo '</div>';
echo '</div>';

// Send order receipt email with PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'penafielliezl1122@gmail.com';
    $mail->Password = 'jryi njov tqmd ogct'; // Use environment variables in production
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('penafielliezl1122@gmail.com', 'Order Receipt');
    $mail->addAddress($customer_email);

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $order_summary;

    $mail->send();
    echo 'Order receipt has been sent to your email.';
} catch (Exception $e) {
    echo "Error: {$mail->ErrorInfo}";
}

// Feedback form processing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback'])) {
    $feedback = htmlspecialchars($_POST['feedback']);
    $feedback_subject = 'Customer Feedback';

    // Validate feedback to ensure it is not empty
    if (empty($feedback)) {
        echo '<p style="color: red; font-size: 16px;">Please enter your feedback before submitting.</p>';
    } else {
        // Send feedback email
        $feedback_email = 'penafielliezl1122@gmail.com'; // The email where feedback will be sent
        $feedback_message = '<h2>Customer Feedback</h2>';
        $feedback_message .= '<p>' . $feedback . '</p>';

        // Send the feedback email using PHPMailer
        try {
            $mail->clearAddresses();
            $mail->addAddress($feedback_email);

            $mail->Subject = $feedback_subject;
            $mail->Body = $feedback_message;

            $mail->send();
            echo '<p style="color: green; font-size: 16px;">Thank you for your feedback!</p>';
        } catch (Exception $e) {
            echo "Error sending feedback: {$mail->ErrorInfo}";
        }
    }
}

$conn->close();
?>

<style>
    body {
        background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.9)),
                    url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0');
        background-size: cover;
        background-attachment: fixed;
        font-family: 'Arial', sans-serif;
        color: #333;
        line-height: 1.6;
    }

    .order-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 30px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .order-summary {
        margin-bottom: 40px;
    }

    .order-summary h2 {
        color: #8B4513;
        font-size: 28px;
        margin-bottom: 20px;
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background: #8B4513;
        color: white;
        padding: 15px;
    }

    td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }

    .payment-section {
        background: #f9f9f9;
        padding: 25px;
        border-radius: 10px;
        margin-top: 30px;
    }

    .payment-options {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .gcash-option {
        flex: 1;
        min-width: 250px;
        text-align: center;
    }

    .gcash-logo {
        width: 100px;
        margin-bottom: 15px;
    }

    .gcash-button {
        background: #00b3b3;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .gcash-button:hover {
        background: #009999;
        transform: translateY(-2px);
    }

    .manual-payment {
        flex: 1;
        min-width: 250px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .payment-details p {
        margin: 10px 0;
    }

    .feedback-section {
        margin-top: 40px;
        padding: 25px;
        background: #fff;
        border-radius: 10px;
    }

    .feedback-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 10px;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        color: #ddd;
        font-size: 24px;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffd700;
    }

    textarea {
        width: 100%;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        resize: vertical;
        min-height: 100px;
    }

    .submit-feedback {
        background: #8B4513;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        align-self: center;
        transition: all 0.3s ease;
    }

    .submit-feedback:hover {
        background: #A0522D;
        transform: translateY(-2px);
    }
</style>
