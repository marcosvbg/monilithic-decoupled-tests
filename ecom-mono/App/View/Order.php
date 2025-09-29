<?php
global $view;

$page = 0;

$filters = [
    'client' => $_GET['client'] ?? '',
    'order_date' => $_GET['order_date'] ?? '',
    'total' => $_GET['total'] ?? '',
    'payed' => $_GET['payed'] ?? '',
    'shiped' => $_GET['shiped'] ?? '',
    'expires_at' => $_GET['expires_at'] ?? ''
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
        <title>Orders List</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="p-4 bg-info">
        <div class="container">
            <h1 class="mb-4">Orders List</h1>

            <form method="get" class="row g-3 mb-4 bg-light shadow m-1 p-4 rounded">
                <?php
                $fields = ['client' => 'Client', 'order_date' => 'Order Date', 'total' => 'Total', 'expires_at' => 'Expires At'];
                foreach ($fields as $key => $label):
                    ?>
                    <div class="col-md-4">
                        <input type="<?= ($key === 'order_date' || $key === 'expires_at') ? 'date' : 'text' ?>"
                               name="<?= $key ?>"
                               class="form-control"
                               placeholder="<?= $label ?>"
                               value="<?= htmlspecialchars($filters[$key]) ?>">
                    </div>
                <?php endforeach; ?>
                <div class="col-md-4">
                    <select name="payed" class="form-select">
                        <option value="">-- Payed Status --</option>
                        <option value="1" <?= $filters['payed'] === '1' ? 'selected' : '' ?>>Yes</option>
                        <option value="0" <?= $filters['payed'] === '0' ? 'selected' : '' ?>>No</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="shiped" class="form-select">
                        <option value="">-- Shiped Status --</option>
                        <option value="1" <?= $filters['shiped'] === '1' ? 'selected' : '' ?>>Yes</option>
                        <option value="0" <?= $filters['shiped'] === '0' ? 'selected' : '' ?>>No</option>
                    </select>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Search</button>
                    <a href="/admin/orders" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <?php if (empty($view['orders.table'])): ?>
                <div class="alert alert-warning">No Orders found.</div>
            <?php else: ?>
                <div id="response" class="row px-3"></div>
                <div class="table-responsive m-1 rounded">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Client</th>
                                <th>Order date</th>
                                <th>Total</th>
                                <th>Payed</th>
                                <th>Shiped</th>
                                <th>Expires At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($view['orders.table'] as $order): ?>
                                <tr>
                                    <td><?= htmlspecialchars($order['client']) ?></td>
                                    <td><?= $order['order_date'] ?></td>
                                    <td>$<?= number_format($order['total'], 2) ?></td>
                                    <td><?= $order['payed'] ? 'Yes' : 'No' ?></td>
                                    <td><?= $order['shiped'] ? 'Yes' : 'No' ?></td>
                                    <td><?= $order['expires_at'] ?></td>
                                    <td>
                                        <?= !$order['payed'] ? ('<buttom onclick="send(\'POST\', \'/admin/orders/payed/' . $order['id'] . '\')" class="btn btn-sm btn-info">Payed</buttom>') : '' ?>
                                        <?= !$order['shiped'] ? ('<buttom onclick="send(\'POST\', \'/admin/orders/shiped/' . $order['id'] . '\')" class="btn btn-sm btn-success">Shiped</buttom>') : '' ?>
                                        <buttom onclick="send('DELETE', '/admin/orders/<?= $order['id'] ?>')" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</buttom>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>


                <!-- Pagination -->
                <?php if ($view['orders.pages'] > 1): ?>
                    <nav>
                        <ul class="pagination">
                            <?php for ($i = 1; $i <= $view['orders.pages']; $i++): ?>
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
