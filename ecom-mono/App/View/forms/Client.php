<?php
global $view;
$client = $view['client.form.data'];
// client_form.php
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title><?= ($client['id'] ? "Edit Client" : "Add Client"); ?></title>
        <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-secondary">
        <div class="container mt-5">
            <h2 class="mb-4"><?= ($client['id'] ? "Edit Client" : "Add Client"); ?></h2>
            <div class="mb-3" id="response"></div>
            <form id="form.client">
                <input type="hidden" name="id" id="id" value="<?= $client['id']; ?>">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" id="name" value="<?= $client['name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" name="gender" id="gender" required>
                        <option value="">Select Gender</option>
                        <option <?= ($client['gender'] == 'M' ? "selected" : ""); ?> value="M">Male</option>
                        <option <?= ($client['gender'] == 'F' ? "selected" : ""); ?> value="F">Female</option>
                        <option <?= ($client['gender'] == 'O' ? "selected" : ""); ?> value="O">Other</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="tel" class="form-control" name="phone" id="phone" value="<?= $client['phone']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="email" value="<?= $client['email']; ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="pwd" class="form-label">Password</label>
                    <input type="text" class="form-control" name="pwd" id="pwd" value="<?= $client['pwd']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="created_at" class="form-label">Created At</label>
                    <input type="date" class="form-control" name="created_at" id="created_at" value="<?= $client['created_at']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="active" class="form-label">Active</label>
                    <select name="active" class="form-select">
                        <option value="">-- Active Status --</option>
                        <option value="1" <?= $client['active'] == '1' ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= $client['active'] == '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <button type="button" onclick="send('POST', '<?= $view['client.form.action'] ?>')" class="btn btn-primary">Submit</button>
            </form>
        </div>
        
        <script>
            function send(method, url) {
                const options = {
                    method,
                    headers: {}
                };

                const form = document.getElementById('form.client');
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


