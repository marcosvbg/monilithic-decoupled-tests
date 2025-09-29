import View from '../../../view/view';
import ClientsService from '../../../services/clients';
import NavigationManager from '../../../http/navigation-manager';

export default class ClientPage {
    
    static currentPage = 1;
    static perPage = 150;
    constructor() {
    }

    async init() {
        this.service = new ClientsService();

        const filters = NavigationManager.getParams();
       
        if(filters.has('pagina')) ClientPage.currentPage = filters.get('pagina');
        else ClientPage.currentPage = 1;
        
        const filterFormData = Object.fromEntries(filters);
        const content = await View.render("/admin/clients/index", filterFormData);

        document.getElementsByTagName('title')[0].innerHTML = 'Clients';
        document.getElementById('navbar').innerHTML = '';
        document.getElementById('content').innerHTML = content;
        document.getElementById('footer').innerHTML = '';
        document.querySelector('body').setAttribute('class', 'bg-secondary');

        this.form = document.getElementById('filterForm');
        this.table = document.querySelector('table');
        this.tableBody = document.getElementById('clientTableBody');
        this.pagination = document.getElementById('pagination');
        this.responseDiv = document.getElementById('response');

        this.render(filters);
        this.setupListeners();
    }
    setupListeners() {
        this.form.addEventListener('submited', e => {
            e.preventDefault();
            ClientPage.currentPage = 1;
            this.render();
        });

        this.form.addEventListener('reseted', () => {
            ClientPage.currentPage = 1;
            this.render();
        });

        this.tableBody.addEventListener('click', (e) => {
            const btn = e.target.closest('button.delete');
            if (!btn) {
                return;
            }

            e.preventDefault();

            const id = parseInt(btn.getAttribute('data-id'));
            if (!this.service.delete(id)) {
                this.showMessage('danger', 'Error on product delete.');
            }

            this.showMessage('success', 'Product deleted');
            setTimeout(() => {
                this.render();
            }, 3000);
        });

        this.pagination.addEventListener("click", e => {
            const link = e.target.closest(".page-link"); // catch only .page-link
            if (!link)
                return;

            e.preventDefault();
            let i = e.target.dataset.value;
            NavigationManager.setParam('pagina', i);
            this.render();
        });
    }

    async render(filters = null) {

        this.form.querySelectorAll('[data-value]').forEach(el => {
            if(el.dataset.value) el.value = el.dataset.value;
        });
        
        if(filters == null){
            filters = NavigationManager.getParams();
        }
        
        const filtered = await this.service.getFilteredClients(filters);
        const total = filtered.info.total;
        const pages = filtered.info.pages;
        const clients = filtered.data;

        this.tableBody.innerHTML = '';

        if (total === 0) {
            this.responseDiv.innerHTML = await View.render('/admin/clients/nf');
            this.table.classList.add('d-none');
            this.renderPagination(pages);
            return;
        } else {
            this.table.classList.remove('class', 'd-none');
            this.responseDiv.innerHTML = '';
        }

        let tbody = ""
        for (const client of clients) {
            client.class = (client.active) ? '' : 'table-secondary';
            client.active = (client.active) ? 'Active' : 'Inactive';
            const tr = await View.render('/admin/clients/client', client);
            tbody += tr;
        }

        this.tableBody.innerHTML = tbody;

        this.renderPagination(pages);
    }

    renderPagination(totalPages) {
        this.pagination.innerHTML = '';
        let lis = '';
        for (let i = 1; i <= totalPages; i++) {
            const className = 'page-item' + (i === ClientPage.currentPage ? ' active' : '');
            lis += `<li class="${className}"><a class="page-link" data-value="${i}" href="#">${i}</a></li>`;
        }

        this.pagination.innerHTML = lis;
    }

    showMessage(type, msg) {
        this.responseDiv.innerHTML = `<div class="alert alert-${type}">${msg}</div>`;
        setTimeout(() => this.responseDiv.innerHTML = '', 3000);
    }
}
