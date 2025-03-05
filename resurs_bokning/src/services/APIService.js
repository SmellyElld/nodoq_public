export default new (class APIService {
    /**
     * 
     */
    constructor() {
        this.apiBase = "http://127.0.0.1:8000/api/";
    }

    // Helper function to get the JWT token
    getToken() {
        return localStorage.getItem("accessToken");
    }

    // Helper function to handle token refresh
    refreshToken() {
        return new Promise((resolve, reject) => {
            fetch(this.apiBase + "refresh", {
                method: "POST",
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
                    localStorage.setItem("accessToken", data.accessToken);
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

    /**
     * Login user and return accessToken
     * @param {object} credentials - {email, password}
     */
    login(credentials) {
        return this.post("login", credentials);
    }

    /**
     * Logout user and invalidate session
     */
    logout() {
        return this.post("logout");
    }

    /**
     * Get all users
     */
    getUsers() {
        return this.get("users");
    }

    /**
     * Get specific user by ID
     */
    getUserById(id) {
        return this.get(`users/${id}`);
    }

    /**
     * Create new user
     * @param {object} user - {name, email, password, apartment}
     */
    createUser(user) {
        return this.post("users", user);
    }

    /**
     * Update an existing user
     * @param {number} id
     * @param {object} user - {name, email, password, apartment}
     */
    updateUser(id, user) {
        return this.put(`users/${id}`, user);
    }

    /**
     * Disable a user
     * @param {number} id
     */
    disableUser(id) {
        return this.post(`users/${id}/disable`);
    }

    /**
     * Enable a user
     * @param {number} id
     */
    enableUser(id) {
        return this.post(`users/${id}/enable`);
    }

    /**
     * Delete a user
     * @param {number} id
     */
    deleteUser(id) {
        return this.delete(`users/${id}`);
    }

    /**
     * Get all bookings
     */
    getBookings() {
        return this.get("bookings");
    }

    /**
     * Create a new booking
     * @param {object} booking - {resourceId, startTime, endTime}
     */
    createBooking(booking) {
        return this.post("bookings", booking);
    }

    /**
     * Update an existing booking
     * @param {number} id
     * @param {object} booking - {startTime, endTime}
     */
    updateBooking(id, booking) {
        return this.put(`bookings/${id}`, booking);
    }

    /**
     * Delete a booking
     * @param {number} id
     */
    deleteBooking(id) {
        return this.delete(`bookings/${id}`);
    }

    /**
     * Get all resources
     */
    getResources() {
        return this.get("resources");
    }

    /**
     * Create a new resource
     * @param {object} resource - {name, description, price, bookingTimeMin, maxBookings, color}
     */
    createResource(resource) {
        return this.post("resources", resource);
    }

    /**
     * Update a resource
     * @param {number} id
     * @param {object} resource - {name, description, price, bookingTimeMin, maxBookings, color}
     */
    updateResource(id, resource) {
        return this.put(`resources/${id}`, resource);
    }

    /**
     * Delete a resource
     * @param {number} id
     */
    deleteResource(id) {
        return this.delete(`resources/${id}`);
    }
})();
