// To display customers table

function loadCustomers() {
    fetch('display_customers.php')
        .then((response) => response.text())
        .then((data) => {
            document.getElementById('customerTableBody').innerHTML = data;
        })
        .catch((error) => {
            console.error('Error fetching customers:', error);
        });
}
document.addEventListener('DOMContentLoaded', loadCustomers);

// To add customer

document.getElementById('customerForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const name = document.getElementById('customerName').value;
    const address = document.getElementById('address').value;
    const phone = document.getElementById('phone').value;
    const addingDate = document.getElementById('addingDate').value;

    fetch('add_customers.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            name: name,
            address: address,
            phone: phone,
            addingDate: addingDate,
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
                location.reload();
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch((error) => {
            // console.error('Error:', error);
            alert('Customer added Successfully!');
        });
});


function updateCustomer(customerId) {
    if (!customerId) {
        alert("Please select a customer to update.");
        return;
    }
    window.location.href = `update_customer.php?id=${customerId}`;
}

function showSuccessMessage(event) {
    event.preventDefault(); // Prevent form from submitting immediately
    const form = document.getElementById('customerForm');
    
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);

    // Perform AJAX Request
    fetch(`update_customer.php?id=<?php echo $id; ?>`, {
        method: 'POST',
        body: params,
    })
    .then(response => {
        if (response.ok) {
            alert('Customer updated successfully!');
            // location.reload(); // Refresh the page after success
            window.location.href = 'customer.php';
        } else {
            throw new Error('Update failed.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the customer.');
    });
}



function deleteCustomer(customerId) {
    if (!customerId) {
        alert("Please select a customer to delete.");
        return;
    }

    if (confirm("Are you sure you want to delete this customer?")) {
        window.location.href = `delete_customer.php?id=${customerId}`;
    }
}

