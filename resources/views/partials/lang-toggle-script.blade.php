{{-- Shared language toggle script. Requires a button with id="pub-lang-toggle" on the page. --}}
<script>
(function () {
    var btn = document.getElementById('pub-lang-toggle');
    if (!btn) { return; }
    btn.addEventListener('click', function () {
        var isEnglish = document.documentElement.lang !== 'en';
        document.documentElement.lang = isEnglish ? 'en' : 'id';
        btn.textContent = isEnglish ? 'EN' : 'ID';
        btn.setAttribute('aria-label', isEnglish ? 'Switch to Bahasa Indonesia' : 'Ganti bahasa ke English');
        btn.setAttribute('aria-pressed', String(isEnglish));
        document.querySelectorAll('[data-id][data-en]').forEach(function (el) {
            el.textContent = isEnglish ? el.dataset.en : el.dataset.id;
        });
        document.querySelectorAll('[data-alt-id][data-alt-en]').forEach(function (el) {
            el.alt = isEnglish ? el.dataset.altEn : el.dataset.altId;
        });
        document.querySelectorAll('[data-aria-id][data-aria-en]').forEach(function (el) {
            el.setAttribute('aria-label', isEnglish ? el.dataset.ariaEn : el.dataset.ariaId);
        });
    });
})();
</script>
