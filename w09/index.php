<?php
include_once 'Database.php';
include_once 'Topic.php';

$database = new Database();
$db = $database->getConnection();
$topic = new Topic($db);
$result = $topic->readAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>AUCC 2026 - Conference Topics</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; color: #333; }
        tr:nth-child(even) { background-color: #fafafa; }
        .header { color: #2c3e50; border-bottom: 2px solid #2c3e50; }
    </style>
</head>
<body>

    <h2 class="header">หัวข้อการประชุมวิชาการ (Conference Topics) - AUCC 2026</h2>

    <table>
        <thead>
            <tr>
                <th>ลำดับ</th>
                <th>กลุ่มสาขา (Track)</th>
                <th>รายละเอียดหัวข้อ (Topics)</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['track_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['topic_details']); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">ไม่พบข้อมูล</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>