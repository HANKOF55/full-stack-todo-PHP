

const clearAllTasks = document.querySelector(".clear-task");

clearAllTasks.addEventListener("submit", (e) => {
    if(!confirm("Are you sure you want to clear all the tasks?")){
        e.preventDefault();
    }
});