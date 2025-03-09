import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useBookingsStore = defineStore('bookings', () => {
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

  const selectedDate = ref('');
  const selectedDayBookings = ref([]);
  const showBookingModal = ref(false);

  const newBooking = ref({
    facilityId: '',
    from: '',
    to: ''
  });

  const facilityBookingsForDate = ref([]);

  const calendarDays = computed(() => {
    const days = [];
    const currentDate = new Date();
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const lastDay = new Date(year, month + 1, 0).getDate();
    for (let day = 1; day <= lastDay; day++) {
      const dayStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
      days.push({ day, date: dayStr });
    }
    return days;
  });

  const hours = computed(() => Array.from({ length: 24 }, (_, i) => i));

  const selectedFacility = computed(() =>
    facilities.value.find(f => f.id === Number(newBooking.value.facilityId))
  );

  const displayScheduleDate = computed(() => {
    return selectedDate.value || new Date().toISOString().split('T')[0];
  });

  const formatTime = (dt) => {
    const d = new Date(dt);
    return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  };

  const isBookingMine = (booking) => {
    if (!selectedFacility.value) return false;
    return userBookings.value.some(u =>
      u.facilityId === selectedFacility.value.id &&
      u.date_from.startsWith(displayScheduleDate.value) &&
      u.date_from.split("T")[1] === booking.from &&
      u.date_to.split("T")[1] === booking.to
    );
  };

  const hasBooking = (date) => {
    return userBookings.value.some(b => b.date_from.startsWith(date));
  };

  const onDayClick = (date) => {
    selectedDate.value = date;
    selectedDayBookings.value = userBookings.value.filter(b => b.date_from.startsWith(date));
  };

  const openBookingModal = () => {
    showBookingModal.value = true;
    newBooking.value.facilityId = '';
    newBooking.value.from = "09:00";
    newBooking.value.to = "10:00";
    facilityBookingsForDate.value = [];
  };

  const closeBookingModal = () => {
    showBookingModal.value = false;
    newBooking.value.facilityId = '';
    newBooking.value.from = '';
    newBooking.value.to = '';
    facilityBookingsForDate.value = [];
  };

  const fetchFacilityBookings = () => {
    if (!newBooking.value.facilityId) {
      facilityBookingsForDate.value = [];
      return;
    }
    const facility = facilities.value.find(f => f.id === Number(newBooking.value.facilityId));
    if (facility && facility.bookings) {
      facilityBookingsForDate.value = facility.bookings.filter(
        b => b.date === displayScheduleDate.value
      );
    } else {
      facilityBookingsForDate.value = [];
    }
  };

  const getVerticalBookingStyle = (booking) => {
    const [startHour, startMinute] = booking.from.split(':').map(Number);
    const [endHour, endMinute] = booking.to.split(':').map(Number);

    const startTotal = startHour * 60 + startMinute;
    const endTotal = endHour * 60 + endMinute;
    const totalMinutes = 24 * 60;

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
      style.backgroundColor = "rgba(0,128,255,0.5)";
    } else {
      style.backgroundColor = "rgba(255,0,0,0.5)";
    }
    return style;
  };

  const createNewBooking = () => {
    if (!newBooking.value.facilityId || !newBooking.value.from || !newBooking.value.to) {
      alert('Please fill out all required fields.');
      return;
    }
    const newId = userBookings.value.length + 1;
    const facility = facilities.value.find(f => f.id === Number(newBooking.value.facilityId));
    const fullFrom = `${displayScheduleDate.value}T${newBooking.value.from}`;
    const fullTo = `${displayScheduleDate.value}T${newBooking.value.to}`;

    const newBookingObj = {
      id: newId,
      facility: facility.name,
      facilityId: facility.id,
      date_from: fullFrom,
      date_to: fullTo
    };
    userBookings.value.push(newBookingObj);

    if (facility && facility.bookings) {
      facility.bookings.push({
        date: displayScheduleDate.value,
        from: newBooking.value.from,
        to: newBooking.value.to
      });
    }

    alert('Booking created successfully!');
    closeBookingModal();

    if (selectedDate.value === displayScheduleDate.value) {
      onDayClick(displayScheduleDate.value);
    }
  };

  const isBooked = computed(() => (date) => {
    return userBookings.value.some(b => b.date_from.startsWith(date));
  });

  return {
    userBookings,
    facilities,
    selectedDate,
    selectedDayBookings,
    showBookingModal,
    newBooking,
    facilityBookingsForDate,
    calendarDays,
    hours,
    selectedFacility,
    displayScheduleDate,
    formatTime,
    isBookingMine,
    hasBooking,
    onDayClick,
    openBookingModal,
    closeBookingModal,
    fetchFacilityBookings,
    getVerticalBookingStyle,
    createNewBooking,
    isBooked 
  };
});
