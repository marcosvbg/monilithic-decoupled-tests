import Request from '../http/request';
import OrderPage from '../pages/admin/orders/order';

export default class OrdersService {

    url = window.backendHost + '/orders'
    constructor() {
    }

    async getFilteredClients(filters = new URLSearchParams()) {

        let filterArr = [];
        if (filters.has('client')) filterArr.push('client=' + filters.get('client'));
        if (filters.has('order_date')) filterArr.push('order_date=' + filters.get('order_date'));
        if (filters.has('total')) filterArr.push('total=' + filters.get('total'));
        if (filters.has('payed')) filterArr.push('payed=' + filters.get('payed'));
        if (filters.has('shiped')) filterArr.push('shiped=' + filters.get('shiped'));
        if (filters.has('expires_at')) filterArr.push('expires_at=' + filters.get('expires_at'));
        if (!filters.has('pagina')) {
            filterArr.push('limit=0,' + OrderPage.perPage);
        } else {
            OrderPage.currentPage = filters.get('pagina');
            filtersArr.push('limit' + OrderPage.perPage * (OrderPage.currentPage - 1) + "," + OrderPage.perPage);
        }

        let filterS = filterArr.join("&");

        return await Request.get(this.url + '?' + (filterS.length ? filterS : ""));

    }

    async get(id) {
        return await Request.get(this.url + '/' + id);
    }

    async insert(client) {

        try {
            const resp = await Request.post(this.url, client);
            if (!resp.hasOwnProperty('msg')) {
                return ['danger', "Error on client inserted"];
            }
            return ['success', 'Client inserted'];
        } catch (e) {
            return ['danger', "Error on client inserted"];
        }

    }

    async update(id, client) {
        try {
            const resp = await Request.put(this.url + '/' + id, client);
            if (!resp.hasOwnProperty('msg')) {
                return ['danger', "Error on client update"];
            }
            return ['success', 'Client updated'];
        } catch (e) {
            return ['danger', "Error on client update"];
        }
    }

    async delete(id) {

        const resp = await Request.delete(this.url + '/' + id);

        if (!resp.hasOwnProperty('msg')) {
            return false;
        }

        return true;
    }
}
