<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useUserStore } from '@/stores/userStore';
import { useResourcesStore } from '@/stores/resourcesStore'; // Lägg till denna import

const props = defineProps({
  userId: {
    type: Number,
    required: true
  },
  hidePrintButton: {
    type: Boolean,
    default: false
  },
  isAdmin: {
    type: Boolean,
    default: false
  }
});

const bookingsStore = useBookingsStore();
const userStore = useUserStore();
const resourcesStore = useResourcesStore(); // Lägg till resourcesStore

const invoiceItems = ref([]);
let resources;
const selectedUser = ref(null);
const selectedYear = ref(new Date().getFullYear());
const selectedMonth = ref(new Date().getMonth() + 1); // Standard är nuvarande månad

// Hjälpfunktion för att formatera datum som ISO 8601 med tidszon
const formatISOWithTimezone = (date) => {
  const pad = (num) => String(num).padStart(2, '0');
  const year = date.getFullYear();
  const month = pad(date.getMonth() + 1);
  const day = pad(date.getDate());
  const hours = pad(date.getHours());
  const minutes = pad(date.getMinutes());
  const seconds = pad(date.getSeconds());
  const offset = -date.getTimezoneOffset();
  const sign = offset >= 0 ? '+' : '-';
  const offsetHours = pad(Math.floor(Math.abs(offset) / 60));
  const offsetMinutes = pad(Math.abs(offset) % 60);
  return `${year}-${month}-${day}T${hours}:${minutes}:${seconds}${sign}${offsetHours}:${offsetMinutes}`;
};

// Hämta användar- och bokningsdata
onMounted(async () => {
  try {
    selectedUser.value = await userStore.getUsers(props.userId);
    resources = await resourcesStore.getResources(); // Hämta alla resurser först

    // Beräkna start- och slutdatum för den valda månaden
    const startDate = new Date(selectedYear.value, selectedMonth.value - 1, 1);
    const endDate = new Date(selectedYear.value, selectedMonth.value, 0);

    // Formatera datum för API-anrop
    const startDateStr = formatISOWithTimezone(startDate);
    const endDateStr = formatISOWithTimezone(endDate);

    // Hämta alla bokningar för den valda perioden
    const bookings = await bookingsStore.getBookings('', startDateStr, endDateStr, '', props.userId);
    
    // Mappa bokningar med resursnamn från resources
    invoiceItems.value = bookings.map(booking => {
      const resource = resources.find(r => r.id === booking.resourceId);
      return {
        resourceId: resource.id,
        resource: resource ? resource.name : 'Okänd resurs',
        pricePerHour: booking.price,
        hours: (new Date(booking.dateTo) - new Date(booking.dateFrom)) / (1000 * 60 * 60),
        total: booking.price * ((new Date(booking.dateTo) - new Date(booking.dateFrom)) / (1000 * 60 * 60)),
        dateFrom: booking.dateFrom,
        dateTo: booking.dateTo
      };
    });
  } catch (error) {
    console.error('Fel vid hämtning av data:', error);
  }
});

// Uppdatera bokningar när år eller månad ändras
watch([selectedYear, selectedMonth], async ([newYear, newMonth]) => {
  try {
    resources = await resourcesStore.getResources(); // Hämta resurser igen vid uppdatering
    const startDate = new Date(newYear, newMonth - 1, 1);
    const endDate = new Date(newYear, newMonth, 0);
    
    const startDateStr = formatISOWithTimezone(startDate);
    const endDateStr = formatISOWithTimezone(endDate);

    const bookings = await bookingsStore.getBookings('', startDateStr, endDateStr, '', props.userId);
    
    invoiceItems.value = bookings.map(booking => {
      const resource = resources.find(r => r.id === booking.resourceId);
      return {
        resourceId: resource.id,
        resource: resource ? resource.name : 'Okänd resurs',
        pricePerHour: booking.price,
        hours: (new Date(booking.dateTo) - new Date(booking.dateFrom)) / (1000 * 60 * 60),
        total: booking.price * ((new Date(booking.dateTo) - new Date(booking.dateFrom)) / (1000 * 60 * 60)),
        dateFrom: booking.dateFrom,
        dateTo: booking.dateTo
      };
    });
  } catch (error) {
    console.error('Fel vid uppdatering av bokningar:', error);
  }
});

