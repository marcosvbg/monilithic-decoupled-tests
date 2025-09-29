import Request from '../http/request';

export default class View {

    static basePath = '';
    static views = new Map();
    static async render(template, json) {
        let content;

        if (View.views.has(template)) {
            content = View.views.get(template);
//            console.log("In Cache:" + template);
        } else {
            content = await Request.get(View.basePath + template + '.html');
            View.views.set(template, content);
//            console.log("Fetched:" + template);
        }

        return View.replace(content, json);
    }

    static replace(content, json) {
        let result = content;
        for (const key in json) {
            const regex = new RegExp(`{{\\s*${key}\\s*}}`, 'g');
            result = result.replace(regex, json[key]);
        }
        return result.replace(/{{[^{}]+}}/g,'');
    }
}