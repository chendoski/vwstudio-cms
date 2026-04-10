(function () {
    function slugify(text) {
        return text
            .toString()
            .normalize('NFKD')                // normalize accented chars
            .replace(/[\u0300-\u036f]/g, '')  // remove diacritics
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')     // remove invalid chars
            .replace(/\s+/g, '-')             // spaces → dashes
            .replace(/-+/g, '-');              // collapse dashes
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-slug-source]').forEach(function (titleInput) {
            const slugSelector = titleInput.getAttribute('data-slug-source');
            const slugInput = document.querySelector(slugSelector);

            if (!slugInput) return;

            let locked = false;

            slugInput.addEventListener('input', function () {
                locked = slugInput.value.length > 0;
            });

            titleInput.addEventListener('input', function () {
                if (!locked) {
                    slugInput.value = slugify(titleInput.value);
                }
            });
        });
    });
})();
