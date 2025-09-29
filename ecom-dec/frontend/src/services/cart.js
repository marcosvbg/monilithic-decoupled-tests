import View from '../../view/view.js';
import Request from '../../http/request';
import MarketService from './market';

export default class CartService {

    static async getHome() {

        const content = await View.render('market/cart/cart');
        await MarketService.getPage("Carrinho", content);

        await CartService.renderTable();
    }

    static getOrdersFromStorage() {
        const data = sessionStorage.getItem("orderslist");
        return data ? JSON.parse(data) : [];
    }

    static saveOrdersToStorage(orders) {
        sessionStorage.setItem("orderslist", JSON.stringify(orders));
    }

    static removeItem(index) {
        let orders = CartService.getOrdersFromStorage();
        orders.splice(index, 1);
        CartService.saveOrdersToStorage(orders);
        renderTable();
    }

    static updateQuantity(index) {
        let orders = CartService.getOrdersFromStorage();
        orders[index][3] = parseInt(document.getElementById('quantity').value);
        CartService.saveOrdersToStorage(orders);
        renderTable();
    }
}