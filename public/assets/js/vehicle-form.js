(function () {
    'use strict';

    // ---- Sekme gecisi ----
    var tabs = document.querySelectorAll('[data-tab-target]');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = tab.getAttribute('data-tab-target');

            document.querySelectorAll('[data-tab-target]').forEach(function (t) {
                t.classList.remove('is-active');
            });
            tab.classList.add('is-active');

            document.querySelectorAll('[data-tab-panel]').forEach(function (panel) {
                panel.hidden = panel.getAttribute('data-tab-panel') !== target;
            });
        });
    });

    // ---- Medya yoneticisi ----
    var manager = document.querySelector('[data-image-manager]');
    if (!manager) {
        return;
    }

    var vehicleId = manager.getAttribute('data-vehicle-id');
    var csrfToken = manager.getAttribute('data-csrf');
    var baseUrl = window.location.origin;
    var grid = manager.querySelector('[data-image-grid]');

    function apiUrl(path) {
        return baseUrl + '/admin/araclar/' + vehicleId + path;
    }

    function refreshPage() {
        window.location.reload();
    }

    // Fotograf yukleme
    var uploadForm = manager.querySelector('[data-upload-form]');
    var photoInput = document.getElementById('photo-input');

    if (photoInput) {
        photoInput.addEventListener('change', function () {
            var files = Array.prototype.slice.call(photoInput.files || []);
            files.forEach(uploadPhoto);
        });
    }

    function uploadPhoto(file) {
        var formData = new FormData();
        formData.append('photo', file);
        formData.append('_csrf_token', csrfToken);

        fetch(apiUrl('/gorseller'), { method: 'POST', body: formData })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    refreshPage();
                } else {
                    alert(data.message || 'Yükleme başarısız oldu.');
                }
            })
            .catch(function () {
                alert('Yükleme sırasında bir hata oluştu.');
            });
    }

    // Kapak / silme
    grid.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-action]');
        if (!button) {
            return;
        }

        var card = button.closest('[data-image-id]');
        var imageId = card.getAttribute('data-image-id');
        var action = button.getAttribute('data-action');

        if (action === 'set-cover') {
            fetch(apiUrl('/gorseller/' + imageId + '/kapak'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
                body: JSON.stringify({}),
            }).then(function () { refreshPage(); });
        }

        if (action === 'delete-image') {
            if (!confirm('Bu görseli silmek istediğinize emin misiniz?')) {
                return;
            }
            fetch(apiUrl('/gorseller/' + imageId + '/sil'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
                body: JSON.stringify({}),
            }).then(function () { refreshPage(); });
        }
    });

    // Surukle-birak siralama
    var dragged = null;

    grid.addEventListener('dragstart', function (event) {
        var card = event.target.closest('[data-image-id]');
        if (card) {
            dragged = card;
            event.dataTransfer.effectAllowed = 'move';
        }
    });

    grid.addEventListener('dragover', function (event) {
        event.preventDefault();
        var card = event.target.closest('[data-image-id]');
        if (!card || card === dragged) {
            return;
        }
        var rect = card.getBoundingClientRect();
        var isAfter = event.clientX - rect.left > rect.width / 2;
        card.parentNode.insertBefore(dragged, isAfter ? card.nextSibling : card);
    });

    grid.addEventListener('drop', function () {
        var ids = Array.prototype.map.call(grid.querySelectorAll('[data-image-id]'), function (el) {
            return parseInt(el.getAttribute('data-image-id'), 10);
        });

        fetch(apiUrl('/gorseller/sirala'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
            body: JSON.stringify({ ids: ids, _csrf_token: csrfToken }),
        });
    });

    // Video ekleme
    var videoForm = manager.querySelector('[data-video-form]');
    if (videoForm) {
        videoForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var input = document.getElementById('video_url');

            fetch(apiUrl('/video'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'video_url=' + encodeURIComponent(input.value) + '&_csrf_token=' + encodeURIComponent(csrfToken),
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.success) {
                        refreshPage();
                    } else {
                        alert(data.message || 'Video eklenemedi.');
                    }
                });
        });
    }
})();
