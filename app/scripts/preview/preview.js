/*
 * Static preview behaviour.
 *
 * The real website submits these forms to a Laravel backend. In the static
 * preview there is no server, so this script simulates the flow in the browser
 * using the same seed data (embedded as JSON by scripts/build-preview.mjs).
 */
(function () {
    'use strict';

    var COPY = {
        strong: {
            title: 'Strong',
            body: 'You meet the key requirements for this program. The next step is to confirm your documents.'
        },
        possible: {
            title: 'Possible',
            body: 'You are close. Improving your English test score or work experience can move you to Strong.'
        },
        not_yet: {
            title: 'Not Yet',
            body: 'You are not yet eligible. We will show you exactly what to fix before applying.'
        }
    };

    function bandFromRatio(ratio) {
        if (ratio >= 0.7) return 'strong';
        if (ratio >= 0.4) return 'possible';
        return 'not_yet';
    }

    function readSchema(form) {
        var node = document.getElementById('gg-elig-data');
        if (!node) return null;
        try {
            return JSON.parse(node.textContent);
        } catch (e) {
            return null;
        }
    }

    function isEligibilityForm(form) {
        return form.querySelector('[name^="answers["]') !== null;
    }

    function renderEligibilityResult(form, schema) {
        var byKey = {};
        (schema.fields || []).forEach(function (f) { byKey[f.key] = f; });

        var score = 0;
        var max = 0;
        (schema.fields || []).forEach(function (f) { max += f.weight || 0; });

        Array.prototype.forEach.call(form.querySelectorAll('[name^="answers["]'), function (el) {
            var key = el.name.slice('answers['.length, -1);
            var field = byKey[key];
            if (!field) return;
            var qualifying = (field.rules && field.rules.qualifying) || [];
            if (qualifying.indexOf(el.value) !== -1) score += field.weight || 0;
        });

        var band = bandFromRatio(max > 0 ? score / max : 0);
        var copy = COPY[band];

        var panel = document.createElement('div');
        panel.className = 'gg-result gg-result--' + band;
        panel.innerHTML =
            '<div class="gg-result__band">' + copy.title + '</div>' +
            '<div class="gg-result__score">Eligibility score: ' + score + ' / ' + max + '</div>' +
            '<p class="gg-result__copy">' + copy.body + '</p>' +
            '<div class="gg-actions">' +
            '<a class="gg-btn gg-btn--primary" href="book.html">Book a consultation</a>' +
            '<button type="button" class="gg-btn gg-btn--ghost" data-gg-retry>Try again</button>' +
            '</div>' +
            '<p class="gg-result__copy" style="font-size:12px;color:#64748b;margin-top:.9rem">' +
            'This is a simulated result. The full website saves it as a lead and alerts the team.</p>';

        form.style.display = 'none';
        form.parentNode.insertBefore(panel, form.nextSibling);

        panel.querySelector('[data-gg-retry]').addEventListener('click', function () {
            panel.parentNode.removeChild(panel);
            form.style.display = '';
            form.reset();
        });
    }

    function renderGenericToast(form) {
        var next = form.nextElementSibling;
        if (next && next.classList.contains('gg-toast')) return;
        var note = document.createElement('div');
        note.className = 'gg-toast';
        note.textContent = 'Preview mode: in the full website this form saves your details and notifies the Global Gates team.';
        form.parentNode.insertBefore(note, form.nextSibling);
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form || form.tagName !== 'FORM') return;
        event.preventDefault();

        var schema = isEligibilityForm(form) ? readSchema(form) : null;
        if (schema) {
            renderEligibilityResult(form, schema);
        } else {
            renderGenericToast(form);
        }
    });

    // Label the simulated forms up front.
    document.addEventListener('DOMContentLoaded', function () {
        Array.prototype.forEach.call(document.querySelectorAll('form'), function (form) {
            if (form.querySelector('.gg-demo-note')) return;
            var note = document.createElement('p');
            note.className = 'gg-demo-note';
            note.textContent = isEligibilityForm(form)
                ? 'Preview mode: this eligibility check runs entirely in your browser using demo data.'
                : 'Preview mode: form submissions are simulated (nothing is sent or stored).';
            form.appendChild(note);
        });
    });
})();
