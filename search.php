<?php
require_once 'db.php';

$searchResult = [];
$searchPerformed = false;
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

if ($query !== '') {
    $searchPerformed = true;
    try {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE name LIKE :name OR email LIKE :email OR major LIKE :major ORDER BY id DESC");
        $searchTerm = "%" . $query . "%";
        
        $stmt->execute([
            ':name'  => $searchTerm,
            ':email' => $searchTerm,
            ':major' => $searchTerm
        ]);
        $searchResult = $stmt->fetchAll();
    } catch (\PDOException $e) {
        die("Error executing search: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Student Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: #0f0f1a; 
            color: #e0e0e0; 
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 40px 20px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        
        header { 
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d); 
            padding: 25px; 
            border-radius: 12px; 
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { font-size: 22px; color: #ffffff; }
        header h1 span { color: #ce93d8; }

        .btn {
            background: #ce93d8;
            color: #1a1a2e;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn:hover { background: #b388ff; }
        .btn-secondary { background: rgba(255,255,255,0.05); color: #e0e0e0; border: 1px solid rgba(255,255,255,0.1); }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); }

        .search-box-card {
            background: #16162a;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        .search-form { display: flex; gap: 12px; }
        .search-input {
            flex: 1;
            padding: 14px 20px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            color: #fff;
            font-size: 16px;
            font-family: inherit;
            transition: all 0.3s;
        }
        .search-input:focus { outline: none; border-color: #ce93d8; background: rgba(255,255,255,0.08); }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: #16162a; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        th, td { padding: 16px 20px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.08); }
        th { background-color: rgba(255,255,255,0.03); color: #ce93d8; font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Advanced <span>Student Search</span> Engine</h1>
        <a href="index.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </header>

    <div class="search-box-card">
        <form action="search.php" method="GET" class="search-form">
            <input type="text" name="query" class="search-input" placeholder="Search by name, email, or major..." value="<?php echo htmlspecialchars($query); ?>">
            <button type="submit" class="btn">Search Now</button>
        </form>
    </div>

    <?php if ($searchPerformed): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Major</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($searchResult) > 0): ?>
                    <?php foreach ($searchResult as $row): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($row['id']); ?></td>
                            <td style="font-weight: 600; color: #fff;"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><span style="color: #ce93d8;"><?php echo htmlspecialchars($row['major']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #a0a0b0; padding: 30px;">No matching results found for your search query.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>