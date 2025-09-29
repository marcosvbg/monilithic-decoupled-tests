import View from '../../view/view.js';
import Request from '../../http/request';
import DepartmentService from '../../services/department';

export default class MarketPage {

    #depService;
    constructor(){
        this.#depService = new DepartmentService();
    }
    async getPage(title, content) {
        
        document.getElementsByTagName('title')[0].innerHTML = title;
        await this.getNav();
        document.getElementById('content').innerHTML = content;
        await this.getFooter();
    }

    async getNav() {
        try {
            const response = await this.#depService.getFiltered({limit:'0,12'});

            let navitens = '';
            for (const [key, value] of Object.entries(response)) {
                const itemHtml = await View.render('market/navitem', value);
                navitens += itemHtml;
            }

            const navbarHtml = await View.render('market/navbar', { navitens });
            document.getElementById('navbar').outerHTML = navbarHtml;
        } catch (err) {
            console.error('Failed to render navbar:', err);
        }
    }
    
    async getFooter() {
        try {
            const departments = await this.#depService.getFiltered({limit:'0,6'});
            
            let list = {};
            let i = 1;
            for(const department of departments){
                list['cat' + i] = department.name;
                i++;
            }
            
            const about = await View.render('market/footer/about');
            const department = await View.render('market/footer/departments', list);
            const contacts = await View.render('market/footer/contacts');
            const content = about + department + contacts;
            const footer = await View.render('market/footer/footer',{"content": content});
            
            document.getElementById('footer').outerHTML = footer;
        } catch (err) {
            console.error('Failed to render navbar:', err);
        }
    }
}