<?php
session_start();
$conn = new mysqli("localhost", "root", "", "parts_leaderboard");
if ($conn->connect_error) die("Connection failed");

$message = "";
$points = 0;

// فون نمبر سے صارف کی شناخت
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = trim($_POST['phone']);
    
    // صارف ڈھونڈیں
    $user_query = $conn->query("SELECT * FROM users WHERE phone = '$phone'");
    
    if ($user_query->num_rows == 0) {
        $message = "یہ فون نمبر رجسٹرڈ نہیں ہے۔ پہلے رجسٹر کریں۔";
    } else {
        $user = $user_query->fetch_assoc();
        $user_id = $user['id'];
        
        $part_name = $_POST['part_name'];
        $part_number = $_POST['part_number'];
        $device_item = $_POST['device_item'];
        $device_model = $_POST['device_model'];
        $monthly_qty = $_POST['monthly_qty'];
        
        // چیک کریں: یہ پرزہ نمبر + ڈیوائس آئٹم کتنے مختلف صارفین نے ڈالا
        $check = $conn->query("SELECT COUNT(DISTINCT user_id) as cnt FROM submissions 
                               WHERE part_number = '$part_number' AND device_item = '$device_item'");
        $row = $check->fetch_assoc();
        $unique_users = $row['cnt'];
        
        if ($unique_users >= 1) {
            $points = 10;
            $is_shared = 1;
        } else {
            $points = 5;
            $is_shared = 0;
        }
        
        $sql = "INSERT INTO submissions (user_id, part_name, part_number, device_item, device_model, monthly_qty, points, is_shared) 
                VALUES ($user_id, '$part_name', '$part_number', '$device_item', '$device_model', '$monthly_qty', $points, $is_shared)";
        
        if ($conn->query($sql)) {
            $message = "شکریہ! آپ کو $points پوائنٹس ملے ہیں۔";
            if ($is_shared == 1) {
                $conn->query("UPDATE submissions SET points = 10, is_shared = 1 
                              WHERE part_number = '$part_number' AND device_item = '$device_item'");
            }
        } else {
            $message = "کچھ خرابی ہوگئی۔";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Need a Part?</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 10px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 15px; }
        input, select { width: 100%; padding: 10px; margin: 6px 0; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
        button { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .message { text-align: center; padding: 10px; border-radius: 8px; font-weight: bold; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .link-btn { display: block; text-align: center; margin-top: 12px; padding: 10px; background: #3498db; color: white; text-decoration: none; border-radius: 8px; }
        .link-btn2 { background: #e67e22; }
        label { font-size: 13px; color: #555; margin-top: 8px; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📦 Need a Part?</h2>
        
        <?php if($message): ?>
            <div class="message <?php echo strpos($message, 'شکریہ') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="phone" placeholder="فون نمبر * (رجسٹرڈ)" required>
            <input type="text" name="part_name" placeholder="پرزے کا نام">
            <input type="text" name="part_number" placeholder="پرزہ نمبر (Part Number) *" required>
            
            <label>📌 یہ پرزہ کس الیکٹرانک آئٹم کا ہے؟ *</label>
            <input type="text" name="device_item" placeholder="مثلاً: UPS - Inverex 5KW, LED TV - Samsung, Washing Machine - Dawlance" required>
            
            <input type="text" name="device_model" placeholder="ڈیوائس ماڈل نمبر">
            <input type="number" name="monthly_qty" placeholder="ماہانہ کتنے چاہییں؟" value="1" min="1">
            <button type="submit">جمع کریں (Submit)</button>
        </form>
        
        <a href="leaderboard.php" class="link-btn">🏆 لیڈر بورڈ دیکھیں</a>
        <a href="signup.php" class="link-btn link-btn2">📝 نیا رجسٹریشن / لاگ ان</a>
    </div>
</body>
</html>