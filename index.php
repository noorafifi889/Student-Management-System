<?php
require_once 'db.php';

$limit = 10; 
$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

try {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM students");
    $totalStudents = $countStmt->fetchColumn();
    $totalPages = ceil($totalStudents / $limit);

    $stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $students = $stmt->fetchAll();

} catch (\PDOException $e) {
    die("Data fetching error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: #0f0f1a; 
            color: #e0e0e0; 
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 40px 20px;
        }
        .container { max-width: 1100px; margin: 0 auto; }
        
        header { 
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d); 
            padding: 30px; 
            border-radius: 12px; 
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { font-size: 24px; color: #ffffff; }
        header h1 span { color: #ce93d8; }

        .btn {
            background: #ce93d8;
            color: #1a1a2e;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }
        .btn:hover { background: #b388ff; transform: translateY(-2px); }
        .btn-secondary { background: rgba(255,255,255,0.05); color: #e0e0e0; border: 1px solid rgba(255,255,255,0.1); }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); }
        .btn-danger { background: #f44336; color: #fff; }
        .btn-danger:hover { background: #d32f2f; }

        .toolbar { display: flex; gap: 15px; margin-bottom: 20px; justify-content: flex-start; }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: #16162a; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            margin-bottom: 25px;
        }
        th, td { padding: 16px 20px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.08); }
        th { background-color: rgba(255,255,255,0.03); color: #ce93d8; font-weight: 600; font-size: 15px; }
        td { color: #e0e0e0; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: rgba(255,255,255,0.02); }

        .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 20px; }
        .pagination a { 
            padding: 8px 16px; 
            background: rgba(255,255,255,0.05); 
            color: #e0e0e0; 
            text-decoration: none; 
            border-radius: 6px; 
            transition: background 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .pagination a:hover { background: rgba(255,255,255,0.15); }
        .pagination a.active { background: #ce93d8; color: #1a1a2e; font-weight: bold; border-color: #ce93d8; }

        .actions { display: flex; gap: 8px; }
        .actions a { font-size: 14px; padding: 6px 12px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <?php displayFlashMessage(); ?>

    <header>
        <h1>Student System <span>Dashboard</span></h1>
        <div class="actions-header">
            <a href="add.php" class="btn">+ Add New Student</a>
        </div>
    </header>

    <div class="toolbar">
        <a href="search.php" class="btn btn-secondary">🔍 Go to Advanced Search</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Major</th>
                <th>Date Added</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($student['id']); ?></td>
                        <td style="font-weight: 600; color: #fff;"><?php echo htmlspecialchars($student['name']); ?></td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                        <td><span style="color: #ce93d8;"><?php echo htmlspecialchars($student['major']); ?></span></td>
                        <td style="font-size: 13px; color: #a0a0b0;"><?php echo htmlspecialchars($student['created_at']); ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn" style="padding: 5px 10px;">Edit</a>
                            <a href="delete.php?id=<?php echo $student['id']; ?>" class="btn btn-danger" style="padding: 5px 10px;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #a0a0b0; padding: 40px;">No students are currently registered in the system.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="index.php?page=<?php echo $i; ?>" class="<?php echo ($page === $i) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>