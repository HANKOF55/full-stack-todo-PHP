<?php

// connect to database
require __DIR__ . "/db.php";


// Get the task from the user
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $new_task_title = trim($_POST["task"] ?? "");

    // check if input is empty
    if($new_task_title !== ''){
        $escaped_title = mysqli_real_escape_string($mysqli, $new_task_title);

        // Insert task into db
        mysqli_query(
            $mysqli,
            "INSERT INTO tasks (title) VALUES ('$escaped_title')"
            
        );
    }

}

// Redirect back to index.php
header("Location: index.php");

exit;

?>