// Filtrera fakturaposter baserat på vald månad och år
const filteredInvoiceItems = computed(() => {
  const filteredInvoiceItems = invoiceItems.value.filter(item => {
    const bookingDate = new Date(item.dateFrom);
    return (
      bookingDate.getMonth() + 1 === selectedMonth.value &&
      bookingDate.getFullYear() === selectedYear.value
    );
  }).sort((a, b) => {
    if (a.resourceId != b.resourceId) return a.resourceId - b.resourceId;
    return a.pricePerHour - b.pricePerHour;
  });

  //combine invoice items if they have the same resource id and the same price per hour
  return filteredInvoiceItems.reduce((arr, booking) => {
    if (arr.length > 0 && arr[arr.length - 1].resourceId == booking.resourceId && arr[arr.length - 1].pricePerHour == booking.pricePerHour) {
        arr[arr.length - 1] = {
          ...arr[arr.length - 1],
          total: booking.total + arr[arr.length - 1].total,
          hours: booking.hours + arr[arr.length - 1].hours
        }
    } else {
      arr.push(booking);
    }
    return arr;
  }, []);
});

// Beräkna totalsumma
const totalSum = computed(() => {
  return filteredInvoiceItems.value.reduce((sum, item) => sum + item.total, 0);
});

// Skriv ut fakturan
const printInvoice = () => {
  const printWindow = window.open('', '_blank');
  const printContent = `
  <html>
    <head>
      <title>Faktura</title>
      <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        tfoot td { font-weight: bold; }
      </style>
    </head>
    <body>
      <h1>Faktura</h1>
      <p><strong>År:</strong> ${selectedYear.value}</p>
      <p><strong>Månad:</strong> ${new Date(0, selectedMonth.value - 1).toLocaleString('sv-SE', { month: 'long' })}</p>
      <table>
        <thead>
          <tr>
            <th>Resurs</th>
            <th>A-pris (€/h)</th>
            <th>Timmar</th>
            <th>Summa (€)</th>
          </tr>
        </thead>
        <tbody>
          ${filteredInvoiceItems.value.map(item => `
            <tr>
              <td>${item.resource}</td>
              <td>${item.pricePerHour}€</td>
              <td>${item.hours.toFixed(2)}h</td>
              <td>${item.total.toFixed(2)}€</td>
            </tr>
          `).join('')}
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3">Total summa:</td>
            <td>${totalSum.value.toFixed(2)}€</td>
          </tr>
        </tfoot>
      </table>
    </body>
  </html>
  `;
  const domParser = new DOMParser();
  const doc = domParser.parseFromString(printContent, 'text/html');
  printWindow.document.open();
  printWindow.document.appendChild(doc.firstChild);
  printWindow.document.close();
  printWindow.print();
};

// Genererar månader för dropdown
const months = computed(() => {
  return Array.from({ length: 12 }, (_, i) => ({
    value: i + 1,
    label: new Date(0, i).toLocaleString('sv-SE', { month: 'long' })
  }));
});
</script>

<template>
  <div class="invoice-container">
    <div class="invoice-header" v-if="isAdmin">
      <p><strong>Kund:</strong> {{ selectedUser?.firstname }} {{ selectedUser?.lastname }}</p>
      <p><strong>E-post:</strong> {{ selectedUser?.email }}</p>
      <p><strong>Datum:</strong> {{ new Date().toLocaleDateString('sv-SE') }}</p>
    </div>

    <!-- Årsväljare med pilar -->
    <div class="year-selector">
      <button class="year-button" @click="selectedYear--">&lt;</button>
      <span class="year-display">{{ selectedYear }}</span>
      <button class="year-button" @click="selectedYear++">&gt;</button>
    </div>

    <!-- Månadsväljare som en rad -->
    <div class="month-row">
      <button 
        v-for="month in months" 
        :key="month.value" 
        class="month-button" 
        :class="{ active: month.value === selectedMonth }"
        @click="selectedMonth = month.value"
      >
        {{ month.label }}
      </button>
    </div>

    <!-- Bokningar -->
    <div class="invoice-scrollable">
      <table class="invoice-table">
        <thead>
          <tr>
            <th>(ID) Resurs</th>
            <th>A-pris (€/h)</th>
            <th>Timmar</th>
            <th>Summa (€)</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in filteredInvoiceItems" :key="item.resource">
            <td>({{ item.resourceId }}) {{ item.resource }}</td>
            <td>{{ item.pricePerHour }}€</td>
            <td>{{ item.hours.toFixed(2) }}h</td>
            <td>{{ item.total.toFixed(2) }}€</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3"><strong>Total summa:</strong></td>
            <td><strong>{{ totalSum.toFixed(2) }}€</strong></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="invoice-actions" v-if="!props.hidePrintButton">
      <button @click="printInvoice" class="print-button">Skriv ut faktura</button>
    </div>
  </div>
