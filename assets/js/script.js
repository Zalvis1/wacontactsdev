// Function to open the modal
function openModal(index) {
    document.getElementById('AddModal' + index).style.display = 'block';
}

// Function to close the modal
function closeModal(index) {
    document.getElementById('AddModal' + index).style.display = 'none';
}

// Function to show another modal
function showModal() {
    document.getElementById('modal').style.display = 'block';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    const modal = document.getElementById('AddModal');
    if (event.target === modal) {
        closeModal();
    }
}

// Function to add contact and update wallet
function addContactAndUpdateWallet(promotionId) {
    fetch(`/add-contact`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ promotion_id: promotionId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`#promotion-${promotionId}`).style.display = 'none';
            location.reload(); // Reload the page
        } else {
            alert('Error updating wallet: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Function to join group and update wallet
// function joinGroupAndUpdateWallet(groupId) {
//     fetch(`/join-group`, {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/json',
//             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//         },
//         body: JSON.stringify({ group_id: groupId })
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.success) {
//             document.querySelector(`#grouppromotion-${groupId}`).style.display = 'none';
//             location.reload(); // Reload the page
//         } else {
//             alert('Error updating wallet: ' + data.message);
//         }
//     })
//     .catch(error => {
//         console.error('Error:', error);
//     });
// }

// Automatically refresh the page when navigating back
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        location.reload(); // Refresh the page
    }
});


