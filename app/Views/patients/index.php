<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách bệnh nhân</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
    </style>
</head>
<body>
    <h2>🏥 Hệ thống Quản lý Bệnh nhân (Lab 6)</h2>
    <p>Kết nối dữ liệu MVC hoàn toàn thành công!</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Ngày tạo</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($patients)): ?>
                <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td><?= e($patient['id']) ?></td>
                        <td><?= e($patient['full_name']) ?></td>
                        <td><?= e($patient['email']) ?></td>
                        <td><?= e($patient['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: #888;">Chưa có bệnh nhân nào trong hệ thống.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>