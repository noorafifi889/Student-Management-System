<?php
require_once 'db.php';

$errors = [];
$student = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();
        
        if (!$student) {
            setFlashMessage('error', "Sorry, the student was not found.");
            header("Location: index.php");
            exit;
        }
    } catch (\PDOException $e) {
        die("Error fetching student details: " . $e->getMessage());
    }
} else {
    setFlashMessage('error', "Invalid or missing student ID.");
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $major = trim($_POST['major'] ?? '');

    if (empty($name)) $errors[] = "Full name is required.";
    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($major)) $errors[] = "Academic major is required.";

    if (empty($errors)) {
        try {
            $updateStmt = $pdo->prepare("UPDATE students SET name = :name, email = :email, major = :major WHERE id = :id");
            $updateStmt->execute([
                ':name'  => $name,
                ':email' => $email,
                ':major' => $major,
                ':id'    => $id
            ]);

            setFlashMessage('success', "Student details updated successfully!");
            header("Location: index.php");
            exit;
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "Sorry, this email address is already in use.";
            } else {
                $errors[] = "An error occurred: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: #0f0f1a; 
            color: #e0e0e0; 
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 40px 20px;
        }
        .container { max-width: 600px; margin: 0 auto; }
        
        header { 
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d); 
            padding: 25px; 
            border-radius: 12px; 
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            text-align: center;
        }
        header h1 { font-size: 22px; color: #ffffff; }
        header h1 span { color: #ce93d8; }

        .form-card {
            background: #16162a;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #ce93d8; font-weight: 500; }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            color: #e0e0e0;
            font-family: inherit;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus { outline: none; border-color: #ce93d8; background: rgba(255, 255, 255, 0.08); }

        .btn {
            background: #ce93d8;
            color: #1a1a2e;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
        }
        .btn:hover { background: #b388ff; }
        .btn-secondary { 
            background: rgba(255,255,255,0.05); 
            color: #e0e0e0; 
            border: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            display: block;
            margin-top: 15px;
            padding: 10px;
            font-size: 14px;
            text-decoration: none;
        }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); }

        .error-alert {
            background: #f44336;
            color: #ffffff;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            list-style-type: none;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Edit Student: <span><?php echo htmlspecialchars($student['name'] ?? ''); ?></span></h1>
    </header>

    <div class="form-card">
        <?php if (!empty($errors)): ?>
            <div class="error-alert">
                <?php foreach ($errors as $error): ?>
                    <li>⚠️ <?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="edit.php?id=<?php echo $student['id']; ?>" method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($student['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="major">Academic Major</label>
                <input type="text" id="major" name="major" class="form-control" value="<?php echo htmlspecialchars($student['major'] ?? ''); ?>">
            </div>
            <button type="submit" class="btn">Save & Update Changes</button>
            <a href="index.php" class="btn btn-secondary">Cancel and Return Dashboard</a>
        </form>
    </div>
</div>

</body>
</html>