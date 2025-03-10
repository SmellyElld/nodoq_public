<script setup>
import { computed, ref, watch, onMounted } from "vue";

// Dummy-data
const resources = ref([
  { id: 101, name: "Bastu", location: "Byggnad 1" },
  { id: 102, name: "Gym", location: "Byggnad 2" },
  { id: 103, name: "Spa", location: "Byggnad 3" }
]);

const bookings = ref([
  {
    id: 1,
    resourceId: 101,
    startTime: "2023-10-01T10:00:00Z",
    endTime: "2023-10-01T12:00:00Z"
  }
]);

const props = defineProps({
  selectedDate: { type: String, required: true }
});

const nextDayDate = ref(new Date(new Date(props.selectedDate).setDate(new Date(props.selectedDate).getDate() + 1)));
const selectedSlots = ref([]);
const selectedResource = ref("Bastu");

const timeSlots = Array.from({ length: 24 }, (_, i) => `${i.toString().padStart(2, '0')}:00`);

const currentDayLabel = computed(() => {
  return new Date(props.selectedDate).toLocaleDateString('sv-SE', { weekday: 'short', month: 'short', day: 'numeric' });
});
const nextDayLabel = computed(() => {
  const nextDay = new Date(props.selectedDate);
  nextDay.setDate(nextDay.getDate() + 1);
  return nextDay.toLocaleDateString('sv-SE', { weekday: 'short', month: 'short', day: 'numeric' });
});

// Helper constants for minute-level snapping
const gridHeight = 40; // one hour in pixels
const gridMinute = gridHeight / 60; // pixels per minute

// New reactive snap interval (in minutes) - change to 1 for 1-minute snapping.
const snapInterval = ref(15);
const snapUnit = computed(() => gridMinute * snapInterval.value);

// Helper: format minutes from midnight as HH:MM
function formatTime(totalMinutes) {
  const hours = Math.floor(totalMinutes / 60);
  const minutes = Math.round(totalMinutes % 60);
  return String(hours).padStart(2, '0') + ":" + String(minutes).padStart(2, '0');
}

// --- Booking blocks logic ---
const bookingBlocks = ref([]); // Each block: { top, left, width, height }
const bookingContainer = ref(null);

function createNewBlock(e) {
  const containerRect = bookingContainer.value.getBoundingClientRect();
  const top = Math.round((e.clientY - containerRect.top) / snapUnit.value) * snapUnit.value;
  const width = containerRect.width;
  bookingBlocks.value.push({ top, left: 0, width, height: gridHeight });
}

function startDrag(e, blockIndex) {
  const block = bookingBlocks.value[blockIndex];
  const containerRect = bookingContainer.value.getBoundingClientRect();
  let shiftY = e.clientY - (containerRect.top + block.top);
  function moveAt(pageX, pageY) {
    const rawTop = pageY - containerRect.top - shiftY;
    bookingBlocks.value[blockIndex].top = Math.round(rawTop / snapUnit.value) * snapUnit.value;
    bookingBlocks.value[blockIndex].left = 0;
  }
  moveAt(e.pageX, e.pageY);
  function onMouseMove(e) {
    moveAt(e.pageX, e.pageY);
  }
  document.addEventListener('mousemove', onMouseMove);
  document.addEventListener('mouseup', function stopDrag() {
    document.removeEventListener('mousemove', onMouseMove);
    document.removeEventListener('mouseup', stopDrag);
    snapDrag(blockIndex);
  });
}

function startResize(e, blockIndex) {
  e.stopPropagation();
  let startY = e.clientY;
  let startHeight = bookingBlocks.value[blockIndex].height;
  function doDrag(e) {
    const rawHeight = startHeight + (e.clientY - startY);
    bookingBlocks.value[blockIndex].height = Math.round(rawHeight / snapUnit.value) * snapUnit.value;
  }
  document.addEventListener('mousemove', doDrag);
  document.addEventListener('mouseup', function stopResize() {
    document.removeEventListener('mousemove', doDrag);
    document.removeEventListener('mouseup', stopResize);
    snapResize(blockIndex);
  });
}

function snapDrag(blockIndex) {
  let block = bookingBlocks.value[blockIndex];
  block.top = Math.floor(block.top / snapUnit.value) * snapUnit.value;
}

function snapResize(blockIndex) {
  let block = bookingBlocks.value[blockIndex];
  block.top = Math.floor(block.top / snapUnit.value) * snapUnit.value;
  block.height = Math.ceil(block.height / snapUnit.value) * snapUnit.value;
}

function toggleSnapInterval() {
  snapInterval.value = snapInterval.value === 15 ? 1 : 15;
}

