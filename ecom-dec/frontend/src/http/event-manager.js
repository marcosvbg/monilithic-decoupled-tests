import router from './router';
import NavigationManager from './navigation-manager';

export default class EventManager{

    static setupListeners(){
        window.addEventListener('popstate', EventManager._onPopState);
        document.addEventListener('click', EventManager._onLinkClick);
        document.addEventListener('submit', EventManager._onSubmit);
        document.addEventListener('reset', EventManager._onReset);
    }
    
    static #emit(element, name, detail = {}) {
        const event = new CustomEvent(name, {
            bubbles: true,
            cancelable: false,
            detail
        });
        element.dispatchEvent(event);
    }
    
    static _onPopState() {
        router.handle();
    }

    static _onLinkClick(event) {

        if (!event.target.hasAttribute('href') || event.target.tagName.toLowerCase() === 'a') {
            return;
        }

        const href = event.target.getAttribute('href');
        const url = new URL(href);
        if(url.origin !== NavigationManager.host){
            return;
        }

        event.preventDefault();
        
        NavigationManager.queryParams = url.searchParams;
        NavigationManager.anchor = url.hash;
        NavigationManager.updateUrl();
        router.handle(href);
    }

    static _onSubmit(event) {
        event.preventDefault();
        const form = event.target.closest('form');

        if (!form) {
            return;
        }
        
        const formData = new FormData(form);
        const formObject = Object.fromEntries(formData);
        Object.keys(formObject).forEach((k) => (formObject[k] == null ||  formObject[k] == '') && delete formObject[k]);
        
        // Create a URLSearchParams object from the form data
        NavigationManager.queryParams = new URLSearchParams(formObject);    
        NavigationManager.updateUrl();
        
        EventManager.#emit(form, "submited", {});
    }

    static _onReset(event) {
        const form = event.target.closest('form');

        if (!form) {
            return;
        }
        
        form.reset();
        
        NavigationManager.queryParams = new URLSearchParams();
        NavigationManager.updateUrl();
        
        EventManager.#emit(form, "reseted", {});
    }
}

