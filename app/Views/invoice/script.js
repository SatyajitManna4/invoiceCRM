const serviceRows = document.getElementById('serviceRows');
const addServiceBtn = document.getElementById('addServiceBtn');

if (serviceRows && addServiceBtn) {
    const updateRemoveButtons = () => {
        const buttons = serviceRows.querySelectorAll('.removeServiceBtn');
        buttons.forEach((btn) => {
            btn.disabled = buttons.length <= 1;
        });
    };

    addServiceBtn.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'service-row';
        row.innerHTML =
            '<input type="text" name="service_description[]" placeholder="Description of Service" required>' +
            '<input type="number" step="0.01" min="0" name="service_amount[]" placeholder="Amount" required>' +
            '<button type="button" class="btn-danger removeServiceBtn">Remove</button>';
        serviceRows.appendChild(row);
        updateRemoveButtons();
    });

    serviceRows.addEventListener('click', (event) => {
        if (event.target.classList.contains('removeServiceBtn') && serviceRows.children.length > 1) {
            event.target.closest('.service-row').remove();
            updateRemoveButtons();
        }
    });

    updateRemoveButtons();
}
