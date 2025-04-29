<script setup>
import InvoiceComponent from '@/components/InvoiceComponent.vue';
import { useUserStore } from '@/stores/userStore';

const user = useUserStore().getCurrentUser();
</script>
<template>
    <div class="invoice-component">
        <h2>Faktura</h2>
        <InvoiceComponent :is-admin="false" :hide-print-button="true" :user-id="user.id"/>
    </div>
</template>

<style>
.invoice-component{
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 1rem;
    padding-left: 1rem;
    padding-right: 1rem;
    max-width: 600px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
}
h2 {
    margin-bottom: 1rem;
}

@media (max-width: 600px) {
    .invoice-component {
        padding-left: 0;
        padding-right: 0;
    }
}
</style>