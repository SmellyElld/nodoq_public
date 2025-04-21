<script setup>
// Define props for the component
defineProps({
  isOpen: {
    type: Boolean,
    required: true
  },
  title: {
    type: String,
    default: 'Bekräfta'
  },
  message: {
    type: String,
    default: 'Är du säker att du vill fortsätta?'
  },
  confirmText: {
    type: String,
    default: 'Ja'
  },
  cancelText: {
    type: String,
    default: 'Avbryt'
  },
  confirmButtonClass: {
    type: String,
    default: 'danger-button'
  }
});

// Define emits for the component
const emit = defineEmits(['confirm', 'cancel']);

const handleConfirm = () => {
  emit('confirm');
};

const handleCancel = () => {
  emit('cancel');
};
</script>

<template>
  <div v-if="isOpen" class="modal-overlay">
    <!-- Backdrop -->
    <div class="modal-backdrop"></div>
    
    <!-- Dialog -->
    <div class="modal-container">
      <div class="modal-content">
        <div class="modal-header">
          <div class="warning-icon">
            <!-- Warning icon -->
            <svg class="icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
          </div>
          <div class="modal-title-container">
            <h3 class="modal-title">{{ title }}</h3>
            <div class="modal-message-container">
              <p class="modal-message">{{ message }}</p>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button 
            type="button" 
            :class="['confirm-button', confirmButtonClass]"
            @click="handleConfirm"
          >
            {{ confirmText }}
          </button>
          <button 
            type="button" 
            class="cancel-button"
            @click="handleCancel"
          >
            {{ cancelText }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 3000;
  overflow-y: auto;
}

.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  transition: opacity 0.3s ease;
}

.modal-container {
  display: flex;
  min-height: 100%;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  text-align: center;
  z-index: 3000;
}

.modal-content {
  position: relative;
  background-color: white;
  border-radius: 0.5rem;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 32rem;
  margin: 2rem auto;
  text-align: left;
  transition: all 0.3s ease;
}

.modal-header {
  background-color: white;
  padding: 1.25rem;
  display: flex;
  align-items: flex-start;
}

.warning-icon {
  margin: 0 auto;
  display: flex;
  height: 3rem;
  width: 3rem;
  flex-shrink: 0;
  align-items: center;
  justify-content: center;
  border-radius: 9999px;
  background-color: #fee2e2;
  margin-right: 1rem;
}

@media (min-width: 640px) {
  .warning-icon {
    margin: 0;
    height: 2.5rem;
    width: 2.5rem;
  }
}

.icon {
  height: 1.5rem;
  width: 1.5rem;
  color: #dc2626;
}

.modal-title-container {
  margin-top: 0.75rem;
  text-align: center;
}

@media (min-width: 640px) {
  .modal-title-container {
    margin-left: 1rem;
    margin-top: 0;
    text-align: left;
  }
}

.modal-title {
  font-size: 1.125rem;
  font-weight: 500;
  line-height: 1.5;
  color: #111827;
}

.modal-message-container {
  margin-top: 0.5rem;
}

.modal-message {
  font-size: 0.875rem;
  color: #6b7280;
}

.modal-footer {
  background-color: #f9fafb;
  padding: 0.75rem 1rem;
  display: flex;
  flex-direction: column;
}

@media (min-width: 640px) {
  .modal-footer {
    flex-direction: row-reverse;
    padding: 0.75rem 1.5rem;
  }
}

.confirm-button {
  display: inline-flex;
  width: 100%;
  justify-content: center;
  border-radius: 0.375rem;
  padding: 0.5rem 0.75rem;
  font-size: 0.875rem;
  font-weight: 600;
  color: white;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
  cursor: pointer;
  border: none;
}

.danger-button {
  background-color: #ef4444;
}

.danger-button:hover {
  background-color: #dc2626;
}

.warning-button {
  background-color: rgb(255, 166, 0);
}
.warning-button:hover {
  background-color: rgb(231, 150, 0);
}

.success-button {
  background-color: #22c55e;
}

.success-button:hover {
  background-color: #16a34a;
}

@media (min-width: 640px) {
  .confirm-button {
    width: auto;
    margin-left: 0.75rem;
  }
}

.cancel-button {
  margin-top: 0.75rem;
  display: inline-flex;
  width: 100%;
  justify-content: center;
  border-radius: 0.375rem;
  background-color: white;
  padding: 0.5rem 0.75rem;
  font-size: 0.875rem;
  font-weight: 600;
  color: #111827;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
  border: 1px solid #d1d5db;
  cursor: pointer;
}

.cancel-button:hover {
  background-color: #f9fafb;
}

@media (min-width: 640px) {
  .cancel-button {
    margin-top: 0;
    width: auto;
  }
}
</style>