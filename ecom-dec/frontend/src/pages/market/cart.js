import View from '../../view/view.js';
import Request from '../../http/request';
import MarketPage from './market';
import ProductsService from '../../services/products';

export default class CartPage {

    #marketPage;
    #prodService;
    constructor(){
        this.#marketPage = new MarketPage();
        this.#prodService = new ProductsService();
    }
    async getHome() {

        const content = await View.render('market/cart/cart');
        await this.#marketPage.getPage("Carrinho", content);

        await this.renderTable();
    }

    getOrdersFromStorage() {
        const data = sessionStorage.getItem("orderslist");
        return data ? JSON.parse(data) : [];
    }

    saveOrdersToStorage(orders) {
        sessionStorage.setItem("orderslist", JSON.stringify(orders));
    }

    removeItem(index) {
        let orders = this.getOrdersFromStorage();
        orders.splice(index, 1);
        this.saveOrdersToStorage(orders);
        renderTable();
    }

    updateQuantity(index) {
        let orders = this.getOrdersFromStorage();
        orders[index][3] = parseInt(document.getElementById('quantity').value);
        this.saveOrdersToStorage(orders);
        renderTable();
    }

    async renderTable() {

        const tableBody = document.querySelector("#ordersTable tbody");
        const orders = this.getOrdersFromStorage();

        if (orders.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="5" class="text-center">Nenhum item na lista.</td></tr>`;
            return;
        }

        for (const item of orders) {
            const response = await this.#prodService.get(item[2]);
            let card = {
                id: item[0],
                order_id: item[1],
                product_id: item[2],
                product_name: response[0].name,
                quantity: item[3],
                unitPrice: response[0].price,
                price: response[0].price * item[3]
            };

            tableBody.innerHTML += await View.render('market/cart/item', card);
        }

        let qts = document.querySelectorAll('input.updateQuantity');
        qts.forEach((item, idx) => {
            item.addEventListener('change', this.updateQuantity(idx));
        });

        let btns = document.querySelectorAll('button.removeItem');
        btns.forEach((item, idx) => {
            item.addEventListener('change', this.removeItem(idx));
        });
    }
}