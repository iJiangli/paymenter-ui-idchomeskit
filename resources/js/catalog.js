/* IDC.Homes UI Kit: local catalog filtering only. No network or business actions. */
(() => {
    'use strict';
    const root = document.querySelector('.idchomesui-catalog');
    if (!root) return;
    const cards = Array.from(root.querySelectorAll('[data-idchomesui-candidate]'));
    const group = root.querySelector('[name="group"]');
    const category = root.querySelector('[name="category"]');
    const level = root.querySelector('[name="level"]');
    const search = root.querySelector('[name="search"]');
    const count = root.querySelector('[data-idchomesui-count]');
    const empty = root.querySelector('[data-idchomesui-empty]');
    function apply() {
        let visible = 0;
        const query = search.value.trim().toLocaleLowerCase();
        for (const card of cards) {
            const match = (!group.value || card.dataset.group === group.value)
                && (!category.value || card.dataset.category === category.value)
                && (!level.value || card.dataset.level === level.value)
                && (!query || card.dataset.search.toLocaleLowerCase().includes(query));
            card.hidden = !match;
            if (match) visible++;
        }
        count.textContent = String(visible);
        empty.hidden = visible !== 0;
    }
    [group, category, level].forEach(field => field.addEventListener('change', apply));
    search.addEventListener('input', apply);
    root.querySelector('[data-idchomesui-reset]').addEventListener('click', () => {
        [group, category, level, search].forEach(field => { field.value = ''; });
        apply();
    });
    apply();
})();
