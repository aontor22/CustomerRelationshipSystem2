function loadCustomers() {
    fetch('display_market.php')
        .then((response) => response.text())
        .then((data) => {
            document.getElementById('marketTableBody').innerHTML = data;
        })
        .catch((error) => {
            console.error('Error fetching contacts:', error);
        });
}
document.addEventListener('DOMContentLoaded', loadCustomers);

// to add market
document.getElementById('customerForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const leadID = document.getElementById('leadID').value.trim();
    const campaignName = document.getElementById('CampaignName').value.trim();
    const channel = document.getElementById('Channel').value.trim();
    const cost = document.getElementById('Cost').value.trim();

    if (!leadID || !campaignName || !channel || !cost) {
        alert('Please fill all fields before submitting!');
        return;
    }

    // Prepare data for submission
    const formData = {
        leadID: parseInt(leadID),
        CampaignName: campaignName,
        Channel: channel,
        Cost: parseFloat(cost),
    };

    // Submit data via fetch
    fetch('add_market.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData),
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
                window.location.href = 'support.php';
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch((error) => {
            console.error('Error:', error);
            alert('An unexpected error occurred.');
        });
});
