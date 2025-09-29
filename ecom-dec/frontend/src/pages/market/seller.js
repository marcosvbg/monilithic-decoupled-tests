import View from '../../view/view';
import Request from '../../http/request';
import MarketPage from '../market/market';
import ProductsService from '../../services/products';

export default class ProductSellerPage {

    #prodService;
    #marketPage;
    constructor(){
        this.#prodService = new ProductsService();
        this.#marketPage = new MarketPage();
    }
    async getSeller(productId) {

        try {
            const response = await this.#prodService.get(productId);
            const seller = await View.render('market/product/seller', response);
            
            await this.#marketPage.getPage(response.name, seller);
            
            const buyes = document.querySelectorAll("a.buy");
            buyes.forEach((element) => {
                const productId = element.getAttribute("href").substring(1);
                element.addEventListener("click", e => {
                    e.preventDefault;
                    ProductService.buy(productId);
                });
            });
            
            const carts = document.querySelectorAll("a.addCart");
            carts.forEach((element) => {
                const productId = element.getAttribute("href").substring(1);
                element.addEventListener("click", e => {
                    e.preventDefault;
                    ProductService.addOrderToStorage(productId);
                });
            });
            
            
        } catch (err) {
            console.log(err);
            let nf = await View.render('market/product/nf');
            document.getElementById('content').innerHTML = nf;
        }
    }

    buy(productId) {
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
        let price = 0;
        if (!found) {
            let item = [0, 0, productId, 1, price, price];
            orders.push(item);
        }

        sessionStorage.setItem("orderslist", JSON.stringify(orders));
        window.location.replace('/cart/');
    }

    addOrderToStorage(productId) {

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
        let price = 0;
        if (!found) {
            let item = [0, 0, productId, 1, price, price];
            orders.push(item);
        }

        sessionStorage.setItem("orderslist", JSON.stringify(orders));
        alert("Produto Adicionado");
    }

    removeItem(index) {
        let orders = getOrdersFromStorage();
        orders.splice(index, 1);
        saveOrdersToStorage(orders);
        renderTable();
    }
}