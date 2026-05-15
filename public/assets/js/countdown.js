(function () {
    const countdownElement = document.getElementById('countdown');

    if (!countdownElement) return;

    const SECOND = 1000,
          MINUTE = SECOND * 60,
          HOUR   = MINUTE * 60,
          DAY    = HOUR * 24;

    // Retrieve and parse the event date from the data attribute
    const eventDateStr       = countdownElement.getAttribute('data-day-month-year');
    const [month, day, year] = eventDateStr.split('/').map(Number);
    const eventDate          = new Date(year, month - 1, day).getTime();

    // Update the countdown every second
    const intervalId = setInterval(() => {
        const now = Date.now();
        const timeRemaining = eventDate - now;

        if (timeRemaining < 0) {
            clearInterval(intervalId);
            countdownElement.style.display = 'none';
            document.getElementById('content').style.display = 'block';
            return;
        }
        countdownElement.querySelector('#days').textContent = Math.floor(timeRemaining / DAY);
        countdownElement.querySelector('#hours').textContent = Math.floor((timeRemaining % DAY) / HOUR);
        countdownElement.querySelector('#minutes').textContent = Math.floor((timeRemaining % HOUR) / MINUTE);
        countdownElement.querySelector('#seconds').textContent = Math.floor((timeRemaining % MINUTE) / SECOND);
    }, 1000);
})();
