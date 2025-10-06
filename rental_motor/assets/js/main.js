document.addEventListener('DOMContentLoaded', function(){
  // Booking modal: set motor name
  var bookingModal = document.getElementById('bookingModal');
  if (bookingModal) {
    bookingModal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      var motor = button.getAttribute('data-motor');
      bookingModal.querySelector('#modalMotor').value = motor;
      bookingModal.querySelector('.modal-title').textContent = 'Booking: ' + motor;
    });
  }
  // basic contact form validation
  const form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', function(e){
      const name = form.querySelector('[name=name]').value.trim();
      const email = form.querySelector('[name=email]').value.trim();
      const message = form.querySelector('[name=message]').value.trim();
      if (!name || !email || !message) {
        e.preventDefault();
        alert('Nama, email, dan pesan wajib diisi.');
        return false;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        e.preventDefault();
        alert('Format email tidak valid.');
        return false;
      }
    });
  }
});
