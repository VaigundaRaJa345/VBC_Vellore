(function () {
    const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'gclid'];
    const STORAGE_KEY = 'vbc_vellore_attribution';

    function readStored() {
        try {
            return JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '{}');
        } catch (e) {
            return {};
        }
    }

    function writeStored(data) {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        } catch (e) {
            // Ignore storage errors in restricted contexts
        }
    }

    function captureFromUrl() {
        const params = new URLSearchParams(window.location.search);
        const current = readStored();
        let updated = false;

        KEYS.forEach(function (key) {
            const val = params.get(key);
            if (val) {
                current[key] = val;
                updated = true;
            }
        });

        if (updated) {
            writeStored(current);
        }

        return current;
    }

    function populateForms(attribution) {
        const isPaidAd = Boolean(attribution.gclid) ||
            (attribution.utm_source && attribution.utm_source.toLowerCase() === 'google');

        const pagePath = window.location.pathname === '/' ? 'home' : window.location.pathname.replace(/^\//, '');
        const parts = ['vbcvellore.com', pagePath];
        if (attribution.utm_source) parts.push('src:' + attribution.utm_source);
        if (attribution.utm_medium) parts.push('med:' + attribution.utm_medium);
        if (attribution.utm_campaign) parts.push('cmp:' + attribution.utm_campaign);
        if (attribution.gclid) parts.push('gclid:' + attribution.gclid);
        const siteSourceTag = parts.join(' | ').slice(0, 250);

        document.querySelectorAll('form[data-zoho-webform]').forEach(function (form) {
            const setField = function (name, value) {
                const input = form.querySelector('input[name="' + name + '"]');
                if (input && value !== undefined && value !== null) {
                    input.value = value;
                }
            };

            setField('zc_gad', attribution.gclid || '');
            setField('Lead Source', isPaidAd ? 'Advertisement' : 'Website');
            setField('LEADCF10', siteSourceTag);

            form.addEventListener('submit', function () {
                const payload = new Blob([JSON.stringify({
                    campus_slug: 'vellore',
                    page_path: window.location.pathname || '/',
                    lead_source: isPaidAd ? 'Advertisement' : 'Website',
                    grade: (form.querySelector('[name="LEADCF6"]') || {}).value || '',
                    utm_source: attribution.utm_source || '',
                    utm_campaign: attribution.utm_campaign || ''
                })], { type: 'application/json' });

                if (navigator.sendBeacon) {
                    navigator.sendBeacon('/api/v1/track/enquiry', payload);
                } else {
                    fetch('/api/v1/track/enquiry', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: payload,
                        keepalive: true
                    }).catch(function () {});
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const attribution = captureFromUrl();
        populateForms(attribution);
    });
})();
