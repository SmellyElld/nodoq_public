import APIService from '@/services/APIService';
import { defineStore } from 'pinia';
import { useFunctionsStore } from './functionsStore';
import { ref } from 'vue';

export const useBookingsStore = defineStore('bookings', () => {
    const funcs = useFunctionsStore();
    const loadedBookings = ref([]);

    /**
     *  
     * @param {Object} data
     * @param {String} [dateFrom=null]
     * @param {String} [dateTo=null] 
     */
    function updateLoadedBookings(data, dateFrom = null, dateTo = null) {
        if (!Array.isArray(data)) {
            data = [data];
        }

        let newBookingIds = data.reduce((arr, booking) => {
            arr.push(booking.id);
            return arr;
        }, []);
    
        let oldBookings = loadedBookings.value.filter((booking) => {
            return !newBookingIds.includes(booking.id);
        });
        
        if (dateFrom && dateTo) {
            oldBookings = oldBookings.filter((booking) => {
                const bFrom = new Date(booking.dateFrom).getTime();
                const bTo = new Date(booking.dateTo).getTime();
                const from = new Date(dateFrom).getTime();
                const to = new Date(dateTo).getTime();
                return bTo <= from || bFrom >= to;
            });
        }

        loadedBookings.value = [...oldBookings, ...data];
    }


    function getBookings(id = '', dateFrom = '', dateTo = '', resourceId = '', userId = '') {
        return new Promise((resolve, reject) => {
            if (id !== '') {
                APIService.get('bookings/' + id)
                .then((data) => {
                    updateLoadedBookings([data]);
                    resolve(data);
                })
                .catch((data) => {
                    reject(data.msg);
                });
            } else if (dateFrom !== '' && dateTo !== '' && new Date(dateFrom) > new Date(dateTo)) {
                reject('Datum från får inte vara större än datum till');
            } else if (resourceId !== '' && parseInt(resourceId) != resourceId && resourceId < 1) {
                reject('Resurs id kan inte vara negativt');
            } else if (userId !== '' && parseInt(userId) != userId && userId < 1) {
                reject('Användar id kan inte vara negativt');
            } else {
                APIService.get('bookings', { dateFrom, dateTo, resourceId, userId })
                    .then((data) => {
                        updateLoadedBookings(data, dateFrom, dateTo);
                        resolve(data);
                    })
                    .catch((data) => {
                        console.error(data);
                        reject(data.msg);
                    })
            }
        });
    }

    function newBooking(data, resource) {
        return new Promise((resolve, reject) => {
            let isValid = validateBooking(data, resource);
            if (!isValid) {
                reject(isValid);
            } else {
                APIService.post('bookings', data)
                .then((data) => {
                    resolve(data);
                })
                .catch((data) => {
                    if ('errors' in data && Array.isArray(data.errors)) {
                        let minTimeArr = resource.bookingTimeMin.split(':');
                        reject(data.errors.reduce((errs, err) => {
                                switch (err) {
                                    case 'toLong':
                                        errs.push('Bokningen är för lång');
                                        break;
                                    case 'toShort':
                                        errs.push('Bokningen är för kort');
                                        break;
                                    case 'toMany':
                                        errs.push('För många bokningar för: ' + resource.name);
                                        break;
                                    case 'booked':
                                        errs.push('Denna tid är redan bokad');
                                        break;
                                    case 'interval':
                                        errs.push('Bokningen följer inte boknings intervallen');
                                        break;
                                    case 'toClose':
                                        errs.push('Bokningen är för nära en annna bokning, Den behöver vara direkt brevid eller ' 
                                            + (parseInt(minTimeArr[0]) > 0 ? minTimeArr[0] == '01' ? minTimeArr[0] + ' timme' : minTimeArr[0] + ' timmar' : '')
                                            + (parseInt(minTimeArr[1]) > 0 ? minTimeArr[1] == '01' ? minTimeArr[1] + ' minut' : minTimeArr[1] + ' minuter' : '')
                                            +' efter/före');
                                        break;
                                    default:
                                        errs.push('Okänt fel');
                                }
                                return errs
                            }, []).join(', ')
                        );
                    } else {
                        reject(data.msg ?? JSON.stringify(data.errors));
                    }
                });
            }
        });
    }

    function updateBooking(id, data, resource) {
        return new Promise((resolve, reject) => {
            let isValid = validateBooking(data, resource, true);
            if (parseInt(id) !== id && id < 0) {    
                reject('Boknings id ska vara positivt');
            } else if (!isValid) {
                reject(isValid);
            } else {
                APIService.put('bookings/' + id, data)
                .then((data) => {
                    resolve(data);
                })
                .catch((data) => {
                    if ('errors' in data) {
                        let minTimeArr = resource.bookingTimeMin.split(':');
                        resolve(data.errors.reduce((errs, err) => {
                                switch (err) {
                                    case 'toLong':
                                        errs.push('Bokningen är för lång');
                                        break;
                                    case 'toShort':
                                        errs.push('Bokningen är för kort');
                                        break;
                                    case 'toMany':
                                        errs.push('För många bokningar för: ' + resource.name);
                                        break;
                                    case 'booked':
                                        errs.push('Denna tid är redan bokad');
                                        break;
                                    case 'interval':
                                        errs.push('Bokningen följer inte boknings intervallen');
                                        break;
                                    case 'toClose':
                                        errs.push('Bokningen är för nära en annna bokning, Den behöver vara direkt brevid eller ' 
                                            + (parseInt(minTimeArr[0]) > 0 ? minTimeArr[0] == '01' ? minTimeArr[0] + ' timme' : minTimeArr[0] + ' timmar' : '')
                                            + (parseInt(minTimeArr[1]) > 0 ? minTimeArr[1] == '01' ? minTimeArr[1] + ' minut' : minTimeArr[1] + ' minuter' : '')
                                            +' efter/före');
                                        break;
                                    default:
                                        errs.push('Okänt fel');
                                }
                                return errs
                            }, []).join(', ')
                        );
                    } else {
                        reject(data.msg);
                    }
                });
            }
        });
    }

    function validateBooking(data, resource, isUpdate = false) {
        if (isUpdate) {
            if (!('resourceId' in data && 'dateFrom' in data && 'dateTo' in data)) {
                return 'Resurs id, datum från och datum till behövs';
            }
        }
        if ('dateFrom' in data && !funcs.isValidISO8601WithTimezone(data.dateFrom)) {
            return 'Datum från är inte giltigt';
        }
        if ('dateFrom' in data && !funcs.isValidISO8601WithTimezone(data.dateTo)) {
            return 'Datum till är inte giltigt';
        }
        if (!isUpdate) {
            let dateFromMs = new Date(data.dateFrom).getTime();
            let dateToMs = new Date(data.dateTo).getTime();
            if (dateFromMs > dateToMs) {
                return 'Datum från får inte vara efter datum till';
            }
            let bookingTimeMs = dateToMs - dateFromMs;
            let minTimeMs = funcs.timeToSec(resource.bookingTimeMin) * 1000;
            let maxTimeMs = funcs.timeToSec(resource.bookingTimeMax) * 1000;
            let intervalMs = funcs.timeToSec(resource.bookingInterval) * 1000;
            if (minTimeMs > bookingTimeMs) {
                return 'Bookningen är för kort';
            }
            if (maxTimeMs < bookingTimeMs) {
                return 'Bookningen är för lång';
            }
            if (bookingTimeMs % intervalMs) {
                return 'Bookningen följer inte boknings intervallen';
            }
        }
        return true;
    }

    function removeBooking(id) {
        return new Promise((resolve, reject) => {
            APIService.delete('bookings/' + id)
                .then(() => {
                    resolve('Bokning avbokad');
                })
                .catch((err) => {
                    reject(err.msg);
                });
        });

    }

    return {
        getBookings,
        newBooking,
        updateBooking,
        removeBooking,
        loadedBookings
    };
});
