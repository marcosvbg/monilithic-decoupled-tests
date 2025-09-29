import router from '../http/router';
import ProductSellerPage from '../pages/market/seller';
import ProductPage from '../pages/admin/products/product';
import ProductFormPage from '../pages/admin/products/form';

router.add('/products/seller/:id', (params)=>{
    (new ProductSellerPage()).getSeller(params.id);
});

router.add('/admin/products', (params)=>{
    new ProductPage().init();
});

router.add('/admin/products/insert', (params)=>{
    new ProductFormPage().init();
});

router.add('/admin/products/edit/:id', (params)=>{
    new ProductFormPage().init(params.id);
});