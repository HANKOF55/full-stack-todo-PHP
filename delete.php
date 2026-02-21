<?php

include __DIR__ . "/db.php";


if($_SERVER["REQUEST_METHOD"] == "POST"){   

    // get the id for deleting the task
    $task_id =  (int)$_POST["id"];

    mysqli_query(
        $mysqli, 
        "DELETE FROM tasks WHERE id=$task_id"
    );

}

// Redirect back to index.php
header("Location: index.php");

exit;


?>