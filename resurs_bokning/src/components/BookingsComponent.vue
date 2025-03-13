<template>
  <div class="booking-grid">
    <div class="toggle-container">
      <button class="snap-toggle" @click="toggleSnapInterval">
        Snap Interval: {{ snapInterval }} min
      </button>
      <button class="booking-create" @click="createBookingBlockDirect">
        Skapa bokning
      </button>
    </div>
    <div class="resource-selector">
      <select v-model="selectedResource" class="resource-dropdown">
        <option v-for="resource in resources" :key="resource.id" :value="resource">
          {{ resource.name }}
        </option>
      </select>
    </div>
    <div ref="bookingContainer" class="booking-container">
      <div v-for="(time, index) in timeSlots" :key="'time-' + index" class="time-slot">
        <span class="time-label">
          {{ time }}
          <span class="dashes"> ------ </span>
        </span>
        <div class="time-line"></div>
      </div>
      <div v-for="(block, index) in bookingBlocks" 
           :key="'block-' + index" class="booking-block"
           :style="{ top: block.top + 'px', left: block.left + 'px', height: block.height + 'px', width: containerWidth + 'px' }"
           @mousedown="(e) => startDrag(e, index)"
           @touchstart="(e) => startDrag(e, index)">
        <div class="block-label">
          {{ formatTime(block.top / gridMinute) + " - " + formatTime((block.top + block.height) / gridMinute) }}
        </div>
        <div class="resize-handle" 
             @mousedown.stop="startResize($event, index)"
             @touchstart.stop="startResize($event, index)"></div>
      </div>
    </div>
    <button @click="handleBooking" class="booking-button">Boka</button>
  </div>
</template>

<script setup>
import { computed, ref, watch, onMounted } from "vue";

const resources = ref([
  { id: 2, name: "bastu", description: "Ät veden!", price: 15.1, BookingTimeMin: "00:30:00", BookingTimeMax: "03:00:00", bookingInterval: "00:15:00", maxBookings: 1, color: "" },
  { id: 3, name: "bastu", description: "Ät veden!", price: 15.1, BookingTimeMin: "00:30:00", BookingTimeMax: "03:00:00", bookingInterval: "00:15:00", maxBookings: 1, color: "" },
  { id: 4, name: "yep", description: "sup", price: 15.1, BookingTimeMin: "01:00:00", BookingTimeMax: "03:00:00", bookingInterval: "00:15:00", maxBookings: 4, color: "" },
  { id: 7, name: "Vedhus", description: "Ät veden!", price: 15.1, BookingTimeMin: "00:30:00", BookingTimeMax: "03:00:00", bookingInterval: "00:15:00", maxBookings: null, color: "" }
]);

const bookings = ref([
  {
    id: 1,
    resourceId: 2,
    startTime: "2023-10-01T10:00:00Z",
    endTime: "2023-10-01T12:00:00Z"
  }
]);

const props = defineProps({
  selectedDate: { type: String, required: true }
});

const nextDayDate = ref(new Date(new Date(props.selectedDate).setDate(new Date(props.selectedDate).getDate() + 1)));
const selectedSlots = ref([]);
const selectedResource = ref(resources.value[0]);

const timeSlots = Array.from({ length: 24 }, (_, i) => `${i.toString().padStart(2, '0')}:00`);

const currentDayLabel = computed(() => new Date(props.selectedDate).toLocaleDateString('sv-SE', { weekday: 'short', month: 'short', day: 'numeric' }));
const nextDayLabel = computed(() => {
  const nextDay = new Date(props.selectedDate);
  nextDay.setDate(nextDay.getDate() + 1);
  return nextDay.toLocaleDateString('sv-SE', { weekday: 'short', month: 'short', day: 'numeric' });
});

const gridHeight = 40;
const gridMinute = gridHeight / 60;
const snapInterval = ref(15);
const snapUnit = computed(() => gridMinute * snapInterval.value);

function formatTime(totalMinutes) {
  const hours = Math.floor(totalMinutes / 60);
  const minutes = Math.round(totalMinutes % 60);
  return String(hours).padStart(2, "0") + ":" + String(minutes).padStart(2, "0");
}

const bookingBlocks = ref([]);
const bookingContainer = ref(null);
const containerWidth = ref(0);

function updateContainerWidth() {
  if (bookingContainer.value) {
    containerWidth.value = bookingContainer.value.getBoundingClientRect().width;
  }
}

function isOverlapping(block1, block2) {
  return (
    block1.top < block2.top + block2.height &&
    block1.top + block1.height > block2.top
  );
}

