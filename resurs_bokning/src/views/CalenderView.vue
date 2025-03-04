<script setup>
import { ref, reactive, computed } from 'vue';

/* -----------------------------------
   DUMMY DATA
----------------------------------- */

// User's own bookings (for the calendar and day details)
const userBookings = ref([
  {
    id: 1,
    facility: 'Conference Room',
    facilityId: 1,
    date_from: '2025-02-26T12:47',
    date_to: '2025-02-26T14:22'
  },
  {
    id: 2,
    facility: 'Tennis Court',
    facilityId: 2,
    date_from: '2025-02-27T09:00',
    date_to: '2025-02-27T10:30'
  }
]);

// Facilities and their schedule data (for the vertical schedule in the modal)
const facilities = ref([
  {
    id: 1,
    name: 'Conference Room',
    description: 'Large room for meetings.',
    bookings: [
      { date: '2025-02-26', from: '12:47', to: '14:22' },
      { date: '2025-02-26', from: '16:00', to: '17:00' }
    ]
  },
  {
    id: 2,
    name: 'Tennis Court',
    description: 'Outdoor tennis court.',
    bookings: [
      { date: '2025-02-26', from: '09:00', to: '10:30' },
      { date: '2025-02-26', from: '11:00', to: '12:00' }
    ]
  }
]);

/* -----------------------------------
   REACTIVE STATE & COMPUTED
----------------------------------- */

const selectedDate = ref('');
const selectedDayBookings = ref([]);
const showBookingModal = ref(false);

// New booking form fields – now only time is entered
const newBooking = reactive({
  facilityId: '',
  from: '', // time only (e.g., "09:00")
  to: ''    // time only (e.g., "10:00")
});

// Bookings for the selected facility on the chosen date (for the schedule display)
const facilityBookingsForDate = ref([]);

// Generate days for the current month in a simple grid.
const calendarDays = computed(() => {
  const days = [];
  const currentDate = new Date();
  const year = currentDate.getFullYear();
  const month = currentDate.getMonth(); // zero-based
  const lastDay = new Date(year, month + 1, 0).getDate();
  for (let day = 1; day <= lastDay; day++) {
    const dayStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    days.push({ day, date: dayStr });
  }
  return days;
});

// Hour markers from 0..23 for the vertical schedule
const hours = computed(() => Array.from({ length: 24 }, (_, i) => i));

// The currently selected facility object
const selectedFacility = computed(() =>
  facilities.value.find(f => f.id === Number(newBooking.facilityId))
);

// The date to display on the schedule:
// If a calendar day is selected, use that; otherwise, fall back to today's date.
const displayScheduleDate = computed(() => {
  return selectedDate.value || new Date().toISOString().split('T')[0];
});

/* -----------------------------------
   HELPER FUNCTIONS
----------------------------------- */

