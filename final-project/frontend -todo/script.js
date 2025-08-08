const taskList = document.getElementById("task_items");
const addBtn = document.getElementById("add_btn");
const taskInput = document.getElementById("task_input");
const pageBody = document.getElementById("page_body");

function addTask(text){
    const li = document.createElement("li");
    li.className = "task";
    taskList.append(li);

    const span = document.createElement("span");
    span.className = "task-text";
    span.textContent = text;
    li.append(span);

    span.addEventListener("click",function() {
       span.classList.toggle("completed");
    });

    const div = document.createElement("div");
    div.className = "task-btn";
    li.append(div);
    const editBtn = document.createElement("button")
    editBtn.textContent = "Edit";
    div.append(editBtn);

    editBtn.addEventListener("click", function()  {
        const editInput = document.createElement("input");
        editInput.type = "text";
        editInput.value = span.textContent;
        editInput.className = "edit-input";
        li.replaceChild(editInput, span);
        editInput.focus();
        editInput.addEventListener("blur", save);
        editInput.addEventListener("keydown", function(e) {
           if (e.key === "Enter") save();
        });    
           function save() {
              li.replaceChild(span, input);
            }
        });

    const deleteBtn = document.createElement("button");
    deleteBtn.textContent = "Delete";
    div.append(deleteBtn);
    deleteBtn.addEventListener("click",function() {
        li.remove();
    });

}
addBtn.addEventListener("click", function() {
    const taskText= taskInput.value.trim();
    if (taskText !== "") {
           addTask(taskText);
           taskInput.value = "";
    }    
});
function toggleTheme(){
    pageBody.classList.toggle("dark-theme");
}