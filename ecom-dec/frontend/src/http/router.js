import View from "../view/view";
import NavigationManager from './navigation-manager';

class Router {
    constructor() {
        this.routes = new Map();
        NavigationManager.start();
    }

    add(path, handler) {
        const {regex, paramNames} = this._pathToRegex(path);
        this.routes.set(regex, {handler, paramNames});
    }

    handle(urlPath = window.location.pathname) {

        urlPath = (urlPath.length > 1) ? urlPath.replace(/\/+$/, '') : urlPath;
        for (let [regex, {handler, paramNames}] of this.routes) {
            const match = urlPath.match(regex);
            if (match) {
                const params = this._extractParams(match, paramNames);
                handler(params);
                return;
            }
        }

        View.render('error/404').then((content) => {
            document.write(content);
        });
        console.log(`No route matched for: ${urlPath}`);

    }

    start() {
        this.handle();
    }

    _pathToRegex(path) {
        const paramNames = [];
        const regexString = path.replace(/:([\w]+)/g, (_, paramName) => {
            paramNames.push(paramName);
            return '([^/]+)';
        }).replace(/\//g, '\\/');

        const regex = new RegExp(`^${regexString}$`);
        return {regex, paramNames};
    }

    _extractParams(match, paramNames) {
        const params = {};
        paramNames.forEach((name, index) => {
            params[name] = match[index + 1]; // match[0] is full match
        });
        return params;
    }
}

const router = new Router();

export default router;

