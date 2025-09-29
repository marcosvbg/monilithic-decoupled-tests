import router from '../http/router';
import CartService from '../pages/market/cart';

router.add('/cart', (params) => { (new CartPage()).getHome()});



