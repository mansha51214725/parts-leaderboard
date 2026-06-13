<?php
$conn = new mysqli("localhost", "root", "", "parts_leaderboard");
if ($conn->connect_error) die("Connection failed");

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $specialty = trim($_POST['specialty']);
    
    // چیک کریں کہ فون نمبر پہلے سے تو نہیں
    $check = $conn->query("SELECT id FROM users WHERE phone = '$phone'");
    
    if ($check->num_rows > 0) {
        // پرانا صارف ہے — لاگ ان کریں
        $user = $check->fetch_assoc();
        $user_id = $user['id'];
        $message = "خوش آمدید! آپ پہلے سے رجسٹرڈ ہیں۔";
    } else {
        // نیا صارف
        $sql = "INSERT INTO users (name, phone, city, specialty) VALUES ('$name', '$phone', '$city', '$specialty')";
        if ($conn->query($sql)) {
            $user_id = $conn->insert_id;
            $message = "رجسٹریشن کامیاب! خوش آمدید۔";
        } else {
            $error = "کچھ خرابی ہوگئی۔";
        }
    }
    
    if ($message) {
        // سیٹ کریں کہ لاگ ان ہے
        $logged_in = true;
        $user_name = $name;
    }
}
?>

<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رجسٹریشن - Need a Part?</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 10px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 15px; }
        input, textarea { width: 100%; padding: 10px; margin: 6px 0; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
        textarea { height: 60px; resize: vertical; }
        button { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .message { text-align: center; padding: 10px; border-radius: 8px; font-weight: bold; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .note { font-size: 12px; color: #888; margin-top: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📝 رجسٹریشن / لاگ ان</h2>
        
        <?php if(isset($message)): ?>
            <div class="message success"><?php echo $message; ?></div>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; padding:10px; background:#3498db; color:white; text-decoration:none; border-radius:8px;">📦 پرزہ درج کریں →</a>
        <?php else: ?>
            <?php if($error): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="name" placeholder="آپ کا نام *" required>
                <input type="text" name="phone" placeholder="فون نمبر *" required>
                <input type="text" name="city" placeholder="شہر" value="Layyah">
                <textarea name="specialty" placeholder="آپ کی اسپیشلٹی (مثلاً: UPS, Solar, Inverter, LED TV, Washing Machine)" required></textarea>
                <p class="note">⚠️ اپنی فیلڈ ضرور لکھیں — ایک سے زیادہ لکھ سکتے ہیں</p>
                <button type="submit">رجسٹر / لاگ ان کریں</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>