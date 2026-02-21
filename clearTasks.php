<?php

include __DIR__ . "/db.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    mysqli_query(
        $mysqli,
        "DELETE FROM tasks"
    );

}

header("Location: index.php");

exit;


?>