//import PageLoadTimer from './performance-metrics';
import Request from './http/request';
import router from './http/router';
import View from './view/view';
import './routes/cart';
import './routes/client';
import './routes/home';
import './routes/order';
import './routes/product';
//import './routes/search';

async function run(){
    
    try {
        
        View.basePath = '/assets/templates/';
        const resp = await Request.get(window.backendHost);
        
        if(!resp){
            const content = await View.render('offline');
            document.querySelector('body').innerHTML = content;
            return false;
        }
        
        router.start();
        window.dispatchEvent(new Event("app-ready"));
    } catch (e) {
        console.log(e)
        const content = await View.render('offline');
        document.querySelector('body').innerHTML = content;
    }finally {
        return true;
    }

}

//const timer = new PageLoadTimer({ routeId: 'spa-home' });
//Request.setTimer(timer);
//timer.markViewCommitted();
//const start = Date.now();
//console.log('starting' + start);
window.addEventListener("app-ready", () => {
  window.appReadyTime = performance.now(); // mark finish
});

window.backendHost = "http://ecomback.dev.local";

const ret = await run();

console.log(' status: ' + ((ret) ? 'finish': ''));