<?php
global $view;

$product = $view['product.form.data'];
$departments = $view['product.form.departments'];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title><?= ($product['id'] ? "Edit Product" : "Add Product"); ?></title>
        <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-secondary">
        <div class="container mt-5">
            <h2 class="mb-4"><?= ($product['id'] ? "Edit Product" : "Add Product"); ?></h2>
            <div class="mb-3" id="response"></div>
            <form id="form.product">

                <input type="hidden" class="form-control" name="id" id="id" value="<?= $product['id']; ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="name" id="name" value="<?= $product['name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" class="form-control" name="price" id="price" step="0.01" value="<?= $product['price']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select name="department_id" class="form-select">
                        <?php
                        foreach ($departments as $department) {
                            echo '<option value="1"' . ($product['id'] === $department->getId() ? 'selected' : '') . '>' . $department->getName() . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="created_at" class="form-label">Created At</label>
                    <input type="date" class="form-control" name="created_at" id="created_at" value="<?= $product['created_at']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="description" required><?= $product['description']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="image_url" class="form-label">Image URL</label>
                    <input type="text" class="form-control" name="image_url" id="image_url" required>
                </div>

                <div class="mb-3">
                    <label for="active" class="form-label">Active</label>
                    <select name="active" class="form-select">
                        <option value="">-- Active Status --</option>
                        <option value="1" <?= $product['active'] === '1' ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= $product['active'] === '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <button type="button" onclick="send('POST', '<?= $view['product.form.action'] ?>')" class="btn btn-primary">Save</button>
            </form>

        </div>

        <script>
            function send(method, url) {
                const options = {
                    method,
                    headers: {}
                };

                const form = document.getElementById('form.product');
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
