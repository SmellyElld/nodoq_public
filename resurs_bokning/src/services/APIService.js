export default new (class APIService {
    /**
     * 
     */
    constructor() {
        this.apiBase = "http://localhost/api/";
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
                    } else {
                        reject(response);
                    }
                })
                .then((data) => {
                    localStorage.setItem('accessToken', data.accessToken);
                    /*
                    let accessTokenPayload = JSON.parse(atob(data.accessToken).split('.')[1]);
                    let expiresIn = accessTokenPayload.exp - accessTokenPayload.iat;
                    if (expiresIn < 1) {
                        expiresIn = 10;
                    }
                    setTimeout(() => {
                        this.refreshToken();
                    }, expiresIn * 1000);*/
                    resolve(data.accessToken);
                })
                .catch((err) => reject(err));
        });
    }

    // Make a GET request
    get(endpoint, params = "") {
        let jwt = this.getToken();
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint + params, {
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
                            fetch(this.apiBase + endpoint + params, {
                                method: "GET",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                            })
                                .then((response) => response.status === 200 ? resolve(response.json()) : reject(response))
                                .catch((err) => reject(err));
                        });
                    } else {
                        reject(response);
                    }
                })
                .catch((err) => reject(err));
        });
    }

    // Make a POST request
    post(endpoint, object = {}) {
        let jwt = this.getToken();
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint, {
                method: "POST",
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
                                method: "POST",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify(object),
                            })
                                .then((response) => response.status === 200 ? resolve(response.json()) : reject(response))
                                .catch((err) => reject(err));
                        });
                    } else {
                        reject(response);
                    }
                })
                .catch((err) => reject(err));
        });
    }

    // Make a PUT request
    put(endpoint, object = {}) {
        let jwt = this.getToken();
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint, {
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
                                method: "PUT",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify(object),
                            })
                                .then((response) => response.status === 200 ? resolve(response.json()) : reject(response))
                                .catch((err) => reject(err));
                        });
                    } else {
                        reject(response);
                    }
                })
                .catch((err) => reject(err));
        });
    }

    // Make a DELETE request
    delete(endpoint, object = {}) {
        let jwt = this.getToken();
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint, {
                method: "DELETE",
                headers: {
                    Authorization: `Bearer ${jwt}`,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(object),
            })
                .then((response) => {
                    if (response.status === 204) {
                        resolve(response.json());
                    } else if (response.status === 401 || response.status === 403) {
                        this.refreshToken().then((newJwt) => {
                            fetch(this.apiBase + endpoint, {
                                method: "DELETE",
                                headers: {
                                    Authorization: `Bearer ${newJwt}`,
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify(object),
                            })
                                .then((response) => response.status === 204 ? resolve(response.json()) : reject(response))
                                .catch((err) => reject(err));
                        });
                    } else {
                        reject(response);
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
                        return response.json();
                    } else {
                        reject(response);
                    }
                })
                .then((data) => {
                    resolve(data);
                })
                .catch((err) => {
                    reject(err);
                });
        });
    }
})();