// Formats a datetime string to only show time (HH:MM)
function formatTime(dt) {
  const d = new Date(dt);
  return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

// Check if a facility booking (from facility.bookings) is one of your own bookings.
// We compare the selected facility, date, and the from/to times.
function isBookingMine(booking) {
  if (!selectedFacility.value) return false;
  return userBookings.value.some(u =>
    u.facilityId === selectedFacility.value.id &&
    u.date_from.startsWith(displayScheduleDate.value) &&
    u.date_from.split("T")[1] === booking.from &&
    u.date_to.split("T")[1] === booking.to
  );
}

/* -----------------------------------
   METHODS
----------------------------------- */

// Check if there's any user booking on a given date (YYYY-MM-DD)
function hasBooking(date) {
  return userBookings.value.some(b => b.date_from.startsWith(date));
}

// Handle clicking a day on the calendar
function onDayClick(date) {
  selectedDate.value = date;
  selectedDayBookings.value = userBookings.value.filter(b => b.date_from.startsWith(date));
}

// Open the "New Booking" modal with pre-filled time fields
function openBookingModal() {
  showBookingModal.value = true;
  newBooking.facilityId = '';
  // Pre-fill time inputs with defaults (the date is determined by the calendar)
  newBooking.from = "09:00";
  newBooking.to = "10:00";
  facilityBookingsForDate.value = [];
}

// Close the modal and reset the form
function closeBookingModal() {
  showBookingModal.value = false;
  newBooking.facilityId = '';
  newBooking.from = '';
  newBooking.to = '';
  facilityBookingsForDate.value = [];
}

// Filter the facility's bookings for the selected date
function fetchFacilityBookings() {
  if (!newBooking.facilityId) {
    facilityBookingsForDate.value = [];
    return;
  }
  const facility = facilities.value.find(f => f.id === Number(newBooking.facilityId));
  if (facility && facility.bookings) {
    facilityBookingsForDate.value = facility.bookings.filter(
      b => b.date === displayScheduleDate.value
    );
  } else {
    facilityBookingsForDate.value = [];
  }
}

// Calculate style for a booking block on the vertical timeline.
// Here we conditionally change the background color based on ownership.
function getVerticalBookingStyle(booking) {
  // booking.from and booking.to are in "HH:MM"
  const [startHour, startMinute] = booking.from.split(':').map(Number);
  const [endHour, endMinute] = booking.to.split(':').map(Number);

  const startTotal = startHour * 60 + startMinute; // minutes from midnight
  const endTotal = endHour * 60 + endMinute;
  const totalMinutes = 24 * 60; // 1440

  const topPercent = (startTotal / totalMinutes) * 100;
  const heightPercent = ((endTotal - startTotal) / totalMinutes) * 100;

  const style = {
    top: `${topPercent}%`,
    height: `${heightPercent}%`,
    left: "60px",
    right: "10px",
    position: "absolute",
    border: "1px solid #007acc",
    boxSizing: "border-box"
  };
  if (isBookingMine(booking)) {
    style.backgroundColor = "rgba(0,128,255,0.5)"; // Blue-ish for your bookings
  } else {
    style.backgroundColor = "rgba(255,0,0,0.5)"; // Red for others
  }
  return style;
}

// Create a new booking and add it to dummy data
function createNewBooking() {
  if (!newBooking.facilityId || !newBooking.from || !newBooking.to) {
    alert('Please fill out all required fields.');
    return;
  }
  const newId = userBookings.value.length + 1;
  const facility = facilities.value.find(f => f.id === Number(newBooking.facilityId));
  // Combine the selected date with the time inputs to create full datetime strings.
  const fullFrom = `${displayScheduleDate.value}T${newBooking.from}`;
  const fullTo = `${displayScheduleDate.value}T${newBooking.to}`;

  // Add to the user's bookings
  const newBookingObj = {
    id: newId,
    facility: facility.name,
    facilityId: facility.id,
    date_from: fullFrom,
    date_to: fullTo
  };
  userBookings.value.push(newBookingObj);

  // Also add to the facility's schedule
  if (facility && facility.bookings) {
    facility.bookings.push({
      date: displayScheduleDate.value,
      from: newBooking.from,
      to: newBooking.to
    });
  }

  alert('Booking created successfully!');
  closeBookingModal();

  // Refresh the day's bookings if the new booking is on the selected date
  if (selectedDate.value === displayScheduleDate.value) {
    onDayClick(displayScheduleDate.value);
  }
}
</script>

<template>
  <div class="user-bookings-page">
    <!-- Header with Title and "+" button -->
    <div class="header">
      <h1>Your Bookings</h1>
      <button class="add-btn" @click="openBookingModal">+</button>
    </div>

    <!-- Simple Calendar Grid -->
    <div class="calendar">
      <div class="calendar-grid">
        <div
          v-for="day in calendarDays"
          :key="day.date"
          :class="['day', { selected: day.date === selectedDate, booked: hasBooking(day.date) }]"
          @click="onDayClick(day.date)"
        >
          {{ day.day }}
        </div>
      </div>
    </div>

    <!-- Bookings for Selected Day -->
    <div class="day-details">
      <h3>Bookings on {{ selectedDate || 'Select a day' }}</h3>
      <ul v-if="selectedDayBookings.length">
        <li v-for="booking in selectedDayBookings" :key="booking.id">
          {{ booking.facility }}: {{ formatTime(booking.date_from) }} - {{ formatTime(booking.date_to) }}
        </li>
      </ul>
      <p v-else>No bookings for this day.</p>
    </div>

    <!-- New Booking Modal -->
    <div v-if="showBookingModal" class="modal-overlay">
      <div class="modal">
        <h2>New Booking</h2>
        <form @submit.prevent="createNewBooking">
          <!-- Facility Dropdown -->
          <div class="form-group">
            <label for="facilitySelect">Select Facility:</label>
            <select id="facilitySelect" v-model="newBooking.facilityId" @change="fetchFacilityBookings">
              <option disabled value="">-- Choose a Facility --</option>
              <option
                v-for="facility in facilities"
                :key="facility.id"
                :value="facility.id"
              >
                {{ facility.name }}
              </option>
            </select>
          </div>

          <!-- Vertical Schedule View -->
          <div v-if="selectedFacility" class="vertical-schedule-container">
            <h3>Schedule for {{ displayScheduleDate }}</h3>
            <div class="vertical-schedule">
              <!-- Hour Markers (horizontal lines) -->
              <div
                v-for="hour in hours"
                :key="hour"
                class="hour-marker"
                :style="{ top: (hour * (100 / 24)) + '%' }"
              >
                <span class="hour-label">
                  {{ hour < 10 ? '0' + hour : hour }}:00
                </span>
              </div>

              <!-- Booking Blocks -->
              <div class="booking-blocks">
                <div
                  v-for="(booking, index) in facilityBookingsForDate"
                  :key="index"
                  class="booking-block"
                  :style="getVerticalBookingStyle(booking)"
                  :title="booking.from + ' - ' + booking.to"
                ></div>
              </div>
            </div>
            <p><strong>Description:</strong> {{ selectedFacility.description }}</p>
          </div>

          <!-- Time Inputs (no date) -->
          <div class="form-group">
            <label for="bookingFrom">From (time):</label>
            <input
              id="bookingFrom"
              type="time"
              v-model="newBooking.from"
              @change="fetchFacilityBookings"
              required
            />
          </div>
          <div class="form-group">
            <label for="bookingTo">To (time):</label>
            <input
              id="bookingTo"
              type="time"
              v-model="newBooking.to"
              required
            />
          </div>

          <!-- Modal Buttons -->
          <div class="modal-buttons">
            <button type="button" @click="closeBookingModal">Cancel</button>
            <button type="submit">Book</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* -----------------------------------
   BASIC PAGE STYLES
----------------------------------- */
.user-bookings-page {
  padding: 10px;
  font-family: Arial, sans-serif;
}

/* Header */
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.add-btn {
  font-size: 1.5rem;
  padding: 5px 10px;
  cursor: pointer;
}

/* -----------------------------------
   CALENDAR STYLES
----------------------------------- */
.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 5px;
  margin: 10px 0;
}