function createNewBlock(e) {
  const containerRect = bookingContainer.value.getBoundingClientRect();
  const top = Math.round((e.clientY - containerRect.top) / snapUnit.value) * snapUnit.value;
  const width = containerRect.width;
  const newBlock = { top, left: 0, width, height: gridHeight };

  if (!bookingBlocks.value.some(block => isOverlapping(newBlock, block))) {
    bookingBlocks.value.push(newBlock);
  } else {
    alert("Det finns en överlappning. Du kan inte lägga blocket här.");
  }
}

function startDrag(e, blockIndex) {
  e.preventDefault();
  const block = bookingBlocks.value[blockIndex];
  const containerRect = bookingContainer.value.getBoundingClientRect();
  const initialEvent = e.type.startsWith('touch') ? e.touches[0] : e;
  let shiftY = initialEvent.clientY - (containerRect.top + block.top);

  function moveAt(clientX, clientY) {
    const rawTop = clientY - containerRect.top - shiftY;
    let newTop = Math.round(rawTop / snapUnit.value) * snapUnit.value;
    newTop = Math.max(newTop, 0);
    newTop = Math.min(newTop, containerRect.height - block.height);

    // Temporärt uppdatera blockets position för att kontrollera överlappning
    const tempBlock = { ...block, top: newTop };

    // Kontrollera om det temporära blocket överlappar med andra block
    let isOverlap = false;
    for (let i = 0; i < bookingBlocks.value.length; i++) {
      if (i !== blockIndex && isOverlapping(tempBlock, bookingBlocks.value[i])) {
        isOverlap = true;
        break;
      }
    }

    // Om det inte finns någon överlappning, uppdatera blockets position
    if (!isOverlap) {
      block.top = newTop;
    }
  }

  function onMove(e) {
    const event = e.type.startsWith('touch') ? e.touches[0] : e;
    moveAt(event.clientX, event.clientY);
  }

  function endDrag() {
    document.removeEventListener('mousemove', onMove);
    document.removeEventListener('touchmove', onMove);
    document.removeEventListener('mouseup', endDrag);
    document.removeEventListener('touchend', endDrag);
    snapDrag(blockIndex);
  }

  if (e.type.startsWith('touch')) {
    document.addEventListener('touchmove', onMove, { passive: false });
    document.addEventListener('touchend', endDrag);
  } else {
    document.addEventListener('mousemove', onMove);
    document.addEventListener('mouseup', endDrag);
  }
}

function startResize(e, blockIndex) {
  e.preventDefault();
  e.stopPropagation();
  const containerRect = bookingContainer.value.getBoundingClientRect();
  const initialEvent = e.type.startsWith('touch') ? e.touches[0] : e;
  let startY = initialEvent.clientY;
  let startHeight = bookingBlocks.value[blockIndex].height;

  // Hämta min och max tid för den valda resursen
  const minHeight = parseTimeToMinutes(selectedResource.value.BookingTimeMin) * gridMinute;
  const maxHeight = parseTimeToMinutes(selectedResource.value.BookingTimeMax) * gridMinute;

  function doDrag(e) {
    const event = e.type.startsWith('touch') ? e.touches[0] : e;
    const rawHeight = startHeight + (event.clientY - startY);
    let newHeight = Math.round(rawHeight / snapUnit.value) * snapUnit.value;

    // Begränsa höjden till min och max värden
    newHeight = Math.max(newHeight, minHeight);
    newHeight = Math.min(newHeight, maxHeight);

    // Begränsa höjden så att blocket inte går utanför containern
    newHeight = Math.min(newHeight, containerRect.height - bookingBlocks.value[blockIndex].top);

    bookingBlocks.value[blockIndex].height = newHeight;
  }

  function endResize() {
    document.removeEventListener('mousemove', doDrag);
    document.removeEventListener('touchmove', doDrag);
    document.removeEventListener('mouseup', endResize);
    document.removeEventListener('touchend', endResize);
    snapResize(blockIndex);
  }

  if (e.type.startsWith('touch')) {
    document.addEventListener('touchmove', doDrag, { passive: false });
    document.addEventListener('touchend', endResize);
  } else {
    document.addEventListener('mousemove', doDrag);
    document.addEventListener('mouseup', endResize);
  }
}

