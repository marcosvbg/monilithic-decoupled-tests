<?php
global $view;

$page = 0;

$filters = [
    'name' => $_GET['name'] ?? '',
    'gender' => $_GET['gender'] ?? '',
    'phone' => $_GET['phone'] ?? '',
    'email' => $_GET['email'] ?? '',
    'pwd' => $_GET['pwd'] ?? '',
    'created_at' => $_GET['created_at'] ?? '',
    'active' => $_GET['active'] ?? ''
];

// Helper: keep query string params
function queryString(array $extra = []): string {
    return http_build_query(array_merge($_GET, $extra));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Clients List</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="p-4 bg-info">
        <div class="container">
            <h1 class="mb-4">Clients List</h1>

            <form method="get" class="row g-3 mb-4 bg-light shadow m-1 p-4 rounded">
                <?php
                $fields = ['name' => 'Name', 'gender' => 'Gender', 'phone' => 'Phone', 'email' => 'E-mail', 'pwd' => 'Password', 'created_at' => 'Created At'];
                foreach ($fields as $key => $label):
                    ?>
                    <div class="col-md-4">
                        <input type="<?= ($key === 'created_at') ? 'date' : 'text' ?>"
                               name="<?= $key ?>"
                               class="form-control"
                               placeholder="<?= $label ?>"
                               value="<?= htmlspecialchars($filters[$key]) ?>">
                    </div>
                <?php endforeach; ?>
                <div class="col-md-4">
                    <select name="active" class="form-select">
                        <option value="">-- Active Status --</option>
                        <option value="1" <?= $filters['active'] === '1' ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= $filters['active'] === '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Search</button>
                    <a href="/admin/clients" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <?php if (empty($view['clients.table'])): ?>
                <div class="alert alert-warning">No Clients found.</div>
            <?php else: ?>
                <div id="response" class="row px-3"></div>
                <div class="table-responsive m-1 rounded">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>E-mail</th>
                                <th>Password</th>
                                <th>Created At</th>
                                <th>Active</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($view['clients.table'] as $client): ?>
                                <tr class="<?= !$client->getActive() ? 'table-secondary' : '' ?>">
                                    <td><?= htmlspecialchars($client->getName()) ?></td>
                                    <td><?= $client->getGender() ?></td>
                                    <td><?= $client->getPhone(); ?></td>
                                    <td><?= $client->getEmail() ?></td>
                                    <td><?= $client->getPwd(); ?></td>
                                    <td><?= $client->getCreated_At() ?></td>
                                    <td><?= ($client->getActive() ? "Active" : "Inactive") ?></td>
                                    <td>
                                        <a href="/admin/clients/edit/<?= $client->getId() ?>" class="btn btn-sm btn-warning">Edit</a>
                            <buttom onclick="send('DELETE', '/admin/clients/<?= $client->getId() ?>')" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</buttom>
                            </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>


                <!-- Pagination -->
                <?php if ($view['clients.pages'] > 1): ?>
                    <nav>
                        <ul class="pagination">
                            <?php for ($i = 1; $i <= $view['clients.pages']; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= queryString(['page' => $i]) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <script>
            function send(method, url) {
                const options = {
                    method,
                    headers: {}
                };

                if (method === 'PUT') {
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify();
                }

                fetch(url, options)
                        .then(response => response.text())
                        .then(data => {
                            const el = document.getElementById('response').innerHTML = data;
                            setTimeout(function () {
                                document.getElementById('response').innerHTML = '';
                            }, 10000);
                        })
                        .catch(error => console.error(`${method} error:`, error));
            }
        </script>
        <script src="/assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
