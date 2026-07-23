(function () {
    'use strict';

    var toggle = document.getElementById('siteNavToggle');
    var nav = document.getElementById('siteNav');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Arac detay galerisi: kucuk resme tiklayinca buyuk gorseli degistir.
    var gallery = document.querySelector('[data-vehicle-gallery]');
    if (gallery) {
        var mainImage = gallery.querySelector('[data-gallery-main]');
        gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                var fullSrc = thumb.getAttribute('data-full');
                if (mainImage && fullSrc) {
                    mainImage.setAttribute('src', fullSrc);
                    mainImage.setAttribute('alt', thumb.getAttribute('alt') || '');
                }
                gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (t) {
                    t.classList.remove('is-active');
                });
                thumb.classList.add('is-active');
            });
        });
    }

    // SSS akordiyonu
    document.querySelectorAll('[data-faq-item] > summary').forEach(function (summary) {
        summary.addEventListener('click', function () {
            var parent = summary.parentElement;
            document.querySelectorAll('[data-faq-item]').forEach(function (item) {
                if (item !== parent) {
                    item.removeAttribute('open');
                }
            });
        });
    });
})();