// NEW: Update handleBooking to log dummy booking data in desired format
function handleBooking() {
  if (bookingBlocks.value.length === 0) {
    console.log("Inga bokningar skapade");
    return;
  }
  // Map resource names to dummy ids:
  let resourceId = selectedResource.value === "Bastu" ? 101 :
                   selectedResource.value === "Gym" ? 102 :
                   selectedResource.value === "Spa" ? 103 : null;
  if (!resourceId) {
    console.log("Inget giltigt resurs valt");
    return;
  }
  bookingBlocks.value.forEach(block => {
    // Calculate time strings using the grid conversion (gridMinute is pixels per minute)
    const startTimeStr = formatTime(block.top / gridMinute);           // "HH:MM"
    const endTimeStr = formatTime((block.top + block.height) / gridMinute); // "HH:MM"
    const dummyBooking = {
      resourceId,
      startTime: new Date(`${props.selectedDate}T${startTimeStr}:00Z`).toISOString(),
      endTime: new Date(`${props.selectedDate}T${endTimeStr}:00Z`).toISOString()
    };
    console.log("Dummy booking:", dummyBooking);
  });
}

onMounted(() => {
  bookingContainer.value.addEventListener('dblclick', createNewBlock);
});

// --- Dummy data saving ---
// Watch bookingBlocks and save to localStorage (dummy persistence)
watch(bookingBlocks, (newVal) => {
  localStorage.setItem("dummyBookings", JSON.stringify(newVal));
}, { deep: true });
</script>

<template>
  <div class="booking-grid">
    <div class="toggle-container">
      <button class="snap-toggle" @click="toggleSnapInterval">
        Snap Interval: {{ snapInterval }} min
      </button>
    </div>
    <div class="day-label">{{ currentDayLabel }}</div>
    <div ref="bookingContainer" class="booking-container">
      <div v-for="(time, index) in timeSlots" :key="'time-' + index" class="time-slot">
        <span class="time-label">{{ time }}</span>
        <div class="time-line"></div>
      </div>
      <!-- Render booking blocks -->
      <div v-for="(block, index) in bookingBlocks" 
           :key="'block-' + index"
           class="booking-block"
           :style="{ top: block.top + 'px', left: block.left + 'px', height: block.height + 'px', width: block.width + 'px' }"
           @mousedown="(e) => startDrag(e, index)">
        <div class="block-label">
          {{
            formatTime(block.top / gridMinute) + " - " +
            formatTime((block.top + block.height) / gridMinute)
          }}
        </div>
        <div class="resize-handle" @mousedown.stop="startResize($event, index)"></div>
      </div>
    </div>
    <!-- Resource selector and booking button -->
    <div class="resource-selector">
      <select v-model="selectedResource" class="resource-dropdown">
        <option v-for="resource in resources" :key="resource.id" :value="resource.name">
          {{ resource.name }}
        </option>
      </select>
    </div>
    <button @click="handleBooking" class="booking-button">Boka</button>
  </div>
</template>

<style scoped>
.booking-grid {
  display: flex;
  flex-direction: column;
  gap: 20px;
  padding: 10px;
  position: relative;
}
.toggle-container {
  display: flex;
  justify-content: flex-end;
  margin-bottom: 5px;
}
.snap-toggle {
  padding: 5px 10px;
  background-color: #e0f7fa;
  border: 1px solid #00acc1;
  border-radius: 4px;
  font-size: 0.9rem;
  cursor: pointer;
  color: #006064;
  font-weight: bold;
}
.booking-container {
  position: relative;
  border: 2px solid #ccc;
  padding-left: 50px;
  background: linear-gradient(to bottom, #ffffff, #f0f0f0);
  border-radius: 8px;
}
.time-slot {
  position: relative;
  height: 40px;
  display: flex;
  align-items: center;
  padding: 0 5px;
}
.time-label {
  position: absolute;
  left: 0;
  width: 45px;
  text-align: right;
  font-weight: bold;
  color: #0056b3;
}
.time-line {
  width: 100%;
  border-bottom: 2px solid #0056b3;
  opacity: 0.7;
}

/* Booking blocks */
.booking-block {
  position: absolute;
  background: rgba(0, 123, 255, 0.8);
  border: 2px solid #0056b3;
  cursor: move;
  overflow: hidden;
  user-select: none;
  border-radius: 4px;
}
.block-label {
  position: absolute;
  top: 50%;
  left: 0;
  width: 100%;
  transform: translateY(-50%);
  text-align: center;
  font-weight: bold;
  color: white;
  pointer-events: none;
  user-select: none;
}
.resize-handle {
  width: 100%;
  height: 10px;
  background: #0056b3;
  cursor: ns-resize;
  position: absolute;
  bottom: 0;
}

.resource-selector {
  margin-top: 20px;
}
.resource-dropdown {
  background: #fff;
  border: 2px solid #ff7b00;
  padding: 5px 10px;
  border-radius: 6px;
  font-weight: bold;
  font-size: 14px;
}

.booking-button {
  background: #28a745;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  margin-top: 20px;
  cursor: pointer;
}
.booking-button:hover {
  background: #218838;
}
</style>