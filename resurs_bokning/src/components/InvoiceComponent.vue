<script setup>
import { ref, computed, onMounted } from 'vue';
import { useBookingsStore } from '@/stores/bookingsStore';
import { useUserStore } from '@/stores/userStore';

const props = defineProps({
  userId: {
    type: Number,
    required: true
  },
  hidePrintButton: {
    type: Boolean,
    default: false
  }
});

const bookingsStore = useBookingsStore();
const userStore = useUserStore();

const invoiceItems = ref([]);
const selectedUser = ref(null);
const selectedYear = ref(new Date().getFullYear());
const selectedMonth = ref(new Date().getMonth() + 1); // Default to current month

// Helper function to format dates as ISO 8601 with time zone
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

// Fetch user and bookings data
onMounted(async () => {
  try {
    selectedUser.value = await userStore.getUsers(props.userId);

    const currentDate = new Date();
    const startOfMonth = formatISOWithTimezone(new Date(currentDate.getFullYear(), currentDate.getMonth(), 1));
    const startOfLastMonth = formatISOWithTimezone(new Date(currentDate.getFullYear(), currentDate.getMonth() - 1, 1));
    const endOfLastMonth = formatISOWithTimezone(new Date(currentDate.getFullYear(), currentDate.getMonth(), 0));

    const bookings = await bookingsStore.getBookings('', startOfLastMonth, endOfLastMonth, '', props.userId);
    invoiceItems.value = bookings.map(booking => ({
      resource: booking.resourceName,
      pricePerHour: booking.price,
      hours: (new Date(booking.dateTo) - new Date(booking.dateFrom)) / (1000 * 60 * 60),
      total: booking.price * ((new Date(booking.dateTo) - new Date(booking.dateFrom)) / (1000 * 60 * 60)),
      dateFrom: booking.dateFrom,
      dateTo: booking.dateTo
    }));
  } catch (error) {
    console.error('Error fetching data:', error);
  }
});

// Filter invoice items based on selected month and year
const filteredInvoiceItems = computed(() => {
  return invoiceItems.value.filter(item => {
    const bookingDate = new Date(item.dateFrom);
    return (
      bookingDate.getMonth() + 1 === selectedMonth.value &&
      bookingDate.getFullYear() === selectedYear.value
    );
  });
});

// Calculate total sum
const totalSum = computed(() => {
  return filteredInvoiceItems.value.reduce((sum, item) => sum + item.total, 0);
});

// Print the invoice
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
  printWindow.document.write(printContent);
  printWindow.document.close();
  printWindow.print();
};

// Generate years for the dropdown
const years = computed(() => {
  const currentYear = new Date().getFullYear();
  return [currentYear, currentYear - 1];
});

// Generate months for the dropdown
const months = computed(() => {
  return Array.from({ length: 12 }, (_, i) => ({
    value: i + 1,
    label: new Date(0, i).toLocaleString('sv-SE', { month: 'long' })
  }));
});
</script>

<template>
  <div class="invoice-container">
    <div class="invoice-header">
      <h1>Faktura</h1>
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

    <!-- Bokningar med scroll -->
    <div class="invoice-scrollable">
      <table class="invoice-table">
        <thead>
          <tr>
            <th>Resurs</th>
            <th>A-pris (€/h)</th>
            <th>Timmar</th>
            <th>Summa (€)</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in filteredInvoiceItems" :key="item.resource">
            <td>{{ item.resource }}</td>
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
  max-width: 900px;
  margin: 40px auto;
  padding: 30px;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
  font-family: 'Roboto', Arial, sans-serif;
}

.invoice-header {
  text-align: center;
  margin-bottom: 30px;
}

.invoice-header h1 {
  font-size: 2.5rem;
  font-weight: bold;
  color: #333;
  margin-bottom: 10px;
}

.invoice-header p {
  font-size: 1rem;
  color: #555;
  margin: 5px 0;
}

.year-selector {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 20px;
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
  transition: all 0.3s ease;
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
  transition: all 0.3s ease;
  flex-shrink: 0;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Lägg till skugga */
}

.month-button.active {
  background-color: #007bff;
  color: white;
  border-color: #007bff;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2); /* Starkare skugga för aktiv månad */
}

.month-button:hover {
  background-color: #e0e0e0;
  color: #000;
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
  max-height: 400px;
  overflow-y: auto;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px;
}

.invoice-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 30px;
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
}

.invoice-table td {
  font-size: 0.95rem;
  color: #555;
}

.invoice-table tfoot td {
  font-weight: bold;
  font-size: 1rem;
  color: #333;
}

.invoice-actions {
  text-align: center;
}

.print-button {
  padding: 12px 25px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.print-button:hover {
  background-color: #0056b3;
}
</style>
