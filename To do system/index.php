<?php
require 'config.php';

$sql = "SELECT * FROM todotask";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>MySQL To-Do List</title>
</head>
<body>
    <h1>To-Do List</h1>
    <form action="add.php" method="POST">
        <input type="text" name="task" required placeholder="Enter a new task" />
        <button type="submit">Add</button>
    </form>

    <ul>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <li><?= htmlspecialchars($row['task']) ?></li>
            <?php endwhile; ?>
        <?php else: ?>
            <li>No tasks found</li>
        <?php endif; ?>
    </ul>

</body>
</html>

<?php
$conn->close();
?>