</template>

<style scoped>
.invoice-container {
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  background: #ffffff;
  border-radius: 12px;
}

.invoice-header {
  display: flex;
  justify-content: space-between;
  text-align: center;
  margin-bottom: 0.5rem;
}

.invoice-header p {
  text-align: left;
  font-size: 1rem;
  color: #555;
  margin: 5px 0;
}

.year-selector {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 0.5rem;
}

.year-button {
  padding: 8px 12px;
  font-size: 1rem;
  font-weight: bold;
  border: 1px solid #ccc;
  border-radius: 6px;
  background-color: #f9f9f9;
  color: #333;
  cursor: pointer;
}

.year-button:hover {
  background-color: #e0e0e0;
}

.year-display {
  font-size: 1.2rem;
  font-weight: bold;
  margin: 0 10px;
  color: #333;
}

.month-row {
  display: flex;
  gap: 10px;
  overflow-x: auto;
  white-space: nowrap;
  padding: 0 20px 10px; /* Lägg till padding i början och slutet */
  margin-bottom: 30px;
  justify-content: flex-start; /* Justera till vänster */
}

.month-button {
  padding: 8px 15px;
  font-size: 0.9rem;
  font-weight: bold;
  border: 1px solid #ccc;
  border-radius: 6px;
  background-color: #f9f9f9;
  color: #333;
  cursor: pointer;
  flex-shrink: 0;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Lägg till skugga */
}

.month-button.active {
  background-color: var(--color-secondary-dark);
  color: white;
  border-color: var(--color-secondary-dark);
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2); /* Starkare skugga för aktiv månad */
}

.month-button:hover {
  background-color: #e0e0e0;
}

.month-button.active:hover {
  background-color: var(--color-secondary-light);
}

.month-row::-webkit-scrollbar {
  height: 8px;
}

.month-row::-webkit-scrollbar-thumb {
  background-color: #ccc;
  border-radius: 4px;
}

.month-row::-webkit-scrollbar-track {
  background-color: #f9f9f9;
}

.invoice-scrollable {
  flex: 1;
  overflow-y: auto;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px;
  margin-bottom: 10px;
}

.invoice-table {
  width: 100%;
  border-collapse: collapse;
  background-color: #ffffff; /* Bakgrundsfärg för tabellen */
  border-radius: 8px; /* Rundade hörn */
  overflow: hidden; /* För att hantera rundade hörn */
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Lägg till skugga */
}

.invoice-table th, .invoice-table td {
  padding: 15px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

.invoice-table th {
  background-color: #f5f5f5;
  font-size: 1rem;
  font-weight: bold;
  color: #333;
  text-transform: uppercase; /* Gör texten versaler */
}

.invoice-table td {
  font-size: 0.95rem;
  color: #555;
}

.invoice-table tr:nth-child(even) {
  background-color: #f9f9f9; /* Randig bakgrund för rader */
}

.invoice-table tr:hover {
  background-color: #f1f1f1; /* Hover-effekt för rader */
}

.invoice-table tfoot td {
  font-weight: bold;
  font-size: 1rem;
  color: #333;
  background-color: #f5f5f5; /* Bakgrundsfärg för foten */
}

.invoice-table tfoot td:first-child {
  text-align: right; /* Justera texten till höger för första cellen i foten */
}

.invoice-table tr {
  height: 50px; 
}

.invoice-table td, .invoice-table th {
  padding: 12px 15px; /* Justerad padding för kompaktare utseende */
  height: 20px; /* Fast höjd för cellerna */
  line-height: 1.2; /* Mindre radavstånd */
}

.invoice-actions {
  text-align: center;
}

.print-button {
  padding: 12px 25px;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
}
</style>
