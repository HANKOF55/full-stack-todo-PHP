<?php

include __DIR__ . "/db.php";


if($_SERVER["REQUEST_METHOD"]  == "POST"){

    // get id for updating the task
    $task_id =  (int)$_POST["id"];

    mysqli_query(
        $mysqli,
        "UPDATE tasks SET is_done = 1 WHERE id=$task_id"
    );
}

// Redirect back to index.php
header("Location: index.php");

exit;

?>