<?php
require_once 'db.php';

$student = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();
        
        if (!$student) {
            setFlashMessage('error', "Sorry, the student record does not exist.");
            header("Location: index.php");
            exit;
        }
    } catch (\PDOException $e) {
        die("Error fetching data: " . $e->getMessage());
    }
} else {
    setFlashMessage('error', "Invalid student ID.");
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        $deleteStmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
        $deleteStmt->execute([':id' => $id]);
        
        setFlashMessage('success', "Student ({$student['name']}) has been permanently deleted.");
        header("Location: index.php");
        exit;
    } catch (\PDOException $e) {
        die("Error deleting data: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Student Deletion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: #0f0f1a; 
            color: #e0e0e0; 
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 40px 20px;
        }
        .container { max-width: 550px; margin: 60px auto 0 auto; }
        
        .confirm-card {
            background: #16162a;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
            border: 1px solid rgba(255,255,255,0.05);
        }
        
        .warning-icon { font-size: 50px; color: #f44336; margin-bottom: 20px; }
        h2 { font-size: 22px; margin-bottom: 15px; color: #fff; }
        p { color: #a0a0b0; margin-bottom: 30px; line-height: 1.6; }
        .student-info { color: #ce93d8; font-weight: 600; }

        .btn {
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 15px;
            transition: all 0.3s ease;
            width: 100%;
            margin-bottom: 12px;
        }
        .btn-danger { background: #f44336; color: #ffffff; }
        .btn-danger:hover { background: #d32f2f; transform: translateY(-2px); }
        
        .btn-secondary { 
            background: rgba(255,255,255,0.05); 
            color: #e0e0e0; 
            border: 1px solid rgba(255,255,255,0.1);
            text-decoration: none;
            display: block;
        }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="confirm-card">
        <div class="warning-icon">⚠️</div>
        <h2>Confirm Deletion</h2>
        <p>Are you sure you want to delete student <span class="student-info"><?php echo htmlspecialchars($student['name'] ?? ''); ?></span>?<br> This action is permanent and cannot be undone.</p>
        
        <form action="delete.php?id=<?php echo $student['id']; ?>" method="POST">
            <input type="hidden" name="confirm_delete" value="1">
            <button type="submit" class="btn btn-danger">Yes, Delete Now</button>
            <a href="index.php" class="btn btn-secondary">Cancel and Return Dashboard</a>
        </form>
    </div>
</div>

</body>
</html>