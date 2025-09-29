import EventManager from './event-manager';

export default class NavigationManager {

    static host;
    static path;
    static queryParams;
    static anchor;
    
    static start() {
        NavigationManager.host = window.location.origin;
        NavigationManager.path = window.location.pathname;
        NavigationManager.queryParams = new URLSearchParams(window.location.search);
        NavigationManager.anchor = window.location.hash;
        
        EventManager.setupListeners();
    }
    
    static clearParams(){
        NavigationManager.queryParams = new URLSearchParams();
        NavigationManager.updateUrl();
    }
    
    static setParams(params){
        NavigationManager.queryParams = new URLSearchParams(params);
        NavigationManager.updateUrl();
    }
    
    static getParams(){
        return new URLSearchParams(NavigationManager.queryParams);
    }
    
    static appendParam(key, value){
        NavigationManager.queryParams.append(key, value);
        NavigationManager.updateUrl();
    }
    
    static deleteParam(key){
        if(!NavigationManager.queryParams.has(key)){
            return false;
        }
        NavigationManager.queryParams.delete(key);
        NavigationManager.updateUrl();
        return true;
    }
    
    static setParam(key, value){
        NavigationManager.queryParams.set(key, value);
        NavigationManager.updateUrl();
    }
    
    static getParam(key){
        if(!NavigationManager.queryParams.has(key)){
            return null;
        }
        return NavigationManager.queryParams.get(key);
    }
    
    static hasParam(key){
        return NavigationManager.queryParams.has(key);
    }
    
    static setAnchor(anchor){
        NavigationManager.anchor = anchor;
        NavigationManager.updateUrl();
    }
    
    static getAnchor(){
        return NavigationManager.anchor;
    }
    
    static clearAnchor(){
        NavigationManager.anchor = "";
    }
    
    static updateUrl(){
        
        let url = NavigationManager.path;
        url += (NavigationManager.queryParams.size) ? ('?' + NavigationManager.queryParams.toString()) : "";
        url += NavigationManager.anchor;
        history.pushState({}, '', url);
    }
}