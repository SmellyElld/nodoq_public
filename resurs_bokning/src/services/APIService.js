import router from "@/router";

export default new (class APIService {
    constructor() {
        this.apiBase = "http://localhost/api/";
        //this.apiBase = "https://its.ax/~60914/resursbokning/api/";
    }

    // Helper function to get the JWT access token
    getToken() {
        return localStorage.getItem("accessToken");
    }

    // Helper function to handle token refresh
    refreshToken() {
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + "refresh", {
                method: "POST",
                credentials: 'include',
                mode: 'cors',
                headers: {
                    "Content-Type": "application/json",
                },
            })
                .then((response) => {
                    if (response.status === 200) {
                        return response.json();
                    } else if (response.status === 401) {
                        reject('not logged in');
                        router.replace('/login');
                    } else {
                        response.json().then((data) => {reject(data)});

                    }
                })
                .then((data) => {
                    localStorage.setItem('accessToken', data.accessToken);
                    resolve(data.accessToken);
                })
                .catch((err) => reject(err));
        });
    }

    // Make a GET request
    get(endpoint, params = {}) {
        let jwt = this.getToken();
        let paramsStr = '';
        let paramsMap = new Map(Object.entries(params));
        paramsMap.forEach((value, param) => {
            if (value !== '') {
                if (paramsStr.length > 0) {
                    paramsStr += '&'
                }
                paramsStr += encodeURIComponent(param) + '=' + encodeURIComponent(value);   
            }
        });
        if (paramsStr.length > 0) {
            paramsStr = '?' + paramsStr;
        }

        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint + paramsStr, {
                method: "GET",
                headers: {
                    Authorization: `Bearer ${jwt}`,
                    'Content-Type': 'application/json',
                },
            })
                .then((response) => {
                    if (response.status === 200) {
                        resolve(response.json());
                    } else if (response.status === 401 || response.status === 403) {
                        this.refreshToken().then((newJwt) => {
                            fetch(this.apiBase + endpoint + paramsStr, {
                                method: "GET",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                            })
                                .then((response) => response.status === 200 ? resolve(response.json()) : response.json().then((data) => {reject(data)}))
                                .catch((err) => reject(err));
                        });
                    } else {
                        response.json().then((data) => {reject(data)});
                    }
                })
                .catch((err) => reject(err));
        });
    }

    // Make a POST request
    post(endpoint, object = {}, headers) {
        let jwt = this.getToken();
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint, {
                ...headers,
                method: "POST",
                headers: {
                    Authorization: `Bearer ${jwt}`,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(object),
            })
                .then((response) => {
                    if (response.ok) {
                        resolve(response.json());
                    } else if (response.status === 401 || response.status === 403) {
                        this.refreshToken().then((newJwt) => {
                            fetch(this.apiBase + endpoint, {
                                ...headers,
                                method: "POST",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify(object),
                            })
                                .then((response) => response.ok ? resolve(response.json()) : response.json().then((data) => {reject(data)}))
                                .catch((err) => reject(err));
                        });
                    } else {
                        response.json().then((data) => {reject(data)});
                    }
                })
                .catch((err) => reject(err));
        });
    }

    // Make a PUT request
    put(endpoint, object = {}, headers) {
        let jwt = this.getToken();
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint, {
                ...headers,
                method: "PUT",
                headers: {
                    Authorization: `Bearer ${jwt}`,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(object),
            })
                .then((response) => {
                    if (response.status === 200) {
                        resolve(response.json());
                    } else if (response.status === 401 || response.status === 403) {
                        this.refreshToken().then((newJwt) => {
                            fetch(this.apiBase + endpoint, {
                                ...headers,
                                method: "PUT",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify(object),
                            })
                                .then((response) => response.status === 200 ? resolve(response.json()) : response.json().then((data) => {reject(data)}))
                                .catch((err) => reject(err));
                        });
                    } else {
                        response.json().then((data) => {reject(data)});
                    }
                })
                .catch((err) => reject(err));
        });
    }

    // Make a DELETE request
    delete(endpoint, params = {}, headers) {
        let jwt = this.getToken();
        let paramsStr = '';
        let paramsMap = new Map(Object.entries(params));
        paramsMap.forEach((value, param) => {
            if (value !== '') {
                if (paramsStr.length > 0) {
                    paramsStr += '&'
                }
                paramsStr += encodeURIComponent(param) + '=' + encodeURIComponent(value);   
            }
        });
        if (paramsStr.length > 0) {
            paramsStr = '?' + paramsStr;
        }
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint + paramsStr, {
                ...headers,
                method: "DELETE",
                headers: {
                    Authorization: `Bearer ${jwt}`,
                    'Content-Type': 'application/json',
                },
            })
                .then((response) => {
                    if (response.status === 204) {
                        resolve('deleted');
                    } else if (response.status === 401 || response.status === 403) {
                        this.refreshToken().then((newJwt) => {
                            fetch(this.apiBase + endpoint + paramsStr, {
                                ...headers,
                                method: "DELETE",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                            })
                                .then((response) => response.status === 204 ? resolve('deleted') : response.json().then((data) => {reject(data)}))
                                .catch((err) => reject(err));
                        });
                    } else {
                        response.json().then((data) => {reject(data)})
                    }
                })
                .catch((err) => reject(err));
        });
    }

    login(email, password) {
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + "login", {
                credentials: 'include',
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({email: email, password: password})
            })
                .then((response) => {
                    if (response.ok) {
                        resolve(response.json());
                    } else {
                        response.json().then((data) => {reject(data)})
                    }
                })
                .catch((err) => {
                    reject(err);
                });
        });
    }
})();