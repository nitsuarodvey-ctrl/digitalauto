(function () {
    'use strict';

    document.querySelectorAll('[data-lead-form]').forEach(function (form) {
        var messageBox = form.querySelector('[data-lead-form-message]');
        var submitBtn = form.querySelector('.lead-form-submit');

        var pickupDate = form.querySelector('[name="pickup_date"]');
        var returnDate = form.querySelector('[name="return_date"]');
        var today = new Date().toISOString().slice(0, 10);

        if (pickupDate) {
            pickupDate.min = today;
            pickupDate.addEventListener('change', function () {
                if (returnDate) {
                    returnDate.min = pickupDate.value || today;
                }
            });
        }
        if (returnDate) {
            returnDate.min = today;
        }

        function showMessage(text, type) {
            if (!messageBox) {
                return;
            }
            messageBox.hidden = false;
            messageBox.textContent = text;
            messageBox.className = 'lead-form-messages flash flash-' + type;
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            var pickup = new Date(form.pickup_date.value + 'T' + form.pickup_time.value);
            var ret = new Date(form.return_date.value + 'T' + form.return_time.value);

            if (ret <= pickup) {
                showMessage('İade tarihi/saati, alış tarihinden sonra olmalıdır.', 'error');
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Gönderiliyor...';
            }

            fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            })
                .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
                .then(function (result) {
                    if (result.data.success) {
                        showMessage('Talebiniz alındı (Talep No: ' + result.data.lead_number + '). WhatsApp\'a yönlendiriliyorsunuz...', 'success');

                        if (window.dataLayer) {
                            window.dataLayer.push({ event: 'lead_form_submit', lead_number: result.data.lead_number });
                        }

                        setTimeout(function () {
                            window.location.href = result.data.redirect_url;
                        }, 600);
                    } else {
                        showMessage(result.data.message || 'Talep gönderilemedi, lütfen tekrar deneyin.', 'error');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Teklif Al';
                        }
                    }
                })
                .catch(function () {
                    showMessage('Bağlantı hatası oluştu, lütfen tekrar deneyin.', 'error');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Teklif Al';
                    }
                });
        });
    });
})();
