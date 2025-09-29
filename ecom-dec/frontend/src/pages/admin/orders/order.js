import View from '../../../view/view';
import OrdersService from '../../../services/orders';
import NavigationManager from '../../../http/navigation-manager';

export default class OrderPage {
        
    static currentPage = 1;
    static perPage = 200;
    constructor() {
    }

    async init() {
        this.service = new OrdersService();

        const filters = NavigationManager.getParams();
        
        if(filters.has('pagina')) OrderPage.currentPage = filters.has('pagina');
        else OrderPage.currentPage = 1;
                
        const filterFormData = Object.fromEntries(filters);
        const content = await View.render("/admin/orders/index",filterFormData);

        document.getElementsByTagName('title')[0].innerHTML = 'Orders';
        document.getElementById('navbar').innerHTML = '';
        document.getElementById('content').innerHTML = content;
        document.getElementById('footer').innerHTML = '';
        document.querySelector('body').setAttribute('class', 'bg-secondary');

        this.form = document.getElementById('filterForm');
        this.table = document.querySelector('table');
        this.tableBody = document.getElementById('ordersTableBody');
        this.pagination = document.getElementById('pagination');
        this.responseDiv = document.getElementById('response');

        this.render(filters);
        this.setupListeners();
    }
    setupListeners() {
        this.form.addEventListener('submited', e => {
            e.preventDefault();
            OrderPage.currentPage = 1;
            this.render();
        });

        this.form.addEventListener('reseted', () => {
            OrderPage.currentPage = 1;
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
        const orders = filtered.data;

        this.tableBody.innerHTML = '';

        if (total === 0) {
            this.responseDiv.innerHTML = await View.render('/admin/orders/nf');
            this.table.classList.add('d-none');
            this.renderPagination(pages);
            return;
        } else {
            this.table.classList.remove('class', 'd-none');
            this.responseDiv.innerHTML = '';
        }

        let tbody = "";
        for (const order of orders) {
            if(order.payed){
                order.payed = 'Yes';
            }else{
                order.btnPayed = `<button type="button" data-id="${order.id}" class="btn btn-sm btn-info payed">Payed</button>`;
                order.payed = 'No';
            }
            
            if(order.shiped){
                order.shiped = 'Yes';
            }else{
                order.btnShiped = `<button type="button" data-id="${order.id}" class="btn btn-sm btn-success shiped">Shiped</button>`;
                order.shiped = 'No';
            }
            
            const tr = await View.render('/admin/orders/order', order);
            tbody += tr;
        }

        this.tableBody.innerHTML = tbody;
        this.renderPagination(pages);
    }

    renderPagination(totalPages) {
        this.pagination.innerHTML = '';
        let lis = '';
        for (let i = 1; i <= totalPages; i++) {
            const className = 'page-item' + (i === OrderPage.currentPage ? ' active' : '');
            lis += `<li class="${className}"><a class="page-link" data-value="${i}" href="#">${i}</a></li>`;
        }

        this.pagination.innerHTML = lis;
    }

    showMessage(type, msg) {
        this.responseDiv.innerHTML = `<div class="alert alert-${type}">${msg}</div>`;
        setTimeout(() => this.responseDiv.innerHTML = '', 3000);
    }
}
