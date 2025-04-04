<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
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

const yearDropdownOpen = ref(false);
const monthDropdownOpen = ref(false);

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
      dateFrom: booking.dateFrom, // Ensure dateFrom is included
      dateTo: booking.dateTo // Ensure dateTo is included
    }));
  } catch (error) {
    console.error('Error fetching data:', error);
  }
});

// Filter invoice items based on selected month and year
const filteredInvoiceItems = computed(() => {
  return invoiceItems.value.filter(item => {
    const bookingDate = new Date(item.dateFrom); // Use dateFrom for filtering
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
  window.print();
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

// Toggle dropdowns
const toggleYearDropdown = () => {
  yearDropdownOpen.value = !yearDropdownOpen.value;
  monthDropdownOpen.value = false; // Close the other dropdown
};

const toggleMonthDropdown = () => {
  monthDropdownOpen.value = !monthDropdownOpen.value;
  yearDropdownOpen.value = false; // Close the other dropdown
};
</script>

<template>
  <div class="invoice-container">
    <div class="invoice-header">
      <h1>Faktura</h1>
      <p><strong>Kund:</strong> {{ selectedUser?.firstname }} {{ selectedUser?.lastname }}</p>
      <p><strong>E-post:</strong> {{ selectedUser?.email }}</p>
      <p><strong>Datum:</strong> {{ new Date().toLocaleDateString('sv-SE') }}</p>
    </div>

    <div class="invoice-filters">
      <div class="custom-dropdown">
        <label for="year">År:</label>
        <button class="dropdown-button" @click="toggleYearDropdown">
          {{ selectedYear }}
        </button>
        <ul v-if="yearDropdownOpen" class="dropdown-menu">
          <li v-for="year in years" :key="year" @click="selectedYear = year; yearDropdownOpen = false">
            {{ year }}
          </li>
        </ul>
      </div>

      <div class="custom-dropdown">
        <label for="month">Månad:</label>
        <button class="dropdown-button" @click="toggleMonthDropdown">
          {{ months.find(month => month.value === selectedMonth)?.label }}
        </button>
        <ul v-if="monthDropdownOpen" class="dropdown-menu">
          <li v-for="month in months" :key="month.value" @click="selectedMonth = month.value; monthDropdownOpen = false">
            {{ month.label }}
          </li>
        </ul>
      </div>
    </div>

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

    <div class="invoice-actions" v-if="!props.hidePrintButton">
      <button @click="printInvoice" class="print-button">Skriv ut faktura</button>
    </div>
  </div>
</template>

<style scoped>
.invoice-container {
  max-width: 800px;
  margin: auto;
  padding: 20px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
}

.invoice-header {
  text-align: center;
  margin-bottom: 20px;
}

.invoice-header h1 {
  font-size: 2rem;
  margin-bottom: 10px;
}

.invoice-filters {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20px;
}

.custom-dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-button {
  background-color: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
}

.dropdown-button:hover {
  background-color: #0056b3;
}

.dropdown-menu {
  position: absolute;
  background-color: white;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  border-radius: 4px;
  margin-top: 5px;
  z-index: 1000;
  list-style: none;
  padding: 0;
  width: 100%;
}

.dropdown-menu li {
  padding: 10px;
  cursor: pointer;
}

.dropdown-menu li:hover {
  background-color: #f1f1f1;
}

.invoice-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

.invoice-table th, .invoice-table td {
  padding: 10px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

.invoice-table th {
  background-color: #f5f5f5;
}

.invoice-table tfoot td {
  font-weight: bold;
}

.invoice-actions {
  text-align: center;
}

.print-button {
  padding: 10px 20px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
}

.print-button:hover {
  background-color: #0056b3;
}
</style>
