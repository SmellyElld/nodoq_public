<script setup>
import { ref, computed } from 'vue';
import { useRoute } from 'vue-router';

// Hämta användarens ID från URL:en
const route = useRoute();
const userId = route.params.id;

// Dummy-data för faktura
const invoiceItems = ref([
  { resource: "Bastu", pricePerHour: 55, hours: 5, total: 275, userId: 1 },
  { resource: "Tvättstuga", pricePerHour: 25, hours: 10, total: 250, userId: 2 },
  { resource: "Laddare", pricePerHour: 105, hours: 20, total: 2100, userId: 2 },
]);

// Filtrera fakturaposter baserat på användarens ID
const userInvoiceItems = computed(() => {
  return invoiceItems.value.filter(item => item.userId === parseInt(userId));
});

// Beräkna total summa
const totalSum = computed(() => {
  return userInvoiceItems.value.reduce((sum, item) => sum + item.total, 0);
});

// Bekräftelse-ruta för nollställning
const showConfirmation = ref(false);

// Funktion för att nollställa fakturan
const resetInvoice = () => {
  invoiceItems.value = invoiceItems.value.filter(item => item.userId !== parseInt(userId));
  showConfirmation.value = false;
};
</script>

<template>
  <div class="invoice-admin">
    <div class="header">
      <h1>Faktura</h1>
    </div>

    <div class="invoice-details">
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
          <tr v-for="item in userInvoiceItems" :key="item.resource">
            <td>{{ item.resource }}</td>
            <td>{{ item.pricePerHour }}€</td>
            <td>{{ item.hours }}h</td>
            <td>{{ item.total }}€</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3"><strong>Total summa:</strong></td>
            <td><strong>{{ totalSum }}€</strong></td>
          </tr>
        </tfoot>
      </table>

      <div class="actions">
        <button class="download-button">Ladda ned PDF</button>
        <button class="reset-button" @click="showConfirmation = true">Nollställ</button>
      </div>
    </div>

    <!-- Bekräftelse-ruta för nollställning -->
    <div v-if="showConfirmation" class="confirmation-overlay">
      <div class="confirmation-box">
        <h3>Är du helt säker?</h3>
        <p>Vill du verkligen nollställa fakturan?</p>
        <div class="confirmation-buttons">
          <button class="confirm-button" @click="resetInvoice">Ja</button>
          <button class="cancel-button" @click="showConfirmation = false">Nej</button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.invoice-admin {
  max-width: 800px;
  margin: auto;
  padding: 20px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
}

.header {
  margin-bottom: 20px;
  text-align: center;
}

.invoice-details {
  margin-bottom: 20px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

th, td {
  padding: 10px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  background-color: #f5f5f5;
}

tfoot td {
  font-weight: bold;
}

.actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.download-button, .reset-button {
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
}

.download-button {
  background-color: #4CAF50;
  color: white;
}

.download-button:hover {
  background-color: #45a049;
}

.reset-button {
  background-color: #ff4444;
  color: white;
}

.reset-button:hover {
  background-color: #cc0000;
}

.confirmation-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
}

.confirmation-box {
  background: white;
  padding: 20px;
  border-radius: 8px;
  text-align: center;
  width: 300px;
}

.confirmation-buttons {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-top: 20px;
}

.confirm-button, .cancel-button {
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
}

.confirm-button {
  background-color: #4CAF50;
  color: white;
}

.confirm-button:hover {
  background-color: #45a049;
}

.cancel-button {
  background-color: #ff4444;
  color: white;
}

.cancel-button:hover {
  background-color: #cc0000;
}
</style>