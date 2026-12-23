<?php

require_once __DIR__ . '/connect.php';

// Count total books
$stmt = $pdo->query('SELECT COUNT(*) FROM exam_books');

$exam_books = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Management System</title>
    <link rel="stylesheet" href="index.css">


</head>

<body>

    <header>

        <h1>Book Management System</h1>

        <p>Welcome to our CRUD Application</p>

    </header>

    <div class="container">

        <div class="card">

            <h2>Dashboard</h2>

            <p>Total Book</p>

            <div class="count">
                <?= htmlspecialchars($exam_books) ?>
            </div>

            <p>Manage your book easily using our system.</p>

            <a href="books.php" class="btn">
                Manage Boook
            </a>

        </div>

    </div>

</body>

</html>
