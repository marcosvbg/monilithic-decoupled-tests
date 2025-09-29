import View from '../../../view/view';
import ProductsService from '../../../services/products';
import DepartmentService from '../../../services/department';

export default class ProductFormPage {
    constructor() {
        
    }

    async init(id = 0) {
        this.service = new ProductsService();
        this.currentPage = 1;
        this.perPage = 50;

        const departments = await DepartmentService.getAll();
        let product = { title: 'Add Product', name: '', price: '', departments: '', created_at: '', description: '', image_url: '', active: ''};
        if(id){
            product = await this.service.get(id);
            product.title = 'Edit Product';
        }
           
        for (let i = 0; i < departments.length; i++){
            const department = departments[i];
            const selected = (department.id == product.department_id) ? 'selected': '';
            product.departments += await View.render("option", {value: department.id, selected: selected, text: department.name});
        }
        
        const content = await View.render("/admin/products/form", product);
        
        document.querySelector('title').innerHTML = product.title;
        document.querySelector('body').setAttribute('class','bg-secondary');
        document.getElementById('navbar').innerHTML = '';
        document.getElementById('content').innerHTML = content;
        document.getElementById('footer').innerHTML = '';
        document.getElementById('active').value = (product.active) ? 1 : 0;

        this.responseDiv = document.getElementById('response');
        this.form = document.getElementById('form.product');
        this.setupListeners();
    }
    setupListeners() {
        const btn = document.getElementById('save');
        btn.addEventListener('click', async e => {
            e.preventDefault();
            
            const form = document.getElementById('form.product');
            const formData = new FormData(form);
            const product = Object.fromEntries(formData);
            const responseDiv = document.getElementById('response');
            
            let id = document.getElementById('id').value;
            if(id){
                const [type, msg] = await this.service.update(id, product);
                this.showMessage(type, msg);
            }else{
                const [type, msg] = await this.service.insert(product);
                this.showMessage(type, msg);
            }
            
        });
    }
    
    showMessage(type, msg) {
        this.responseDiv.innerHTML = `<div class="alert alert-${type}">${msg}</div>`;
        setTimeout(() => this.responseDiv.innerHTML = '', 3000);
    }
}
