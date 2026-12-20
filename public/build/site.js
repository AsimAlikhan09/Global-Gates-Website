/* Global Gates — Passport Journey. Minimal, dependency-free behaviour. */
(function () {
    'use strict';

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Analytics hook. Pushes to window.dataLayer and calls gtag when a real
       tag manager is present. No trackers are bundled here. */
    window.ggTrack = function (name, props) {
        try {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push(Object.assign({ event: name }, props || {}));
            if (typeof window.gtag === 'function') {
                window.gtag('event', name, props || {});
            }
        } catch (e) { /* never break the page for analytics */ }
    };

    /* whatsapp_click — any element tagged data-gg-whatsapp. */
    document.addEventListener('click', function (e) {
        var el = e.target.closest ? e.target.closest('[data-gg-whatsapp]') : null;
        if (el) {
            window.ggTrack('whatsapp_click', { location: el.getAttribute('data-gg-whatsapp') || 'unknown' });
        }
    }, true);

    /* Keep the campaign a visitor came from until they fill in a form. */
    function initCampaign() {
        var keys = ['utm_source', 'utm_medium', 'utm_campaign'];
        try {
            var params = new URLSearchParams(location.search);
            keys.forEach(function (key) { if (params.get(key)) { sessionStorage.setItem(key, params.get(key).slice(0, 80)); } });
            document.querySelectorAll('form[data-utm], form:has([name="utm_source"])').forEach(function (form) {
                keys.forEach(function (key) {
                    var input = form.querySelector('[name="' + key + '"]');
                    if (!input) {
                        input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        form.appendChild(input);
                    }
                    input.value = input.value || sessionStorage.getItem(key) || '';
                });
            });
        } catch (e) { /* storage may be blocked */ }
    }

    /* Scroll reveal (opacity/transform only — no layout shift). */
    function initReveal() {
        var nodes = document.querySelectorAll('.reveal');
        if (!nodes.length) { return; }
        if (reduce || !('IntersectionObserver' in window)) {
            for (var i = 0; i < nodes.length; i++) { nodes[i].classList.add('is-visible'); }
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        for (var j = 0; j < nodes.length; j++) { io.observe(nodes[j]); }
    }

    /* Loaded with defer, so the page is already parsed here. */
    initReveal();
    initCampaign();
})();
