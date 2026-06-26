document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            nav.classList.toggle('open');
        });
    }

    var dateInput = document.getElementById('data_appuntamento');
    if (dateInput) {
        var today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }

    var bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            var telefono = document.getElementById('telefono');
            var phoneRegex = /^[0-9+\s]{6,20}$/;
            if (telefono && !phoneRegex.test(telefono.value)) {
                e.preventDefault();
                alert('Inserisci un numero di telefono valido.');
                telefono.focus();
            }
        });
    }
});
