<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>To-Do List</h1>
        <form action="add_task.php" method="post">
            <input type="text" name="task" placeholder="Enter a new task" required>
            <button type="submit">Add Task</button>
        </form>
        <ul>
            <?php
            include 'db.php';
            $result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<li>" . htmlspecialchars($row["task"]) . " <small>(" . $row["created_at"] . ")</small></li>";
                }
            } else {
                echo "<li>No tasks yet.</li>";
            }
            $conn->close();
            ?>
        </ul>
    </div>
</body>
</html>
