import { defineStore } from "pinia";
import APIService from "@/services/APIService";
import { useFunctionsStore } from "./functionsStore";

export const useUserStore = defineStore('userStore', () => {
    const funcs = useFunctionsStore();

    function getCurrentUser() {
        return JSON.parse(localStorage.getItem('user'));
    }

    function getUsers(id = '') {
        return new Promise((resolve, reject) => {
            if (id !== '') {
                id = '/' + id;
            }
            APIService.get('users' + id)
                .then((data) => {
                    resolve(data);
                })
                .catch((err) => {
                    reject(err);
                })
        });
    }

    function newUser(data) {
        return new Promise((resolve, reject) => {
            if (!('email' in data) && !funcs.validateEmail(data.email)) {
                reject('Mejl address är obligatoriskt');
            } else if (!('password' in data) || data.password.trim() == '') {
                reject('Lösenord är obligatoriskt');
            } else if (!('role' in data) || data.role.trim() == '') {
                reject('Roll är obligatoriskt');
            } else {
                if ('firstname' in data && data.firstname.trim() == '') {
                    delete data.firstname;
                }
                if ('lastname' in data && data.lastname.trim() == '') {
                    delete data.lastname;
                }
                if ('apartment' in data && data.apartment.trim() == '') {
                    delete data.apartment;
                }

                APIService.post('users', data)
                    .then((data) => {
                        resolve(data);
                    })
                    .catch((data) => {
                        if (data.msg.toLowerCase() == 'email already in use') {
                            reject('Mejl addressen är upptagen');
                        } else if (data.msg.toLowerCase() == 'the provided role does not exist') {
                            reject('Rolen finns inte');
                        } else if (data.msg.toLowerCase() == 'not an email adress') {
                            reject('Mejl adressen är inte en mejl adress');
                        }
                        
                        
                        else {
                            reject(data.msg);
                        }
                    })
            }
        });
    }

    function updateUser(data, id) {
        return new Promise((resolve, reject) => {
            if ('email' in data && !funcs.validateEmail(data.email)) {
                reject('Mejl addressen är inte godkänd');
            } else if ('password' in data && data.password.trim() == '') {
                reject('Lösenord kan inte vara tomt');
            } else if ('role' in data && data.role.trim() == '') {
                reject('Roll är obligatoriskt');
            } else {
                APIService.put('users/' + id, data)
                    .then((data) => {
                        resolve(data);
                    })
                    .catch((data) => {
                        if (data.msg.toLowerCase() == 'email already in use') {
                            reject('Mejl addressen är upptagen');
                        } else if (data.msg.toLowerCase() == 'the provided role does not exist') {
                            reject('Rolen finns inte');
                        } else {
                            reject(data.msg);
                        }
                    })
            }
        });
    }

    function deleteUser(id) {
        return new Promise((resolve, reject) => {
            APIService.delete('users/' + id)
                .then(() => {
                    resolve('Användaren togs bort');
                })
                .catch((data) => {
                    reject(data);
                })
        });
    }

    function setCurrentUserPassword(password) {
        return new Promise((resolve, reject) => {
            if (password.trim() === '') {
                reject('Lösenord');
            }
            APIService.put('users', {password: password})
                .then((data) => {
                    resolve(data);
                })
                .catch((data) => {
                    reject(data);
                })
        })
    }

    function enableUser(id) {
        return new Promise((resolve, reject) => {
            if (Number(id) !== id && id < 1) {
                reject('Användar id:et är inte giltigt');
                return;
            }
            APIService.post('users/' + id + '/enable')
                .then((data) => {
                    resolve(data);
                })
                .catch((data) => {
                    reject(data);
                });
        });
    }

    function disableUser(id) {
        return new Promise((resolve, reject) => {
            if (Number(id) !== id && id < 1) {
                reject('Användar id:et är inte giltigt');
                return;
            }
            APIService.post('users/' + id + '/disable')
                .then((data) => {
                    resolve(data);
                })
                .catch((data) => {
                    reject(data);
                });
        });
    }

    return {
        getUsers,
        newUser,
        updateUser,
        deleteUser,
        setCurrentUserPassword,
        enableUser,
        disableUser,
        getCurrentUser
    }
});