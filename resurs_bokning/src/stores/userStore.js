import { defineStore } from "pinia";
import APIService from "@/services/APIService";

export const useUserStore = defineStore('userStore', () => {
    function getUserById(id) {
        return new Promise((resolve, reject) => {
            APIService.get('users/' + id)
                .then((data) => {
                    resolve(data)
                })
                .catch((err) => {
                    console.error(err);
                    reject(err);
                })
        })
    }

    return {
        getUserById,
    }
});