export default class Request {
    static async get(url) {
        return await this._fetch(url, {method: 'GET'});
    }

    static async post(url, data) {
        return await this._fetch(url, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data),
        });
    }

    static async put(url, data) {
        return await this._fetch(url, {
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data),
        });
    }

    static async patch(url, data) {
        return await this._fetch(url, {
            method: 'PATCH',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data),
        });
    }

    static async delete(url) {
        return await this._fetch(url, {method: 'DELETE'});
    }

    static async _fetch(url, options) {
        try {
            const res = await fetch(url, options);
            if (!res.ok) {
                throw new Error(`HTTP error: ${res.status}`);
            }

//            console.log(Date.now());
            const contentType = res.headers.get('Content-Type');
            return (contentType && contentType.includes('application/json')) ? await res.json() : await res.text();

        } catch (err) {
            console.error('Request failed:', err);
        }
    }
}
