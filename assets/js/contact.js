// To display contacts

function loadCustomers() {
    fetch('display_contact.php')
        .then((response) => response.text())
        .then((data) => {
            document.getElementById('contactTableBody').innerHTML = data;
        })
        .catch((error) => {
            console.error('Error fetching contacts:', error);
        });
}
document.addEventListener('DOMContentLoaded', loadCustomers);

// To add contacts

document.getElementById('contactForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const customerID = document.getElementById('customerID').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const addingDate = document.getElementById('addingDate').value;

    if (!customerID || !email || !phone || !addingDate) {
        alert('Please fill all fields before submitting!');
        return;
    }

    fetch('add_contact.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            customerID: customerID,
            email: email,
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
            console.error('Error:', error);
            alert('An unexpected error occurred.');
        });
});

function updateContact(contactId) {
    if (!contactId) {
        alert("Contact ID is not provided!");
        return;
    }
    window.location.href = `update_contact.php?id=${contactId}`;
}


function showSuccessMessage(event) {
    event.preventDefault(); // Prevent form from submitting immediately
    const form = document.getElementById('customerForm');
    
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);

    // Perform AJAX Request
    fetch(`update_Contact.php?id=<?php echo $id; ?>`, {
        method: 'POST',
        body: params,
    })
    .then(response => {
        if (response.ok) {
            alert('Contact updated successfully!');
            // location.reload(); // Refresh the page after success
            window.location.href = 'contact.php';
        } else {
            throw new Error('Update failed.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the contact.');
    });
}


function deleteContact(contactID) {
    if (!contactID) {
        alert("Please select a contact to delete.");
        return;
    }

    if (confirm("Are you sure you want to delete this contact?")) {
        window.location.href = `deleteContact.php?id=${contactID}`;
    }
}