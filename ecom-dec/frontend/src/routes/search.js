import router from '../http/router';
import SearchPage from '../pages/search';

router.add('/search', (params) => {
    (new SearchPage()).get();
});