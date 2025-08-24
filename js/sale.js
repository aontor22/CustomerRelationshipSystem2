// Load sales data into the table
function loadSales() {
    fetch('display_sale.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('saleTableBody').innerHTML = data;
        })
        .catch(error => {
            console.error('Error fetching sales data:', error);
        });
}

document.addEventListener('DOMContentLoaded', loadSales);

// Handle form submission to add a sale
document.getElementById('customerForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const customerID = document.getElementById('customerID').value;
    const productID = document.getElementById('productID').value;
    const price = document.getElementById('price').value;
    const quantity = document.getElementById('quantity').value;
    const addingDate = document.getElementById('addingDate').value;

    if (!customerID || !productID || !price || !quantity || !addingDate) {
        alert('Please fill all fields!');
        return;
    }

    if (price <= 0 || quantity <= 0) {
        alert('Price and Quantity must be positive!');
        return;
    }

    fetch('add_sale.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            customerID,
            productID,
            price,
            quantity,
            addingDate,
        }),
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then((data) => {
            console.log('Data:', data);
            if (data.success) {
                alert(data.message);
                window.location.href = 'sales.php';
                loadSales();
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch((error) => {
            console.error('Fetch Error:', error);
            alert('An unexpected error occurred.');
        });
});
