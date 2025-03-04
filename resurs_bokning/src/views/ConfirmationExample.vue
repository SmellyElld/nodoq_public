<script setup>
import { ref } from 'vue';
import ConfirmationDialog from '../components/ConfirmationDialog.vue';

// State to control the visibility of the confirmation dialogs
const showDeleteConfirmation = ref(false);
const showSaveConfirmation = ref(false);

// Functions to show the confirmation dialogs
const openDeleteConfirmation = () => {
  showDeleteConfirmation.value = true;
};

const openSaveConfirmation = () => {
  showSaveConfirmation.value = true;
};

// Handlers for when the user confirms the actions
const handleDeleteConfirm = () => {
  console.log('User confirmed delete action!');
  showDeleteConfirmation.value = false;
  alert('Objekt borttaget!');
};

const handleSaveConfirm = () => {
  console.log('User confirmed save action!');
  showSaveConfirmation.value = false;
  alert('Ändringar sparade!');
};

// Handlers for when the user cancels the actions
const handleDeleteCancel = () => {
  console.log('User canceled delete action');
  showDeleteConfirmation.value = false;
};

const handleSaveCancel = () => {
  console.log('User canceled save action');
  showSaveConfirmation.value = false;
};
</script>

<template>
  <div class="example-container">
    <h1 class="example-title">Bekräftelsedialog Exempel</h1>
    
    <div class="button-container">
      <!-- Delete Button -->
      <button 
        @click="openDeleteConfirmation" 
        class="delete-button"
      >
        Ta bort
      </button>
      
      <!-- Save Button -->
      <button 
        @click="openSaveConfirmation" 
        class="save-button"
      >
        Spara
      </button>
    </div>
    
    <!-- Delete Confirmation Dialog -->
    <ConfirmationDialog
      :is-open="showDeleteConfirmation"
      title="Ta bort objekt"
      message="Är du säker att du vill ta bort detta objekt? Denna åtgärd kan inte ångras."
      confirm-text="Ja, ta bort"
      cancel-text="Avbryt"
      @confirm="handleDeleteConfirm"
      @cancel="handleDeleteCancel"
    />
    
    <!-- Save Confirmation Dialog -->
    <ConfirmationDialog
      :is-open="showSaveConfirmation"
      title="Spara ändringar"
      message="Är du säker att du vill spara ändringarna?"
      confirm-text="Ja, spara"
      cancel-text="Avbryt"
      confirm-button-class="success-button"
      @confirm="handleSaveConfirm"
      @cancel="handleSaveCancel"
    />
  </div>
</template>

<style scoped>
.example-container {
  max-width: 28rem;
  margin: 0 auto;
  padding: 1.5rem;
  background-color: white;
  border-radius: 0.5rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.example-title {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.button-container {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.delete-button {
  padding: 0.5rem 1rem;
  background-color: #ef4444;
  color: white;
  border-radius: 0.25rem;
  border: none;
  cursor: pointer;
}

.delete-button:hover {
  background-color: #dc2626;
}

.save-button {
  padding: 0.5rem 1rem;
  background-color: #22c55e;
  color: white;
  border-radius: 0.25rem;
  border: none;
  cursor: pointer;
}

.save-button:hover {
  background-color: #16a34a;
}
</style>