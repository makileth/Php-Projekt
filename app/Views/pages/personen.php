<main class="flex-grow-1">
    <div class ="container my-4">
        <div class="card">
            <div class="card-header">
                <h1 class="h4 mb-0">Personen</h1>
            </div>
            <div class="card-body">

                <a href="<?= site_url('personen/erstellen') ?>" class="btn btn-primary mb-3">Erstellen</a>

                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vorname</th>
                            <th>Name</th>
                            <th>PLZ</th>
                            <th>Wohnort</th>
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
                            <td><?= esc($person['plz']) ?></td>
                            <td><?= esc($person['wohnort']) ?></td>
                            <td><?= esc($person['email']) ?></td>
                            <td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</main>