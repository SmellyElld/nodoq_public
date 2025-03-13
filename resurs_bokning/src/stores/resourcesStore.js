import APIService from "@/services/APIService";
import { defineStore } from "pinia";


export const useResourcesStore = defineStore('resourceStore', () => {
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
            if (!isValidTime(data.bookingTimeMin)) {
                reject('Minsta bokningsbara tid är inte en tid');
                isRejected = true;

            }
            if (!isValidTime(data.bookingTimeMax)) {
                reject('Största bokningsbara tid är inte en tid');
                isRejected = true;

            }
            if (!isValidTime(data.bookingInterval)) {
                reject('Bokningsintervall är inte en tid');
                isRejected = true;

            }
            const max = timeToSec(data.bookingTimeMax);
            const min = timeToSec(data.bookingTimeMin);
            const interval = timeToSec(data.bookingInterval);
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
            if ('name' in data && data.name.trim() === ''){
                reject('Namn får inte vara tomt');
                isRejected = true;
            }
            if ('price' in data && (parseFloat(data.price) != data.price || data.price < 0)) {
                reject('Pris är inte ett nummer som inte skall vara negativt');
                isRejected = true;
            }
            if ('bookingTimeMin' in data && !isValidTime(data.bookingTimeMin)) {
                reject('Minsta bokningsbara tid är inte en tid');
                isRejected = true;
            }
            if ('bookingTimeMax' in data && !isValidTime(data.bookingTimeMax)) {
                reject('Största bokningsbara tid är inte en tid');
                isRejected = true;
            }
            if ('bookingInterval' in data && !isValidTime(data.bookingInterval)) {
                reject('Bokningsintervall är inte en tid');
                isRejected = true;
            }
            if ('bookingTimeMin' in data || 'bookingTimeMax' in data || 'bookingInterval' in data) {
                if (('bookingTimeMin' in data && 'bookingTimeMax' in data && 'bookingInterval' in data)) {
                    const max = timeToSec(data.bookingTimeMax);
                    const min = timeToSec(data.bookingTimeMin);
                    const interval = timeToSec(data.bookingInterval);
                    if (max < min) {
                        reject('Minsta bokningsbara tid får inte vara störe än största bokningsbara tid');
                        isRejected = true;
                    }
                    if (max % interval !== 0) {
                        reject('Största bokiningsbara tid måste vara delbart med boknignsintervall');
                        isRejected = true;
                    }
                }
            }
            if (!isRejected) {
                APIService.put('resources/' + id, data)
                .then((data) => {
                    resolve(data);
                })
                .catch((err) => {
                    if (err.msg.toLowerCase() == 'min booking time cannot be larger than max booking time') {
                        reject('Minsta bokningsbara tid får inte vara störe än största bokningsbara tid');
                    } else if (err.msg.toLowerCase() == 'booking time max must be divisible by booking interval') {
                        reject('Största bokiningsbara tid måste vara delbart med boknignsintervall');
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

    function isValidTime(time) {
        const regex = /^\d+:(?:[0-5]\d):(?:[0-5]\d)$/;
        return regex.test(time);
    }

    function timeToSec(time) {
        let timeArr = time.split(':');
        console.log(timeArr, timeArr[0]*3600 + timeArr[1]*60 + timeArr[2]);
        return timeArr[0]*3600 + timeArr[1]*60 + timeArr[2];
    }

    return {
        getResources,
        newResource,
        updateResource,
        deleteResource
    }
});