import APIService from "@/services/APIService";
import { defineStore } from "pinia";
import { useFunctionsStore } from "./functionsStore";


export const useResourcesStore = defineStore('resourceStore', () => {
    const funcs = useFunctionsStore();

    function getResources(id = '') {
        if (id != '') {
            id = '/' + id;
        }
        return new Promise((resolve, reject) => {
            APIService.get('resources' + id)
                .then((data) => {
                    resolve(data);
                })
                .catch((err) => {
                    reject(err);
                })
        });
    }

    function newResource(data) {
        return new Promise((resolve, reject) => {
            let isRejected = false;
            if (data.name.trim() === ''){
                reject('Namn får inte vara tomt');
                isRejected = true;
            }
            if (parseFloat(data.price) != data.price || data.price < 0) {
                reject('Pris är inte ett nummer');
                isRejected = true;
            }
            if (!funcs.isValidTime(data.bookingTimeMin)) {
                reject('Minsta bokningsbara tid är inte en tid');
                isRejected = true;

            }
            if (!funcs.isValidTime(data.bookingTimeMax)) {
                reject('Största bokningsbara tid är inte en tid');
                isRejected = true;

            }
            if (!funcs.isValidTime(data.bookingInterval)) {
                reject('Bokningsintervall är inte en tid');
                isRejected = true;

            }
            const max = funcs.timeToSec(data.bookingTimeMax);
            const min = funcs.timeToSec(data.bookingTimeMin);
            const interval = funcs.timeToSec(data.bookingInterval);
            if (max < min) {
                reject('Minsta bokningsbara tid får inte vara störe än största bokningsbara tid');
                isRejected = true;

            }
            if (max % interval !== 0) {
                reject('Största bokiningsbara tid måste vara delbart med boknignsintervall');
                isRejected = true;

            }
            if (!isRejected) {
                APIService.post('resources', data)
                    .then((data) => {
                        resolve(data)
                    })
                    .catch((err) => {
                        reject(err);
                    });
            }

        });
    }

    function updateResource(id, data) {
        return new Promise((resolve, reject) => {
            let isRejected = false;
            
            // ...existing validations for name and price...
            if ('name' in data && data.name.trim() === '') {
                reject('Namn får inte vara tomt');
                isRejected = true;
            }
            if ('price' in data && (parseFloat(data.price) != data.price || data.price < 0)) {
                reject('Pris är inte ett nummer som inte skall vara negativt');
                isRejected = true;
            }
            
            // Map time fields to consistent names
            const minTimeStr = data.bookingTimeMin || data.BookingTimeMin;
            const maxTimeStr = data.bookingTimeMax || data.BookingTimeMax;
            const intervalStr = data.bookingInterval; // Assuming interval is always lower-case

            if (!funcs.isValidTime(minTimeStr)) {
                reject('Minsta bokningsbara tid är inte en tid');
                isRejected = true;
            }
            if (!funcs.isValidTime(maxTimeStr)) {
                reject('Största bokningsbara tid är inte en tid');
                isRejected = true;
            }
            if (!funcs.isValidTime(intervalStr)) {
                reject('Bokningsintervall är inte en tid');
                isRejected = true;
            }
            
            // Get converted values (note: funcs.timeToSec returns ms instead of s)
            const minSecMs = funcs.timeToSec(minTimeStr || "00:00:00");
            const maxSecMs = funcs.timeToSec(maxTimeStr || "00:00:00");
            const intervalSecMs = funcs.timeToSec(intervalStr || "00:00:00");
            
            // Normalize by dividing by 100 so that times are in seconds
            const normalizedMin = minSecMs / 100;
            const normalizedMax = maxSecMs / 100;
            const normalizedInterval = intervalSecMs / 100;
            
            console.log("Normalized times - min:", normalizedMin, "max:", normalizedMax, "interval:", normalizedInterval);
            
            if (normalizedMin > normalizedMax) {
                reject('Minsta bokningsbara tid får inte vara större än största bokningsbara tid');
                isRejected = true;
            }
            if (normalizedMax > 0 && normalizedInterval > 0 && (normalizedMax % normalizedInterval !== 0)) {
                reject('Största bokningsbara tid måste vara delbart med bokningsintervall');
                isRejected = true;
            }
            
            if (!isRejected) {
                APIService.put('resources/' + id, data)
                    .then((data) => {
                        resolve(data);
                    })
                    .catch((err) => {
                        if (err.msg.toLowerCase() === 'min booking time cannot be larger than max booking time') {
                            reject('Minsta bokningsbara tid får inte vara större än största bokningsbara tid');
                        } else if (err.msg.toLowerCase() === 'booking time max must be divisible by booking interval') {
                            reject('Största bokningsbara tid måste vara delbart med bokningsintervall');
                        } else {
                            reject(err);
                        }
                    });
            }
        });
    }

    function deleteResource(id) {
        return new Promise((resolve, reject) => {
            if (parseInt(id) != id || id < 0) {
                reject('id is not an positive integer');
            } else {
                APIService.delete('resources/' + id)
                .then(() => {
                    resolve('Resursen och till den kopplade bokningar togs bort');
                })
                .catch((err) => {
                    reject(err.msg);
                });
            }
        });
    }

    return {
        getResources,
        newResource,
        updateResource,
        deleteResource
    }
});