function selectDate(date, clickedBtn) {
    document.querySelectorAll('.dateBtn').forEach(function(btn) {
        btn.classList.remove('active');
    });

    clickedBtn.classList.add('active');

  document.getElementById('selectedDate').value = date;

  document.getElementById('timeSlots').style.display = 'block';

  const dayOfWeek = new Date(date).getDay();

  let slots = [];

  if (dayOfWeek === 0) {
    slots = generateSlots('9:00', '13:00');
  } else if (dayOfWeek >= 1 && dayOfWeek <= 5) {
    slots = generateSlots('18:00', '21:00');
  } else {
    slots = generateSlots('9:00', '17:00');
  }

  displaySlots(slots, date);
}

function generateSlots(start, end) {

  let slots = [];
  let current = new Date('2000-01-01 ' + start);
  let endTime = new Date('2000-01-01 ' + end);

  while (current < endTime) {
    let hours = current.getHours().toString().padStart(2, '0');
    let minutes = current.getMinutes().toString().padStart(2, '0');
    slots.push(hours + ':' + minutes);

    current.setMinutes(current.getMinutes() + 30);
  }
  return slots;
}

function displaySlots(slots, date) {
  const container = document.getElementById('timeSlotsContainer');
  container.innerHTML = '';

  fetch('get_booked_slots.php?date=' + date)
      .then(response => response.json())
      .then(bookedSlots => {
        slots.forEach(function(slot) {
          let button = document.createElement('button');
          button.textContent = formatTime(slot);
          button.classList.add('timeBtn');

          if (bookedSlots.includes(slot)) {
              button.classList.add('booked');
              button.disabled = true;
          } else {
            button.addEventListener('click', function () {
              document.getElementById('selectedTime').value = slot;
              document.getElementById('bookingForm').submit();
            });
          }
          
          container.appendChild(button);
        });
      });
}

function formatTime(time) {
  let [hours, minutes] = time.split(':');
  let period = hours >= 12 ? 'PM' : 'AM';
  hours = hours % 12 || 12;
  return hours + ':' + minutes + ' ' + period;
}