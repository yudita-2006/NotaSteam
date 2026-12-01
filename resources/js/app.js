document.addEventListener('DOMContentLoaded', () => {
    const rupiahFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });

    document.querySelectorAll('[data-uppercase]').forEach((input) => {
        input.addEventListener('input', () => {
            const start = input.selectionStart;
            const end = input.selectionEnd;

            input.value = input.value.toUpperCase();

            if (start !== null && end !== null) {
                input.setSelectionRange(start, end);
            }
        });
    });

    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        const target = document.querySelector(button.dataset.togglePassword);

        if (! target) {
            return;
        }

        button.addEventListener('click', () => {
            const show = target.type === 'password';

            target.type = show ? 'text' : 'password';
            button.textContent = show ? 'Sembunyikan' : 'Lihat';
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            target.focus();
        });
    });

    const motorOptions = document.querySelectorAll('[data-motor-option]');
    const summaryService = document.querySelector('[data-summary-service]');
    const summaryPrice = document.querySelector('[data-summary-price]');

    if (motorOptions.length && summaryService && summaryPrice) {
        const updateSummary = () => {
            const selected = document.querySelector('[data-motor-option]:checked');

            if (! selected) {
                summaryService.textContent = 'Belum memilih motor';
                summaryPrice.textContent = 'Rp 0';
                return;
            }

            summaryService.textContent = selected.dataset.layanan || 'Layanan';
            summaryPrice.textContent = selected.dataset.hargaRupiah || 'Rp 0';
        };

        motorOptions.forEach((option) => option.addEventListener('change', updateSummary));
        updateSummary();
    }

    const paymentToggles = document.querySelectorAll('[data-payment-toggle]');
    const paymentPanels = document.querySelectorAll('[data-payment-panel]');

    if (paymentToggles.length && paymentPanels.length) {
        const updatePaymentPanels = () => {
            const selected = document.querySelector('[data-payment-toggle]:checked');
            const value = selected ? selected.value : 'tunai';

            paymentPanels.forEach((panel) => {
                panel.hidden = panel.dataset.paymentPanel !== value;
            });
        };

        paymentToggles.forEach((toggle) => toggle.addEventListener('change', updatePaymentPanels));
        updatePaymentPanels();
    }

    const cashInput = document.querySelector('[data-cash-input]');
    const cashChange = document.querySelector('[data-cash-change]');

    if (cashInput && cashChange) {
        const total = Number(cashInput.dataset.total || 0);

        const updateChange = () => {
            const paid = Number(cashInput.value || 0);
            cashChange.textContent = rupiahFormatter.format(Math.max(0, paid - total));
        };

        cashInput.addEventListener('input', updateChange);
        updateChange();
    }

    document.querySelectorAll('form').forEach((form) => {
        if ((form.getAttribute('method') || 'get').toLowerCase() === 'get') {
            return;
        }

        if (form.hasAttribute('data-no-loading')) {
            return;
        }

        form.addEventListener('submit', () => {
            if (form.dataset.submitting === 'true') {
                return;
            }

            form.dataset.submitting = 'true';
            form.setAttribute('aria-busy', 'true');

            const submitter = form.querySelector('button[type="submit"], input[type="submit"]');

            if (! submitter) {
                return;
            }

            submitter.dataset.originalLabel = submitter.textContent;
            submitter.disabled = true;
            submitter.textContent = 'Memproses…';
        });
    });

    document.querySelectorAll('.alert-auto').forEach((alert) => {
        window.setTimeout(() => {
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(alert).close();
            } else {
                alert.remove();
            }
        }, 4500);
    });
});

