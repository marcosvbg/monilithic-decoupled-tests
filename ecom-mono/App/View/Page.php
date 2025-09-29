<?php
global $view;
?>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Página Inicial</title>
        <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <?php
        echo $view['body'];
        ?>
        <script>
            window.addEventListener("load", () => {
                window.appReadyTime = performance.now(); // mark finish
            });
        </script>
    </body>
</html>
