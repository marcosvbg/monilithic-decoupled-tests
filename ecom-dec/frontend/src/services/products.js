import Request from '../http/request';
import ProductPage from '../pages/admin/products/product';

export default class ProductsService {

    url = window.backendHost + '/products';
    constructor() {
        
    }
    
    async getFilteredProducts(filters = new URLSearchParams()) {

        let filterArr = [];
        if (filters.has('name')) filterArr.push('name=' + filters.get('name'));
        if (filters.has('price')) filterArr.push('price=' + filters.get('price'));
        if (filters.has('department')) filterArr.push('department=' + filters.get('department'));
        if (filters.has('created_at')) filterArr.push('created_at=' + filters.get('created_at'));
        if (filters.has('active')) filterArr.push('active=' + filters.get('active'));
        if (!filters.has('pagina')) {
            filterArr.push('limit=0,' + ProductPage.perPage);
        } else {
            filtersArr.push('limit=' + ProductPage.perPage * (ProductPage.currentPage - 1) + "," + ProductPage.perPage);
        }
        if(filters.has('limit')) filterArr.push("limit=" + filters.get('limit'));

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

    async insert(product) {

        try {
            const resp = await Request.post(this.url, product);
            if (!resp.hasOwnProperty('msg')) {
                return ['danger', "Error on product inserted"];
            }
            return ['success', 'Product inserted'];
        } catch (e) {
            return ['danger', "Error on product inserted"];
        }

    }

    async update(id, product) {
        try {
            const resp = await Request.put(this.url + '/' + id, product);
            if (!resp.hasOwnProperty('msg')) {
                return ['danger', "Error on product update"];
            }
            return ['success', 'Product updated'];
        } catch (e) {
            return ['danger', "Error on product update"];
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
