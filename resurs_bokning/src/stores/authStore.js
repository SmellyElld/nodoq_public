import { defineStore } from 'pinia';
import { useRouter } from 'vue-router';
import { ref } from 'vue';
import APIService from '@/services/APIService';
import { useUserStore } from './userStore';

export const useAuthStore = defineStore('authStore', () => {
    const currentUser = ref(null);
    const tokenExp = ref({
        refresh: 0,
        access: 0,
    });
    const router = useRouter();

    function getLocalUser() {
        return JSON.parse(localStorage.getItem('user'));
    }

    function login(email, password) {
        return new Promise((resolve, reject) => {
            APIService.login(email, password)
                .then((data) => {
                    localStorage.setItem('accessToken', data.accessToken);
                    let accessTokenPayload = JSON.parse(atob(data.accessToken.split('.')[1]));
                    let userId = accessTokenPayload.userId;
                    setTimeout(() => {
                        router.push('/login');
                    }, (data.refreshTokenExp - accessTokenPayload.iat) * 1000);
                    tokenExp.value.refresh = data.refreshTokenExp;
                    tokenExp.value.access = accessTokenPayload.exp;

                    useUserStore().getUsers(userId)
                        .then((user) => {
                            currentUser.value = user;
                            localStorage.setItem('user', JSON.stringify({'id': userId, role: user.role, 'tokenExp': tokenExp.value}));
                            resolve(user);
                        })
                        .catch(() => {
                            reject('Kunde inte hämta användardata');
                        });
                })
                .catch((err) => {
                    console.error('Catch in login store', err);
                    if (err.msg?.toLowerCase() === 'user or password incorrect') {
                        reject('Mejl eller lösenord är fel');
                    } else {
                        reject('Något gick fel');
                    }
                })
        });
    }

    /**
     * A logged in administrator is requeried for this function to work and that account will be logged out!
     */
    function loginKiosk(email) {
        return new Promise((resolve, reject) => {
            const user = getLocalUser();
            if (user.role != 'administrator') {
                reject('logged in account does not have administrator privlages');
                return;
            }
            APIService.post('login/kiosk/', {email: email}, {credentials: 'include'})
                .then((data) => {
                    localStorage.setItem('accessToken', data.accessToken);
                    let accessTokenPayload = JSON.parse(atob(data.accessToken.split('.')[1]));
                    let userId = accessTokenPayload.userId;
                    tokenExp.value.refresh = data.refreshTokenExp;
                    tokenExp.value.access = accessTokenPayload.exp;
                    localStorage.setItem('user', JSON.stringify({'id': userId, role: 'kiosk', 'tokenExp': tokenExp.value}));
                    resolve(data);
                })
                .catch((err) => {
                    console.error('Could not loggin to kiosk account', err);
                    reject(err);
                })
        });

    }

    function logout() {
        return new Promise((resolve, reject) => {
                APIService.post('logout')
                .then(() => {
                    currentUser.value = null;
                    localStorage.removeItem('accessToken');
                    localStorage.removeItem('user');
                    router.replace('/login');
                    resolve();
                })
                .catch(() => {
                    reject();
                });
        });
    }

    return {
        currentUser,
        login,
        loginKiosk,
        logout,
        getLocalUser,
    }
});