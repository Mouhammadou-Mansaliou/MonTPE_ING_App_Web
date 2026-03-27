document.addEventListener('DOMContentLoaded', function() {
    loadTasks();

    const taskForm = document.getElementById('task-form');
    taskForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const title = document.getElementById('task-title').value;
        const description = document.getElementById('task-description').value;
        addTask(title, description);
        taskForm.reset();
    });
});

function loadTasks() {
    fetch('tasks.php?action=get')
        .then(response => response.json())
        .then(data => {
            const tasksUl = document.getElementById('tasks');
            tasksUl.innerHTML = '';
            data.forEach(task => {
                const li = document.createElement('li');
                li.innerHTML = `
                    <div>
                        <strong>${task.title}</strong>
                        <p>${task.description}</p>
                    </div>
                    <div class="task-actions">
                        <button class="edit-btn">Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </div>
                `;
                // Attacher les événements après avoir ajouté au DOM
                li.querySelector('.edit-btn').addEventListener('click', () => editTask(task.id));
                li.querySelector('.delete-btn').addEventListener('click', () => deleteTask(task.id));
                tasksUl.appendChild(li);
            });
        });
}

function addTask(title, description) {
    fetch('tasks.php?action=add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ title, description })
    })
    .then(() => loadTasks());
}

function editTask(id) {
    const newTitle = prompt('Nouveau titre :');
    const newDescription = prompt('Nouvelle description :');
    if (newTitle && newDescription) {
        fetch('tasks.php?action=edit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id, title: newTitle, description: newDescription })
        })
        .then(() => loadTasks());
    }
}

function deleteTask(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')) {
        fetch('tasks.php?action=delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id })
        })
        .then(() => loadTasks());
    }
}