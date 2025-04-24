<script setup>
const props = defineProps(['modalTitle', 'width']);
const isOpen = defineModel();
</script>

<template>
    <div v-if="isOpen" class="modal-container" :style="props.width ? { width: props.width } : {}">
        <div class="modal-overlay" @click="isOpen = !isOpen">

        </div>
        <div class="modal">
            <div class="title-container">
                <h2>{{ props.modalTitle }}</h2>
                <button class="close-button" @click="isOpen = !isOpen">x</button>
            </div>
            <div class="modal-content">
                <slot />
            </div>
        </div>
    </div>
</template>

<style scoped>
.modal-container {
    position: fixed;
    top: 2rem;
    bottom: 2rem;
    width: 60vh;
    min-width: 500px;
    z-index: 1000;
}

.modal-overlay {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: rgba(123, 123, 123, 0.303);
    z-index: -1;
}

.modal {
    display: flex;
    flex-direction: column;
    background-color: white;
    border-radius: 0.5rem;
    padding: 1rem;
    height: 100%;
    width: 100%;
    box-shadow: 0 2px 5px rgba(87, 87, 87, 0.292);
}

.modal-content {
    flex: 1;
    overflow-y: auto;
}

.title-container {
    display: flex;  
    width: 100%;
    margin-bottom: 1rem;
}

.close-button {
    width: 1.5rem;
    height: 1.5rem;
    margin-left: auto;
}

h2 {
    padding-left: 1.5rem;
    margin-left: auto;
}
</style>