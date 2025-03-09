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

    router.beforeEach((to, from, next) => {
        if (!(from.fullPath === '/login' || to.fullPath === '/login')) {
            if (tokenExp.value.refresh * 1000 < Date.now() || currentUser.value === null) {
                next('/login');
            } else {
                next();
            }
        } else {
            next();
        }
    });


    function login(email, password) {
        return new Promise((resolve, reject) => {
            APIService.login(email, password)
                .then((data) => {
                    localStorage.setItem('accessToken', data.accessToken);
                    let accessTokenPayload = JSON.parse(atob(data.accessToken).split('.')[1]);
                    let userId = accessTokenPayload.userId;
                    /*let expiresIn = accessTokenPayload.exp - accessTokenPayload.iat;
                    setTimeout(() => {
                        APIService.refreshToken();
                    }, expiresIn * 1000);*/
                    setTimeout(() => {
                        router.push('/login');
                    }, (data.refreshTokenExp - accessTokenPayload.iat) * 1000);
                    tokenExp.value.refresh = data.refreshTokenExp;
                    tokenExp.value.access = accessTokenPayload.exp;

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