.day {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
  cursor: pointer;
  font-size: 1rem;
}

.day.selected {
  background-color: #def;
}

.day.booked {
  border: 2px solid #00a;
}

/* -----------------------------------
   DAY DETAILS
----------------------------------- */
.day-details {
  margin: 10px 0;
}

/* -----------------------------------
   MODAL STYLES
----------------------------------- */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
}

.modal {
  background: #fff;
  padding: 20px;
  width: 90%;
  max-width: 600px;
  max-height: 90%;
  overflow-y: auto;
}

.form-group {
  margin-bottom: 15px;
}

.modal-buttons {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

/* -----------------------------------
   VERTICAL SCHEDULE STYLES
----------------------------------- */
.vertical-schedule-container {
  margin: 15px 0;
}

/* The container for the vertical timeline */
.vertical-schedule {
  position: relative;
  width: 100%;
  height: 600px; /* Taller container for better spacing on desktop */
  border: 1px solid #ccc;
  background-color: #f9f9f9;
  margin-bottom: 1rem;
  overflow: hidden;
}

/* Each hour marker is a horizontal line across the container */
.hour-marker {
  position: absolute;
  left: 0;
  right: 0;
  height: 1px;
  background-color: #ccc;
}

/* Place the label on the line */
.hour-label {
  position: absolute;
  top: 0;
  left: 0;
  font-size: 10px;
  color: #666;
  background-color: #fff;
  padding: 2px 4px;
  border: 1px solid #ccc;
  border-radius: 3px;
  white-space: nowrap;
}

/* Container for booking blocks */
.booking-blocks {
  position: relative;
  width: 100%;
  height: 100%;
  z-index: 1;
}

/* Each booking block is absolutely positioned with top/height in percentages */
.booking-block {
  position: absolute;
  left: 60px;   /* Shift right so it doesn't overlap hour labels */
  right: 10px;
  border: 1px solid #007acc;
  box-sizing: border-box;
}

/* -----------------------------------
   RESPONSIVE STYLES FOR PHONES
----------------------------------- */
@media (max-width: 600px) {
  .calendar-grid {
    grid-template-columns: repeat(4, 1fr); /* Fewer columns on small screens */
  }
  .day {
    padding: 8px;
    font-size: 0.8rem;
  }
  .vertical-schedule {
    height: 400px; /* Slightly shorter timeline on mobile */
  }
  .modal {
    width: 95%;
    max-width: none;
  }
  .header h1 {
    font-size: 1.2rem;
  }
}
</style>
