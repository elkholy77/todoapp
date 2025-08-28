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
        
        <form method="post" action="handler/edit_handling.php">
            <label>Title:</label>
            <input type="text" name="title" >
            <br><br>
            
            <label>Content:</label>
            <input type="text" name="content" >
            <br><br>
            <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
            <button type="submit">Add Task</button>
        </form>
        
    </div>
</body>
</html>