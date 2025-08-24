function loadCustomers() {
    fetch('display_opp.php')
        .then((response) => response.text())
        .then((data) => {
            document.getElementById('leadTableBody').innerHTML = data;
        })
        .catch((error) => {
            console.error('Error fetching contacts:', error);
        });
}
document.addEventListener('DOMContentLoaded', loadCustomers);

// To add opportunities
document.getElementById('customerForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const opportunityName = document.getElementById('Opportunity_Name').value;
    const leadID = document.getElementById('LeadID').value;
    const status = document.getElementById('status').value;
    const probability = document.getElementById('Probability').value;
    const amount = document.getElementById('Amount').value;

    if (!opportunityName || !leadID || !status || !probability || !amount) {
        alert('Please fill all fields before submitting!');
        return;
    }

    fetch('add_opp.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            Opportunity_Name: opportunityName,
            LeadID: leadID,
            Status: status,
            Probability: probability,
            Amount: amount,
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
                window.location.href = `opportunities.php`;
                loadCustomers();
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch((error) => {
            console.error('Error:', error);
            alert('An unexpected error occurred.');
        });
});
