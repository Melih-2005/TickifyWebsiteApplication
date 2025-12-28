/**
 * Provider Create Event - Simplified JavaScript Functions
 * Handles image preview and ticket category visibility
 */

/**
 * Preview image file before upload
 */
function previewImage(input) {
    const fileNameDiv = document.getElementById('file_name');
    const previewDiv = document.getElementById('image_preview');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        fileNameDiv.textContent = 'File: ' + file.name;

        const reader = new FileReader();
        reader.onload = function (e) {
            previewDiv.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
        };
        reader.readAsDataURL(file);
    }
}

/**
 * Show/hide ticket category accordions based on selected number
 */
function showTicketCategories() {
    const numCategories = parseInt(document.getElementById('num_categories').value) || 0;
    
    // Hide all categories first and remove required
    for (let i = 1; i <= 4; i++) {
        const categoryDiv = document.getElementById('category_' + i);
        categoryDiv.style.display = 'none';
        
        // Remove required from hidden fields
        document.getElementById('ticket_type_' + i).required = false;
        document.getElementById('ticket_amount_' + i).required = false;
        document.getElementById('ticket_price_' + i).required = false;
    }
    
    // Show selected number of categories and mark as required
    for (let i = 1; i <= numCategories; i++) {
        const categoryDiv = document.getElementById('category_' + i);
        categoryDiv.style.display = 'block';
        
        // Add required to visible fields
        document.getElementById('ticket_type_' + i).required = true;
        document.getElementById('ticket_amount_' + i).required = true;
        document.getElementById('ticket_price_' + i).required = true;
    }
    
    // Show/hide summary
    document.getElementById('ticket_summary').style.display = numCategories > 0 ? 'block' : 'none';
    
    updateTicketCounter();
}

/**
 * Update real-time ticket allocation counter
 */
function updateTicketCounter() {
    const totalTickets = parseInt(document.getElementById('total_tickets').value) || 0;
    const numCategories = parseInt(document.getElementById('num_categories').value) || 0;
    
    let allocatedTickets = 0;
    for (let i = 1; i <= numCategories; i++) {
        const amount = parseInt(document.getElementById('ticket_amount_' + i).value) || 0;
        allocatedTickets += amount;
    }
    
    const remaining = totalTickets - allocatedTickets;
    
    // Update display
    document.getElementById('total_display').textContent = totalTickets;
    document.getElementById('allocated_display').textContent = allocatedTickets;
    document.getElementById('remaining_display').textContent = remaining;
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Add change listeners for real-time counter updates
    document.getElementById('total_tickets').addEventListener('change', updateTicketCounter);
    
    for (let i = 1; i <= 4; i++) {
        const amountInput = document.getElementById('ticket_amount_' + i);
        if (amountInput) {
            amountInput.addEventListener('change', updateTicketCounter);
        }
    }
});

