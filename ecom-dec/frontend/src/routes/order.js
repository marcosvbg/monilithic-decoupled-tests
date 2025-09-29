import router from '../http/router';
import OrderPage from '../pages/admin/orders/order';

router.add('/admin/orders', (params)=>{
    new OrderPage().init();
});