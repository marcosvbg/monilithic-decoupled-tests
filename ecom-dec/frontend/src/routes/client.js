import router from '../http/router';
import ClientPage from '../pages/admin/clients/client';
import ClientFormPage from '../pages/admin/clients/form';

router.add('/admin/clients', (params)=>{
    new ClientPage().init();
});

router.add('/admin/clients/insert', (params)=>{
    new ClientFormPage().init();
});

router.add('/admin/clients/edit/:id', (params)=>{
    new ClientFormPage().init(params.id);
});