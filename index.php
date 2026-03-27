<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches - Mansaliou Mouhammadou</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Gestion des Tâches Personnelles</h1>
        <p>Propriétaire : Mansaliou Mouhammadou</p>
    </header>

    <main>
        <section id="add-task">
            <h2>Ajouter une Nouvelle Tâche</h2>
            <form id="task-form">
                <input type="text" id="task-title" placeholder="Titre de la tâche" required>
                <textarea id="task-description" placeholder="Description de la tâche"></textarea>
                <button type="submit">Ajouter Tâche</button>
            </form>
        </section>

        <section id="task-list">
            <h2>Liste des Tâches</h2>
            <ul id="tasks">
                <!-- Les tâches seront chargées ici -->
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Gestion des Tâches Personnelles - Développé par 
        Mansaliou Mouhammadou</p>
    </footer>

    <script src="script.js"></script>
</body>

</html>