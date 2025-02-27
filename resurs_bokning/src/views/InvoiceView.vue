<script setup>
import { ref, computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

// Dummydata för fakturaposter för olika användare
const allInvoiceItems = ref([
  { userId: '1', name: 'Bastu', date: '20/3/2025', time: '20:30 - 20:45', cost: 25, quantity: 2 },
  { userId: '1', name: 'Laddare', date: '21/3/2025', time: '18:00 - 18:30', cost: 15, quantity: 1 },
  { userId: '2', name: 'Tvättstuga', date: '22/3/2025', time: '10:00 - 11:00', cost: 30, quantity: 1 },
  { userId: '2', name: 'Bastu', date: '23/3/2025', time: '20:30 - 20:45', cost: 25, quantity: 2 },
  { userId: '3', name: 'Bastu', date: '24/3/2025', time: '20:30 - 20:45', cost: 25, quantity: 2 },
  { userId: '3', name: 'Laddare', date: '25/3/2025', time: '18:00 - 18:30', cost: 15, quantity: 1 }
]);

// Hämta användarens ID från URL-parametrarna
const userId = route.params.id;

// Filtrera fakturaposter baserat på användarens ID
const invoiceItems = computed(() => {
  return allInvoiceItems.value.filter(item => item.userId === userId);
});

const calculateTotal = () => {
  return invoiceItems.value.reduce((total, item) => total + (item.cost * item.quantity), 0);
};
</script>

<template>
  <div class="invoice-container">
    <div class="header">
      <h2>Faktura</h2>
    </div>

    <div class="invoice-item" v-for="(item, index) in invoiceItems" :key="index">
      <div class="item-details">
        <span class="item-name">{{ item.name }}</span>
        <span class="item-date">{{ item.date }}</span>
        <span class="item-time">{{ item.time }}</span>
        <span class="item-cost">{{ item.cost }} € * {{ item.quantity }}</span>
      </div>
    </div>
    
    <div class="invoice-total">
      <span>Total:</span>
      <span>{{ calculateTotal() }} €</span>
    </div>
  </div>
</template>

<style scoped>
.invoice-container {
  max-width: 400px;
  margin: 20px auto;
  padding: 15px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  font-family: Arial, sans-serif;
}

.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 15px;
}

.menu-button {
  padding: 6px 12px;
  background: #eee;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
}

h2 {
  font-size: 18px;
  font-weight: bold;
  color: #333;
}

.invoice-item {
  display: flex;
  flex-direction: column;
  padding: 10px;
  border-bottom: 1px solid #ccc;
}

.item-details {
  display: flex;
  justify-content: space-between;
  margin-bottom: 5px;
}

.item-name, .item-date, .item-time, .item-cost {
  font-size: 14px;
  color: #333;
}

.invoice-total {
  display: flex;
  justify-content: space-between;
  padding: 12px;
  font-weight: bold;
  background-color: #f9f9f9;
  border-radius: 4px;
  margin-top: 20px;
}

.invoice-total span {
  color: #333;
}
</style>