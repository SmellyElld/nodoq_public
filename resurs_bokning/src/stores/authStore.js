import { defineStore } from 'pinia';
import { useRouter } from 'vue-router';
import { ref } from 'vue';
import APIService from '@/services/APIService';
import { useUserStore } from './userStore';

export const useAuthStore = defineStore('authStore', () => {
    const currentUser = ref(null);
    const router = useRouter();

    function login(email, password) {
        return new Promise((resolve, reject) => {
            APIService.login(email, password)
                .then((data) => {
                    localStorage.setItem('accessToken', data.accessToken);
                    let accessTokenPayload = JSON.parse(atob(data.accessToken).split('.')[1]);
                    let userId = accessTokenPayload.userId;
                    let expiresIn = accessTokenPayload.exp - accessTokenPayload.iat;
                    setTimeout(() => {
                        APIService.refreshToken();
                    }, expiresIn * 1000);
                    useUserStore().getUserById(userId)
                        .then((user) => {
                            currentUser.value = user;
                            resolve(user);
                        })
                        .catch(() => {
                            reject('Kunde inte hämta användardata');
                        });
                })
                .catch((err) => {
                    console.log(err);
                    if (err.status === 400) {
                        reject('Mejl eller lösenord är fel');
                    } else {
                        reject('Något gick fel');
                    }
                })
        });
    }

    function logout() {
        return new Promise((resolve, reject) => {
                APIService.post('logout')
                .then(() => {
                    currentUser.value = null;
                    localStorage.removeItem('accessToken');
                    router.push('/login');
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
        logout,
    }
});