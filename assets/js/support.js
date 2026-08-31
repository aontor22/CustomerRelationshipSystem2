function loadCustomers() {
    fetch('display_sale.php')
        .then((response) => response.text())
        .then((data) => {
            document.getElementById('saleTableBody').innerHTML = data;
        })
        .catch((error) => {
            console.error('Error fetching contacts:', error);
        });
}
document.addEventListener('DOMContentLoaded', loadCustomers);

// to add support
document.getElementById('customerForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const customerID = document.getElementById('customerID').value;
    const issue = document.getElementById('Issue').value;
    const status = document.getElementById('status').value;
    const priority = document.getElementById('Priority').value;

    if (!customerID || !issue || !status || !priority) {
        alert('Please fill all fields before submitting!');
        return;
    }

    fetch('add_support.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            customerID,
            Issue: issue,
            Status: status,
            Priority: priority,
        }),
    })
        .then((response) => response.json())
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
