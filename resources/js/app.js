const localeCookieName = 'park_locale';

function applyLocale(locale) {
    const isEnglish = locale === 'en';

    document.documentElement.lang = locale;
    document.querySelectorAll('[data-id][data-en]').forEach((element) => {
        if (element.children.length === 0) {
            element.textContent = isEnglish ? element.dataset.en : element.dataset.id;
        }
    });
    document.querySelectorAll('[data-aria-id][data-aria-en]').forEach((element) => {
        element.setAttribute('aria-label', isEnglish ? element.dataset.ariaEn : element.dataset.ariaId);
    });
    document.querySelectorAll('[data-placeholder-id][data-placeholder-en]').forEach((element) => {
        element.setAttribute('placeholder', isEnglish ? element.dataset.placeholderEn : element.dataset.placeholderId);
    });
    document.querySelectorAll('#language-toggle, .language-toggle').forEach((button) => {
        button.textContent = isEnglish ? 'EN' : 'ID';
        button.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Ganti bahasa ke English');
        button.setAttribute('aria-pressed', String(isEnglish));
    });
}

const localeCookie = document.cookie.split('; ').find((cookie) => cookie.startsWith(`${localeCookieName}=`));
const preferredLocale = localeCookie ? localeCookie.split('=')[1] : null;

if (preferredLocale === 'id' || preferredLocale === 'en') {
    applyLocale(preferredLocale);
}

document.addEventListener(
    'click',
    (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const languageToggle = event.target.closest('#language-toggle, .language-toggle');

        if (!languageToggle) {
            return;
        }

        const currentLocale = document.documentElement.lang === 'en' ? 'en' : 'id';

        setTimeout(() => {
            let selectedLocale = document.documentElement.lang === 'en' ? 'en' : 'id';

            if (selectedLocale === currentLocale) {
                selectedLocale = currentLocale === 'en' ? 'id' : 'en';
                applyLocale(selectedLocale);
            }

            const secureCookie = window.location.protocol === 'https:' ? '; Secure' : '';

            document.cookie = `${localeCookieName}=${selectedLocale}; Path=/; Max-Age=31536000; SameSite=Lax${secureCookie}`;
        });
    },
    true,
);
