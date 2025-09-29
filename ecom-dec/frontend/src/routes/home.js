import router from '../http/router';
import HomePage from '../pages/market/home';

router.add('/', (params) => { (new HomePage()).getHome()});



