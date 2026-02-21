<?php

require __DIR__ . "/db.php";

// run query to get all tasks from the database (newst frist )
$tasks_result_set = mysqli_query(
    $mysqli, 
    "SELECT id, title, is_done FROM tasks ORDER BY id DESC"
);


// Store all rows of data in a php array for later use
$task_rows = [];

if(!$tasks_result_set){

    die("Query failed: ".mysqli_error($mysqli));

} else {

    while($task_row = mysqli_fetch_assoc($tasks_result_set)){ 
    
        // convert is_done to integer (0 or 1 instead of "0" or "1");
        $task_row ['is_done'] = isset($task_row['is_done']) ? (int)$task_row['is_done'] : 0;
        $task_rows[] = $task_row;  
    }
}

// Count totals for the todo tracker 
$total_task_count = count($task_rows);
$completed_tasks = 0 ;
foreach($task_rows as $task){
    if($task['is_done'] === 1){
        $completed_tasks++;
    }
}

// calculating total uncompleted tasks
$uncompleted_tasks = ($total_task_count - $completed_tasks);


if($_SERVER["REQUEST_METHOD"]  == "POST"){

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <script src="https://kit.fontawesome.com/4a22b040c4.js" crossorigin="anonymous"></script>
    <script src="./app.js" defer></script> 

    <link rel="stylesheet" href="./style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@100;300;400;700;900&display=swap" rel="stylesheet">

    <title>Full Stack Todo App</title>
</head>
<body>

<main>
    <div class="container">
        <div class="todo-tracker">
            <div class="task-tracker-text">
                <h2>Tasks Completed</h2>
                <p class="completed-subheading">Keep it up</P>
            </div>
            <div class="task-counter">
                <?php echo $completed_tasks; ?>
                <span class="spacer">/</span>
                <?php echo $total_task_count; ?>
            </div>
        </div>

        <div class="add-task-container">
            <form class="add-todo-field"  action="add.php" method="POST">
                <input type="text" name="task" placeholder="Your taks is...">
                <button type="submit">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </form>
        </div>

        <div class="all-tasks-container">
            <ul>
                
            <!-- Check if any tasks have been created -->
                <?php if(empty($task_rows)):?>
                    <!-- if no tasks then show user a message -->
                    <li>
                        <div>Add a task to get started...</div>
                    </li>

                <!-- if task exist then list the tasks -->
                <?php else: ?>
                    <?php foreach($task_rows as $task): ?>
                <li>
                    <div class="task-element">
                        <!-- add 'done' class if checkmark is clicked -->
                          <p class="<?php echo $task['is_done'] ? 'done' : '' ?>"><?php echo $task['title']; ?></p>
                        
                        <div class="task-element-icons">

                              <!-- toggle check button  -->
                            <form action="toggle.php" method="POST" class="inline-form">
                                <input type="hidden" name="id" value="<?php echo $task['id'] ?>">    
                                <button type="submit" class="icon-btn title="Task Completed">
                                    <i class="complete-task fa-regular fa-circle-check"></i>
                                </button>
                            </form>
                            
                            <!-- delete button -->
                            <form action="delete.php" method="POST" class="inline-form">
                                <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                                <button type="submit" title="Delete Task" class="icon-btn">
                                    <i  class="delete-task fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                                    
                        </div>
                    </div>
                </li>
                 <?php endforeach; ?>
        <?php endif; ?>

            
            </ul>
        
        </div>

        <form action="clearTasks.php" class="inline-form clear-task" method="POST">
            <button type="submit" class="clear-tasks">
                Clear All Tasks
            </button>
        </form>

    </div>
</main>

    
</body>
</html>

