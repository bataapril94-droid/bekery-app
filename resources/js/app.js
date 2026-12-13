const cake = document.getElementById('cake');
const addon = document.getElementById('addon');
const deposit = document.getElementById('deposit');

if (cake && addon && deposit) {
    const money = new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
    });
    const summaryCake = document.getElementById('summaryCake');
    const basePrice = document.getElementById('basePrice');
    const addonPrice = document.getElementById('addonPrice');
    const totalPrice = document.getElementById('totalPrice');
    const minimumDeposit = document.getElementById('minimumDeposit');
    const depositAmount = document.getElementById('depositAmount');
    const balanceDue = document.getElementById('balanceDue');
    const depositMessage = document.getElementById('depositMessage');
    let depositWasEdited = deposit.value !== '';

    function calculateTotal() {
        const selectedCake = cake.options[cake.selectedIndex];
        const base = Number(selectedCake.dataset.price || 0);
        const extra = Math.max(0, Number(addon.value || 0));
        const total = base + extra;
        const minimum = Math.ceil(Math.round(total * 100) / 2) / 100;

        if (!depositWasEdited && total > 0) {
            deposit.value = minimum.toFixed(2);
        }

        const payment = Math.max(0, Number(deposit.value || 0));
        deposit.min = minimum.toFixed(2);
        deposit.max = total.toFixed(2);

        summaryCake.textContent = selectedCake.value
            ? selectedCake.textContent.trim().split(' · ')[0]
            : 'Choose a cake';
        basePrice.textContent = money.format(base);
        addonPrice.textContent = money.format(extra);
        totalPrice.textContent = money.format(total);
        minimumDeposit.textContent = money.format(minimum);
        depositAmount.textContent = money.format(payment);
        balanceDue.textContent = money.format(Math.max(0, total - payment));

        depositMessage.className = 'minimal-help';

        if (!selectedCake.value) {
            depositMessage.textContent = 'Choose a cake to see your order estimate.';
        } else if (payment > total) {
            depositMessage.textContent = 'Your deposit cannot exceed the total price.';
            depositMessage.classList.add('minimal-message-error');
        } else if (payment < minimum) {
            depositMessage.textContent = 'Your deposit must be at least 50% of the total.';
            depositMessage.classList.add('minimal-message-warning');
        } else {
            depositMessage.textContent = 'Your deposit meets the minimum requirement.';
            depositMessage.classList.add('minimal-message-success');
        }
    }

    cake.addEventListener('change', calculateTotal);
    addon.addEventListener('input', calculateTotal);
    deposit.addEventListener('input', () => {
        depositWasEdited = true;
        calculateTotal();
    });

    document.querySelectorAll('[data-book-cake]').forEach((button) => {
        button.addEventListener('click', () => {
            cake.value = button.dataset.bookCake;
            cake.dispatchEvent(new Event('change', { bubbles: true }));
            document.getElementById('custom-orders').scrollIntoView({ behavior: 'smooth' });
            window.setTimeout(() => cake.focus({ preventScroll: true }), 400);
        });
    });

    calculateTotal();
}