function parseTimeToMinutes(timeString) {
  const [hours, minutes, seconds] = timeString.split(':').map(Number);
  return hours * 60 + minutes + seconds / 60;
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

let canCreateBlock = true;
function createBookingBlockDirect() {
  if (!canCreateBlock) return;
  canCreateBlock = false;
  setTimeout(() => { canCreateBlock = true; }, 500);

  const containerRect = bookingContainer.value.getBoundingClientRect();
  const width = containerRect.width;
  const newBlock = { top: 0, left: 0, width, height: gridHeight };

  if (!bookingBlocks.value.some(block => isOverlapping(newBlock, block))) {
    bookingBlocks.value.push(newBlock);
  } else {
    alert("Det finns en överlappning. Du kan inte lägga blocket här.");
  }
}

let lastTapTime = 0;
function handlePointerDown(e) {
  if (e.pointerType !== "touch") return;
  const now = Date.now();
  if (now - lastTapTime < 300) {
    createNewBlockFromPointer(e);
    lastTapTime = 0;
  } else {
    lastTapTime = now;
  }
}

function createNewBlockFromPointer(e) {
  const containerRect = bookingContainer.value.getBoundingClientRect();
  const top = Math.round((e.clientY - containerRect.top) / snapUnit.value) * snapUnit.value;
  const width = containerRect.width;
  const newBlock = { top, left: 0, width, height: gridHeight };

  if (!bookingBlocks.value.some(block => isOverlapping(newBlock, block))) {
    bookingBlocks.value.push(newBlock);
  } else {
    alert("Det finns en överlappning. Du kan inte lägga blocket här.");
  }
}

onMounted(() => {
  bookingContainer.value.addEventListener("dblclick", createNewBlock);
  bookingContainer.value.addEventListener("pointerdown", handlePointerDown);
  window.addEventListener('resize', updateContainerWidth);
  updateContainerWidth();
});

function handleBooking() {
  if (bookingBlocks.value.length === 0) {
    console.log("Inga bokningar skapade");
    return;
  }
  const resource = resources.value.find(
    r => r.name.toLowerCase() === selectedResource.value.name.toLowerCase()
  );
  if (!resource) {
    console.log("Inget giltigt resurs valt");
    return;
  }
  bookingBlocks.value.forEach(block => {
    const startTimeStr = formatTime(block.top / gridMinute);
    const endTimeStr = formatTime((block.top + block.height) / gridMinute);
    const dummyBooking = {
      resourceId: resource.id,
      startTime: new Date(`${props.selectedDate}T${startTimeStr}:00Z`).toISOString(),
      endTime: new Date(`${props.selectedDate}T${endTimeStr}:00Z`).toISOString()
    };
    console.log("Dummy booking:", dummyBooking);
  });
}

watch(bookingBlocks, newVal => {
  localStorage.setItem("dummyBookings", JSON.stringify(newVal));
}, { deep: true });
</script>

<style scoped>
.booking-grid {
  display: flex;
  flex-direction: column;
  gap: 20px;
  padding: 10px;
  position: relative;
  width: 100%;
  max-width: 100%;
  margin: 0;
  box-sizing: border-box;
}
.toggle-container {
  display: flex;
  gap: 10px;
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
.booking-create {
  padding: 5px 10px;
  background-color: #ffe0b2;
  border: 1px solid #ff7b00;
  border-radius: 4px;
  font-size: 0.9rem;
  cursor: pointer;
  color: #6d4c41;
  font-weight: bold;
}
.booking-container {
  position: relative;
  border: 2px solid #ccc;
  padding-left: 50px;
  background: linear-gradient(to bottom, #ffffff, #f0f0f0);
  border-radius: 8px;
  width: 100%;
  box-sizing: border-box;
  touch-action: manipulation;
}
.time-slot {
  position: relative;
  height: 40px;
  display: flex;
  align-items: center;
  padding: 0 5px;
  box-sizing: border-box;
}
.time-label {
  position: absolute;
  left: 0;
  width: 60px;
  text-align: right;
  font-weight: bold;
  color: #0056b3;
  box-sizing: border-box;
}
.time-line {
  width: calc(100% - 60px);
  border-bottom: 2px solid #0056b3;
  opacity: 0.7;
  box-sizing: border-box;
}
.booking-block {
  position: absolute;
  background: rgba(0, 123, 255, 0.8);
  border: 2px solid #0056b3;
  cursor: move;
  overflow: hidden;
  user-select: none;
  border-radius: 4px;
  width: calc(100% - 10px);
  box-sizing: border-box;
  touch-action: manipulation;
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
  touch-action: manipulation;
}
.resource-selector {
  margin-top: 10px;
  display: flex;
  justify-content: center;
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
@media (max-width: 600px) {
  .booking-grid {
    padding: 5px;
  }
  .booking-container {
    padding-left: 5px;
  }
  .time-label {
    width: 50px;
    font-size: 0.8rem;
  }
  .time-line {
    width: calc(100% - 50px);
  }
  .booking-block {
    width: calc(100% - 5px);
  }
}
</style>