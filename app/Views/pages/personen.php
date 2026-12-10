<main class="flex-grow-1">
    <div class ="container my-4">
        <div class="card">
            <div class="card-header">
                <h1 class="h4 mb-0">Personen</h1>
            </div>
            <div class="card-body">

                <a href="#" class="btn btn-primary mb-3">Erstellen</a>

                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vorname</th>
                            <th>Name</th>
                            <th>E-Mail</th>
                            <th>Bearbeiten</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($personen as $person): ?>
                        <tr>
                            <td><?= esc($person['id']) ?></td>
                            <td><?= esc($person['vorname']) ?></td>
                            <td><?= esc($person['name']) ?></td>
                            <td><?= esc($person['email']) ?></td>
                            <td>
                                <a href="#" class="text-primary me-2" title="Bearbeiten"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="#" class="text-primary" title="Löschen"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</main>