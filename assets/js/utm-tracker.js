/**
 * Krayin CRM UTM Tracker
 * Captures UTM parameters from URL and saves them to cookies
 */
(function () {
    'use strict';

    const config = window.wcKrayinUTM || {
        cookie_domain: '',
        cookie_path: '/',
        duration_days: 30
    };

    const trackedParams = [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content'
    ];

    /**
     * Set a cookie
     */
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }

        // Use provided domain or default to current host
        let domain = config.cookie_domain ? "; domain=" + config.cookie_domain : "";
        let path = config.cookie_path ? "; path=" + config.cookie_path : "; path=/";

        document.cookie = name + "=" + (encodeURIComponent(value) || "") + expires + domain + path + "; SameSite=Lax";
    }

    /**
     * Get URL parameter
     */
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    }

    /**
     * Main execution
     */
    function init() {
        // Check for UTMs in URL
        let foundAny = false;

        trackedParams.forEach(function (param) {
            const value = getUrlParameter(param);

            if (value) {
                // If found, save to cookie with prefix 'krayin_'
                // Example: krayin_utm_source
                setCookie('krayin_' + param, value, config.duration_days);
                foundAny = true;
                console.log('[Krayin UTM] Captured:', param, value);
            }
        });

        if (foundAny) {
            console.log('[Krayin UTM] Tracking cookies updated.');
        }
    }

    // Run on load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
