// JavaScript to display the current date and time
const timeElem = document.getElementById('time');
const dateElem = document.getElementById('date');

function updateDateTime() {
    const now = new Date();
    const time = now.toLocaleTimeString();
    const date = now.toLocaleDateString();
    timeElem.textContent = time;
    dateElem.textContent = date;
}

setInterval(updateDateTime, 1000);
updateDateTime();