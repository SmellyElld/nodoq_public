import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useInvoiceStore = defineStore('invoice', () => {
  const allInvoiceItems = ref([
    { userId: '1', name: 'Bastu', date: '20/3/2025', time: '20:30 - 20:45', cost: 25, quantity: 2 },
    { userId: '1', name: 'Laddare', date: '21/3/2025', time: '18:00 - 18:30', cost: 15, quantity: 1 },
    { userId: '2', name: 'Tvättstuga', date: '22/3/2025', time: '10:00 - 11:00', cost: 30, quantity: 1 },
    { userId: '2', name: 'Bastu', date: '23/3/2025', time: '20:30 - 20:45', cost: 25, quantity: 2 },
    { userId: '3', name: 'Bastu', date: '24/3/2025', time: '20:30 - 20:45', cost: 25, quantity: 2 },
    { userId: '3', name: 'Laddare', date: '25/3/2025', time: '18:00 - 18:30', cost: 15, quantity: 1 }
  ]);

  const getInvoiceItemsByUserId = (userId) => {
    return computed(() => {
      return allInvoiceItems.value.filter(item => item.userId === userId);
    });
  };

  const calculateTotal = (invoiceItems) => {
    return computed(() => {
      return invoiceItems.value.reduce((total, item) => total + (item.cost * item.quantity), 0);
    });
  };

  return {
    allInvoiceItems,
    getInvoiceItemsByUserId,
    calculateTotal
  };
});