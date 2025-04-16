import { defineStore } from 'pinia';

export const useFunctionsStore = defineStore('functions', () => {

    function isValidISO8601WithTimezone(dateString) {
        const date = new Date(dateString);
        return !isNaN(date.getTime()) && dateString.includes("+");      
    }

    function isValidTime(time) {
        const regex = /^\d+:(?:[0-5]\d):(?:[0-5]\d)$/;
        return regex.test(time);
    }

    function timeToSec(time) {
        let timeArr = time.split(':');
        return Number(timeArr[0])*3600 + Number(timeArr[1]*60) + Number(timeArr[2]);
    }

    function validateEmail(email) {
        const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return regex.test(email);
    }

    /**
     * 
     * @param {string} intervalStart 
     * @param {string} intervalEnd 
     * @param {string} dateStart 
     * @param {string} dateEnd 
     * @return {bool} returns true if date is between, false otherwise
     */
    function isDateBetween(intervalStart, intervalEnd, dateStart, dateEnd) {
        const iFrom = new Date(intervalStart).getTime();
        const iTo = new Date(intervalEnd).getTime();
        const dFrom = new Date(dateStart).getTime();
        const dTo = new Date(dateEnd).getTime();

        //Validate dateStart and dateEnd
        if (dFrom > dTo) {
            console.error('dateStart must be before dateEnd');
        }

        return iFrom <= dFrom && iTo <= dTo;
    }


    function hexToHCL(hex) {
        hex = hex.replace(/^#/, "");
    
        // Convert 3-digit hex to 6-digit
        if (hex.length === 3) {
            hex = hex.split("").map(x => x + x).join("");
        }
    
        // Convert HEX to RGB (0-255)
        let r = parseInt(hex.substring(0, 2), 16) / 255;
        let g = parseInt(hex.substring(2, 4), 16) / 255;
        let b = parseInt(hex.substring(4, 6), 16) / 255;
    
        // Convert RGB to XYZ
        const rgbToXyz = (c) => (c > 0.04045) ? Math.pow((c + 0.055) / 1.055, 2.4) : c / 12.92;
    
        r = rgbToXyz(r);
        g = rgbToXyz(g);
        b = rgbToXyz(b);
    
        let x = (r * 0.4124564 + g * 0.3575761 + b * 0.1804375) * 100;
        let y = (r * 0.2126729 + g * 0.7151522 + b * 0.0721750) * 100;
        let z = (r * 0.0193339 + g * 0.1191920 + b * 0.9503041) * 100;
    
        // Convert XYZ to LAB
        const xyzToLab = (value) => (value > 0.008856) ? Math.pow(value, 1/3) : (7.787 * value) + (16 / 116);
    
        let refX = 95.047, refY = 100.000, refZ = 108.883;
        let l = (116 * xyzToLab(y / refY)) - 16;
        let a = 500 * (xyzToLab(x / refX) - xyzToLab(y / refY));
        let b2 = 200 * (xyzToLab(y / refY) - xyzToLab(z / refZ));
    
        // Convert LAB to HCL
        let h = Math.atan2(b2, a) * (180 / Math.PI);
        if (h < 0) h += 360; // Ensure hue is positive
        let c = Math.sqrt(a * a + b2 * b2); // Chroma
    
        return { h, c, l };
    }

    /**
     * Convert date to iso8601 stirng with timezone
     * @param {Date} date 
     * @returns 
     */
    function getIso8601(date) {        
        // Get date components
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        
        // Get time components
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const seconds = String(date.getSeconds()).padStart(2, '0');
        
        // Get timezone offset in minutes
        const offsetMinutes = date.getTimezoneOffset();
        const offsetHours = Math.abs(Math.floor(offsetMinutes / 60));
        const offsetMin = Math.abs(offsetMinutes % 60);
        
        // Format timezone offset
        const sign = offsetMinutes > 0 ? "-" : "+";
        const timezone = `${sign}${String(offsetHours).padStart(2, '0')}:${String(offsetMin).padStart(2, '0')}`;
        
        return `${year}-${month}-${day}T${hours}:${minutes}:${seconds}${timezone}`;
    }

    return {
        isDateBetween,
        isValidISO8601WithTimezone,
        isValidTime,
        timeToSec,
        validateEmail,
        getIso8601,
        hexToHCL
    };
});