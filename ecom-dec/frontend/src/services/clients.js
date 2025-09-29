import Request from '../http/request';
import ClientPage from '../pages/admin/clients/client';

export default class ClientsService {

    url = window.backendHost + '/clients'
    constructor() {
    }

    async getFilteredClients(filters = new URLSearchParams()) {

        let filterArr = [];
        (filters.has('name')) ? filterArr.push('name=' + filters.get('name')) : '';
        (filters.has('gender')) ? filterArr.push('gender=' + filters.get('gender')) : '';
        (filters.has('phone')) ? filterArr.push('phone=' + filters.get('phone')) : '';
        (filters.has('email')) ? filterArr.push('email=' + filters.get('email')) : '';
        (filters.has('pwd')) ? filterArr.push('pwd=' + filters.get('pwd')) : '';
        (filters.has('created_at')) ? filterArr.push('created_at=' + filters.get('created_at')) : '';
        (filters.has('active')) ? filterArr.push('active=' + filters.get('active')) : '';
        if (!filters.has('pagina')) {
            filterArr.push('limit=0,' + ClientPage.perPage);
        } else {
            ClientPage.currentPage = filters.get('pagina');
            filtersArr.push('limit' + ClientPage.perPage * (ClientPage.currentPage - 1) + "," + ClientPage.perPage);
        }

        let filterS = filterArr.join("&");

        return await Request.get(this.url + '?' + (filterS.length ? filterS : ""));

    }

    async get(id) {
                try {
            const response = await Request.get(this.url + "/" + id);

            if(!response.hasOwnProperty('data')){
                return null;
            }
            
            if(response.info.total == 0){
                return null;
            }
            
            return response.data[0];
        } catch (err) {
            return null;
        }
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
