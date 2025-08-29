<?php
        include_once 'core/funcation.php';
        include_once 'database/select_data.php';
        // include_once 'database/select_data.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
        }
        
        h1, h2 {
            color: #333;
        }
        
        form {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        label {
            font-weight: bold;
        }
        
        input[type="text"] {
            width: 300px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        
        button {
            background-color: #007cba;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        
        button:hover {
            background-color: #005a87;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        showMessage();
        ?>
        
        <h1>Todo App</h1>
        
        <form method="post" action="handler/data_handling.php">
            <label>Title:</label>
            <input type="text" name="title" >
            <br><br>
            
            <label>Content:</label>
            <input type="text" name="content" >
            <br><br>
            
            <button type="submit">Add Task</button>
        </form>
        
        <h2>Tasks List</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>title</th>
                <th>Content</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>

        <?php if (mysqli_num_rows($tasks) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($tasks)) : ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['title'] ?></td>
                    <td><?= $row['content'] ?></td>
                    <td><?= $row['create_at'] ?></td>
                    <td>
                    <a href="edit.php?id=<?php echo$row['id'] ?>" >edit</a>
                    <a href="handler/delete_handling.php?id=<?php echo $row['id']?>">delete</a>
                    </td>
                    </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <h4>posts not found</h4>
        <?php endif; ?>
        </table>
    </div>
</body>
</html>
