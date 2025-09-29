import View from '../../view/view.js';
import Request from '../../http/request';
import ProductsService from '../../services/products';
import MarketPage from './market';

export default class HomePage {

    #prodService;
    #marketPage;
    constructor(){
        this.#prodService = new ProductsService();
        this.#marketPage = new MarketPage();
    }
    
    async getHome() {
        
        const content = await this.getCarousel() + await this.getCards();
        await this.#marketPage.getPage("Pagina Inicial", content);
    }

    async getCarousel() {
        try {
            const paramns = new URLSearchParams({active: true, limit:"0,6"});      
            const response = await this.#prodService.getFilteredProducts(paramns);

            let carrouselItems = '';
            let i = 1;
            for (const [key, value] of Object.entries(response.data)) {
                const itemHtml = await View.render('market/home/carrousel-item', {
                    active: ((i == 1) ? "active": ""),
                    imgSrc: value.image_url,
                    prodAlt: value.name
                });
                carrouselItems += itemHtml;
                i++;
            }

            return await View.render('market/home/carrousel', { carrouselItems: carrouselItems });
        } catch (err) {
            console.error('Failed to render carrousel:', err);
        }
    }
    
    async getCards() {
        try {
            const paramns = new URLSearchParams({limit:"0,3"});
            const response = await this.#prodService.getFilteredProducts(paramns);

            let cardItems = '';
            let i = 1;
            for (const [key, value] of Object.entries(response.data)) {
                const itemHtml = await View.render('market/home/card-item', value);
                cardItems += itemHtml;
                i++;
            }

            return await View.render('market/home/cards', { cardItems: cardItems });
        } catch (err) {
            console.error('Failed to render cards:', err);
        }
    }
}