<?php
global $view;
$order = $view['order.form'];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Create Order</title>
        <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <h2 class="mb-4">Create New Order</h2>
            <form id="form.order">
                <div class="mb-3">
                    <label for="client_id" class="form-label">Client ID</label>
                    <input type="text" class="form-control" name="client_id" id="client_id" disabled "<?= $order->getClient_id(); ?>">
                </div>

                <div class="mb-3">
                    <label for="order_date" class="form-label">Order Date</label>
                    <input type="date" class="form-control" name="order_date" id="order_date" value="<?= $order->getOrder_date(); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="total" class="form-label">Total</label>
                    <input type="number" step="0.01" class="form-control" name="total" id="total" value="<?= $order->getTotal(); ?>" required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="payed" id="payed" <?= ($order->getPayed()) ? "checked" : ""; ?>>
                    <label class="form-check-label" for="payed">
                        Payed
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="shiped" id="shiped" <?= ($order->getPayed()) ? "checked" : ""; ?>>
                    <label class="form-check-label" for="shiped">
                        Shipped
                    </label>
                </div>

                <div class="mb-3">
                    <label for="expires_at" class="form-label">Expires At</label>
                    <input type="date" class="form-control" name="expires_at" id="expires_at" value="<?= $order->getExpires_at(); ?>" required>
                </div>

                <button type="button" onclick="send('<?php echo $view['order.form.method']; ?>', '/orders/')" class="btn btn-primary">Save</button>
            </form>
        </div>
        <script>
            function send(method, url) {
                const options = {
                    method,
                    headers: {}
                };

                const form = document.getElementById('form.order');
                const formData = new FormData(form);
                options.body = formData;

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
