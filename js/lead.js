// To display contacts

function loadCustomers() {
    fetch('display_lead.php')
        .then((response) => response.text())
        .then((data) => {
            document.getElementById('leadTableBody').innerHTML = data;
        })
        .catch((error) => {
            console.error('Error fetching contacts:', error);
        });
}
document.addEventListener('DOMContentLoaded', loadCustomers);

// To add leads
document.getElementById('customerForm').addEventListener('submit', function (event) {
    event.preventDefault();

    // Get form input values
    const leadName = document.getElementById('leadName').value;
    const contactID = document.getElementById('contactID').value;
    const status = document.getElementById('status').value;
    const source = document.getElementById('source').value;

    // Validate inputs
    if (!leadName || !contactID || !status || !source) {
        alert('Please fill all fields before submitting!');
        return;
    }
    
    fetch('add_lead.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            Lead_name: leadName,
            ContactID: contactID,
            Status: status,
            Source: source,
        }),
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then((data) => {
            if (data.success) {
                alert(data.message);
                location.reload(); // Refresh the page after successful submission
                window.location.href = `leads.php`;
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch((error) => {
            console.error('Error:', error);
            alert('An unexpected error occurred.');
        });
});
