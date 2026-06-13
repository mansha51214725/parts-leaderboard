<?php
$conn = new mysqli("localhost", "root", "", "parts_leaderboard");

// مشترکہ پرزے — پرزہ نمبر + ڈیوائس آئٹم کی بنیاد پر
$sql = "SELECT s.part_number, s.part_name, s.device_item, 
               COUNT(DISTINCT s.user_id) as user_count, 
               SUM(s.monthly_qty) as total_qty, 
               MAX(s.submission_date) as last_request,
               GROUP_CONCAT(DISTINCT u.specialty SEPARATOR ', ') as specialties
        FROM submissions s 
        JOIN users u ON s.user_id = u.id 
        WHERE s.is_shared = 1 
        GROUP BY s.part_number, s.device_item 
        ORDER BY user_count DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ایڈمن - Buying Order</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #1a1a2e; padding: 10px; color: white; }
        .container { max-width: 650px; margin: auto; background: #16213e; padding: 20px; border-radius: 12px; }
        h2 { text-align: center; color: #e94560; margin-bottom: 5px; }
        .subtitle { text-align: center; font-size: 12px; color: #aaa; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #0f3460; text-align: center; font-size: 12px; }
        th { background: #0f3460; }
        .high { color: #ff6b6b; font-weight: bold; }
        .med { color: #ffd93d; }
        .device-tag { background: #0f3460; padding: 2px 8px; border-radius: 4px; font-size: 11px; display: inline-block; margin: 2px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Shared Parts - Buying Order</h2>
        <p class="subtitle">وہ پرزے جنہیں 1 سے زیادہ صارفین نے مانگا ہے</p>
        <table>
            <tr><th>پرزہ نمبر</th><th>نام</th><th>کس آئٹم کے لیے</th><th>صارفین</th><th>مقدار/ماہ</th><th>آخری</th></tr>
            <?php while($row = $result->fetch_assoc()): 
                $urgency = $row['user_count'] >= 3 ? 'high' : 'med';
            ?>
            <tr>
                <td class="<?php echo $urgency; ?>"><?php echo $row['part_number']; ?></td>
                <td><?php echo $row['part_name']; ?></td>
                <td><span class="device-tag"><?php echo $row['device_item']; ?></span></td>
                <td><?php echo $row['user_count']; ?></td>
                <td><?php echo $row['total_qty']; ?></td>
                <td><?php echo date('d M', strtotime($row['last_request'])); ?></td>
            </tr>
            <?php endwhile; ?>
            <?php if($result->num_rows == 0): ?>
                <tr><td colspan="6" style="padding:20px; color:#aaa;">ابھی تک کوئی مشترکہ پرزہ نہیں</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>