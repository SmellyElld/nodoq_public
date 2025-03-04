export default new (class APIService {
    /**
     * Klass för hantering av anrop mot API
     */
    constructor() {
        // Sätt basadressen för API:et
        this.apiBase = "http://127.0.0.1:8000/api/";
    }

    /**
     * Anropa API:et för att hämta en post med id
     * @endpoint {*} endpoint för anropet
     * @object {*} object som innehåller id för posten som ska hämtas
     * @returns Promise-objekt
     */
    get(endpoint, object) {
        let jwt = localStorage.getItem("jwt");
        return new Promise((resolve, reject) => {
            // Hämta data från endpointen
            fetch(this.apiBase + endpoint + `?id=${object.id}`, {
                method: "GET",
                headers: {
                    token: jwt,
                },
            })
                .then((response) => {
                    if (response.status === 200) {
                        resolve(response.json());
                    } else if (response.status === 401) {
                        reject(response);
                    } else if (response.status === 403) {
                        // Token expired
                        callRefresh(this.apiBase)
                            .then((newJwt) => {
                                fetch(
                                    this.apiBase +
                                        endpoint +
                                        `?id=${object.id}`,
                                    {
                                        method: "GET",
                                        headers: {
                                            token: newJwt,
                                        },
                                    }
                                ).then((response) => {
                                    if (response.status === 200) {
                                        resolve(response.json());
                                    } else {
                                        reject(response);
                                    }
                                });
                            })
                            .catch((response) => {
                                reject(response);
                            });
                    } else {
                        reject(response);
                    }
                })
                .catch((err) => {
                    // Något gick fel
                    reject(err);
                });
        });
    }

    /**
     * Anropa API:et för att hämta alla poster
     * @endpoint {string} endpoint för anropet
     * @params {string} eventuella query-strängsparametrar
     * @returns Promise-objekt
     */
    getAll(endpoint, params = "") {
        let jwt = localStorage.getItem("jwt");
        return new Promise((resolve, reject) => {
            // Hämta data från endpointen
            fetch(this.apiBase + endpoint + params, {
                method: "GET",
                headers: {
                    token: jwt,
                },
            })
                .then((response) => {
                    if (response.status === 200) {
                        resolve(response.json());
                    } else if (response.status === 401) {
                        reject(response);
                    } else if (response.status === 403) {
                        // Token expired
                        callRefresh(this.apiBase)
                            .then((newJwt) => {
                                fetch(this.apiBase + endpoint + params, {
                                    method: "GET",
                                    headers: {
                                        token: newJwt,
                                    },
                                }).then((response) => {
                                    if (response.status === 200) {
                                        resolve(response.json());
                                    } else {
                                        reject(response);
                                    }
                                });
                            })
                            .catch((response) => {
                                reject(response);
                            });
                    } else {
                        reject(response);
                    }
                })
                .catch((err) => {
                    // Något gick fel
                    reject(err);
                });
        });
    }

    /**
     * Anropar API:et för att lägga till en post
     * @endpoint {string} endpoint för anropet
     * @params {string} eventuella query-strängsparametrar
     * @object {*} data som ska postas
     * @returns Promise-objekt
     */
    post(endpoint, params = "", object = {}, skipAuth = false) {
        let jwt = localStorage.getItem("jwt");
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + endpoint + params, {
                method: "POST",
                headers: {
                    "Authorization": skipAuth ? undefined : `Bearer ${jwt}`,
                    "Content-Type": "application/json",
                },
                credentials: "include",
                body: JSON.stringify(object),
            })
            .then(async (response) => {
                let jsonResponse;
                try {
                    jsonResponse = await response.json(); // ✅ Parse JSON only once
                } catch (error) {
                    return reject("Invalid JSON response from server.");
                }
    
                if (response.status === 201 || response.status === 200) {
                    resolve(jsonResponse);
                } else if (response.status === 401) {
                    // Token expired, refresh and retry request
                    callRefresh(this.apiBase)
                        .then(() => {
                            let jwt = localStorage.getItem("jwt");
                            fetch(this.apiBase + endpoint + params, {
                                method: "POST",
                                headers: {
                                    "Authorization": `Bearer ${jwt}`,
                                    "Content-Type": "application/json",
                                },
                                body: JSON.stringify(object),
                            })
                            .then(async (retryResponse) => {
                                let retryJson;
                                try {
                                    retryJson = await retryResponse.json(); // ✅ Again, only parse once
                                } catch (error) {
                                    return reject("Invalid JSON response from server.");
                                }
    
                                if (retryResponse.status === 200) {
                                    resolve(retryJson);
                                } else {
                                    reject(retryResponse);
                                }
                            });
                        })
                        .catch((response) => {
                            reject(response);
                        });
                } else {
                    reject(jsonResponse); // ✅ Properly return JSON error response
                }
            })
            .catch((err) => {
                reject(err);
            });
        });
    }
    

    /**
     * Anropar API:et för att uppdatera en befintlig post
     * @endpoint {string} endpoint för anropet
     * @params {string} eventuella query-strängsparametrar
     * @object {*} data som ska sparas
     * @returns Promise-objekt
     */
    put(endpoint, params = "", object = {}) {
        let jwt = localStorage.getItem("jwt");
        return new Promise((resolve, reject) => {
            // Skicka förfrågan till api:et
            fetch(this.apiBase + endpoint + params, {
                headers: {
                    token: jwt,
                },
                method: "put",
                body: JSON.stringify(object),
            })
                .then((response) => {
                    if (response.status === 200) {
                        resolve(response.json());
                    } else if (response.status === 401) {
                        reject(response);
                    } else if (response.status === 403) {
                        // Token expired
                        callRefresh(this.apiBase)
                            .then((newJwt) => {
                                fetch(this.apiBase + params, {
                                    method: "PUT",
                                    headers: {
                                        token: newJwt,
                                    },
                                    body: JSON.stringify(object),
                                }).then((response) => {
                                    if (response.status === 200) {
                                        resolve(response.json());
                                    } else {
                                        reject(response);
                                    }
                                });
                            })
                            .catch((response) => {
                                reject(response);
                            });
                    } else {
                        reject(response);
                    }
                })
                .catch((err) => {
                    // Något gick fel
                    reject(err);
                });
        });
    }

    /**
     * Anropar API:et för att radera en post
     * @endpoint {string} endpoint för anropet
     * @params {string} eventuella query-strängsparametrar
     * @object {*} data som ska raderas
     * @returns Promise-objekt
     */
    delete(endpoint, params = "", object = {}) {
        let jwt = localStorage.getItem("jwt");
        return new Promise((resolve, reject) => {
            // Skicka förfrågan till api:et
            fetch(this.apiBase + endpoint + params, {
                headers: {
                    token: jwt,
                },
                method: "delete",
                body: JSON.stringify(object),
            })
                .then((response) => {
                    if (response.status === 200) {
                        resolve(response.json());
                    } else if (response.status === 401) {
                        reject(response);
                    } else if (response.status === 403) {
                        // Token expired
                        callRefresh(this.apiBase)
                            .then((newJwt) => {
                                fetch(this.apiBase + endpoint + params, {
                                    method: "DELETE",
                                    body: JSON.stringify(object),
                                    headers: {
                                        token: newJwt,
                                    },
                                }).then((response) => {
                                    if (response.status === 200) {
                                        resolve(response.json());
                                    } else {
                                        reject(response);
                                    }
                                });
                            })
                            .catch((response) => {
                                reject(response);
                            });
                    } else {
                        reject(response);
                    }
                })
                .catch((err) => {
                    // Något gick fel
                    reject(err);
                });
        });
    }
})();

function callRefresh(apiBase) {
    return new Promise((resolve, reject) => {
        fetch(apiBase + "/refresh")
            .then((response) => {
                if (response.status === 200) {
                    return response.json();
                } else {
                    reject(response);
                }
            })
            .then((data) => {
                const userStore = useUserStore();
                localStorage.setItem("jwt", data.jwt);
                userStore.currentUser = data.user;
                resolve(data.jwt);
            })
            .catch((err) => {
                reject(err);
            });
    });
}
