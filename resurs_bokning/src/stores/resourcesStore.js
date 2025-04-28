import APIService from "@/services/APIService";
import { defineStore } from "pinia";
import { useFunctionsStore } from "./functionsStore";
import { ref } from "vue";

export const useResourcesStore = defineStore('resourceStore', () => {
    const funcs = useFunctionsStore();
    const loadedResources = ref([]);

    function updateLoaded(data) {
        if (!Array.isArray(data)) {
            data = [data];
        }
        
        let newResourceIds = data.reduce((arr, resource) => {
            arr.push(resource.id);
            return arr;
        }, []);
    
        let oldResources = loadedResources.value.filter((resource) => {
            return !newResourceIds.includes(resource.id);
        })

        loadedResources.value = [...oldResources, ...data];
        loadedResources.value.sort((a, b) => {
            let x = a.name.toLowerCase();
            let y = b.name.toLowerCase();
            if (x < y) {return -1;}
            if (x > y) {return 1;}
            return 0;
        });
    }


    function getResources(id = '') {
        if (id != '') {
            id = '/' + id;
        }
        return new Promise((resolve, reject) => {
            APIService.get('resources' + id)
                .then((data) => {
                    updateLoaded(data);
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
                if ('description' in data && data.description.trim() == '') {
                    delete data.description;
                }
                if ('maxBookings' in data && data.maxBookings == 0) {
                    delete data.maxBookings;
                }
                if ('color' in data && data.color.trim() == '') {
                    delete data.color;
                }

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
            if ('bookingTimeMin' in data && !funcs.isValidTime(data.bookingTimeMin)) {
                reject('Minsta bokningsbara tid är inte en tid');
                isRejected = true;
            }
            if ('bookingTimeMax' in data && !funcs.isValidTime(data.bookingTimeMax)) {
                reject('Största bokningsbara tid är inte en tid');
                isRejected = true;
            }
            if ('bookingInterval' in data && !funcs.isValidTime(data.bookingInterval)) {
                reject('Bokningsintervall är inte en tid');
                isRejected = true;
            }
            if ('bookingTimeMin' in data || 'bookingTimeMax' in data || 'bookingInterval' in data) {
                if (('bookingTimeMin' in data && 'bookingTimeMax' in data && 'bookingInterval' in data)) {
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

    return {
        getResources,
        newResource,
        updateResource,
        deleteResource,
        loadedResources
    }
});