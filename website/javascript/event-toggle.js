/**
 * Event Details Toggle Functionality
 * Handles expand/collapse of event details rows in tables
 */

document.querySelectorAll('.toggle-details').forEach(function(cell) {
    cell.addEventListener('click', function() {
        const row = this.parentElement;
        const detailsRow = row.nextElementSibling;
        const arrow = this.querySelector('.arrow');
        
        if (detailsRow.style.display === 'none') {
            detailsRow.style.display = 'table-row';
            arrow.textContent = '▲';
        } else {
            detailsRow.style.display = 'none';
            arrow.textContent = '▼';
        }
    });
});
