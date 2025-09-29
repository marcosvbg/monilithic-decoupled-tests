<?php
global $view;

if ($view['product']['seller'] == null) {
    ?>
    <div class="container my-5">
        <!-- Título -->
        <div class="row mb-4">
            <div class="col text-center">
                <h1>Produto não encontrado</h1>
            </div>
        </div>
    </div>
    <?php
} else {
    ?>

    <!-- Página de Produto -->
    <div class="container my-5">
        <!-- Título -->
        <div class="row mb-4">
            <div class="col text-center">
                <h1><?php echo $view['product']['seller']->getName(); ?></h1>
            </div>
        </div>

        <!-- Foto e detalhes -->
        <div class="row mb-4">
            <div class="col-md-6 text-center">
                <img src="/assets/imgs/<?php echo $view['product']['seller']->getId(); ?>.jpg" width="400" height="400" class="img-fluid" alt="">
            </div>
            <div class="col-md-6 d-flex flex-column justify-content-center">
                <h4 class="text-success"><?php echo $view['product']['seller']->getPrice(); ?></h4>
                <a href="#" class="btn btn-primary btn-lg mt-3" onclick="buy(<?php echo $view['product']['seller']->getId(); ?>)">Comprar</a>
                <a href="#" class="btn btn-primary btn-lg mt-3" onclick="addOrderToStorage(<?php echo $view['product']['seller']->getId(); ?>)">Adicionar ao Carrinho</a>
            </div>
        </div>

        <!-- Descrição -->
        <div class="row">
            <div class="col">
                <h4>Descrição do Produto</h4>
                <p><?php echo $view['product']['seller']->getDescription(); ?></p>
            </div>
        </div>
    </div>
    <script>

        function buy(productId) {
            let orders = JSON.parse(sessionStorage.getItem('orderslist'));
            if (orders == undefined) {
                orders = [];
            }

            let found = 0;
            orders.forEach((item, index) => {
                if (item[2] === productId) {
                    found = 1;
                    item[3]++;
                    item[5] = item[3] * item[4];
                }
            });

            let price = <?php echo $view['product']['seller']->getPrice(); ?>;
            if (!found) {
                let item = [0, 0, productId, 1, price, price];
                orders.push(item);
            }

            sessionStorage.setItem("orderslist", JSON.stringify(orders));
            
            window.location.replace('/cart');
        }

        function addOrderToStorage(productId) {

            let orders = JSON.parse(sessionStorage.getItem('orderslist'));
            if (orders == undefined) {
                orders = [];
            }

            let found = 0;
            orders.forEach((item, index) => {
                if (item[2] === productId) {
                    found = 1;
                    item[3]++;
                    item[5] = item[3] * item[4];
                }
            });

            let price = <?php echo $view['product']['seller']->getPrice(); ?>;
            if (!found) {
                let item = [0, 0, productId, 1, price, price];
                orders.push(item);
            }

            sessionStorage.setItem("orderslist", JSON.stringify(orders));
            alert("Produto Adicionado");
        }

        function removeItem(index) {
            let orders = getOrdersFromStorage();
            orders.splice(index, 1);
            saveOrdersToStorage(orders);
            renderTable();
        }
    </script>
<?php } ?>


