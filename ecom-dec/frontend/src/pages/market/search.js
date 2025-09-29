import View from '../../view/view';
import Request from '../../http/request';
import MarketPage from './market';

export default class SearchPage {

    async get() {

        try {
            const search = await View.render('market/search');
            await MarketService.getPage('Search', search);
        } catch (err) {
            console.log(err);
            let nf = await View.render('market/product/nf');
            document.getElementById('content').innerHTML = nf;
        }
    }
}