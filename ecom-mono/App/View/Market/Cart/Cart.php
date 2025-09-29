<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Lista de Pedidos</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="p-4">
        <div class="container">
            <h1 class="mb-4">Lista de Pedidos</h1>

            <table class="table table-bordered" id="ordersTable">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Quantidade</th>
                        <th>Valor Unitário</th>
                        <th>Valor Total</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

            <button id="finalizarBtn" class="btn btn-success">Finalizar Pedido</button>
        </div>

        <script>
            const tableBody = document.querySelector("#ordersTable tbody");
            const finalizarBtn = document.getElementById("finalizarBtn");

            function getOrdersFromStorage() {
                const data = sessionStorage.getItem("orderslist");
                return data ? JSON.parse(data) : [];
            }

            function saveOrdersToStorage(orders) {
                sessionStorage.setItem("orderslist", JSON.stringify(orders));
            }

            function removeItem(index) {
                let orders = getOrdersFromStorage();
                orders.splice(index, 1);
                saveOrdersToStorage(orders);
                renderTable();
            }

            function updateQuantity(index) {
                let orders = getOrdersFromStorage();
                orders[index][3] = parseInt(document.getElementById('quantity').value);
                saveOrdersToStorage(orders);
                renderTable();
            }

            async function renderTable() {
                const orders = getOrdersFromStorage();

                if (orders.length === 0) {
                    tableBody.innerHTML = `<tr><td colspan="5" class="text-center">Nenhum item na lista.</td></tr>`;
                    return;
                }

                const response = await fetch("/cart/list", {
                    method: "POST",
                    headers: {"Content-Type": "application/json"},
                    body: JSON.stringify({orders})
                });

                const html = await response.text();
                tableBody.innerHTML = html;
            }

            finalizarBtn.addEventListener("click", () => {
                const orders = getOrdersFromStorage();


                fetch("/cart/", {
                    method: "POST",
                    headers: {"Content-Type": "application/json"},
                    body: JSON.stringify({orders, clientId:1})
                })
                        .then(res => res.json())
                        .then(data => {

                            if (data.success === false) {
                                alert(data.msg);
                            } else {
                                alert(data.msg);
                                sessionStorage.removeItem("orderslist");
                                renderTable();
                            }
                        })
                        .catch(err => {
                            alert("Erro ao finalizar o pedido.");
                            console.error(err);
                        });
            });

            window.updateQuantity = updateQuantity;
            window.removeItem = removeItem;

            renderTable();
        </script>
    </body>
</html>
