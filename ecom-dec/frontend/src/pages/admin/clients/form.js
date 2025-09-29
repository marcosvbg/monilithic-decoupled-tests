import View from '../../../view/view';
import ClientsService from '../../../services/clients';

export default class ClientFormPage {
    constructor() {
        
    }

    async init(id = 0) {
        this.service = new ClientsService();
        this.currentPage = 1;
        this.perPage = 50;

        let client = { title: 'Add Client', id: '', name: '', gender: '', phone: '', email: '', pwd: '' ,created_at: '', active: ''};
        if(id){
            client = await this.service.get(id);
            client.title = 'Edit Client';
        }
        
        const content = await View.render("/admin/clients/form", client);
        
        document.querySelector('title').innerHTML = client.title;
        document.querySelector('body').setAttribute('class','bg-secondary');
        document.getElementById('navbar').innerHTML = '';
        document.getElementById('content').innerHTML = content;
        document.getElementById('footer').innerHTML = '';
        document.getElementById('gender').value = (client.gender) ? client.gender : 'M';
        document.getElementById('active').value = (client.active) ? 1 : 0;

        this.responseDiv = document.getElementById('response');
        this.form = document.getElementById('form.product');
        this.setupListeners();
    }
    setupListeners() {
        const btn = document.getElementById('save');
        btn.addEventListener('click', async e => {
            e.preventDefault();
            
            const form = document.getElementById('form.client');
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
