/**
 * Add, remove and move entries in the lists of a page section.
 *   <div data-list="sections[3][data][items]"> <div data-item="0">…</div> <button data-list-add>
 * Order on screen is the order saved: the server renumbers the entries.
 */
let added = 1000;

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-list-add], [data-item-remove], [data-item-up], [data-item-down]');
    if (!button) return;

    const item = button.closest('[data-item]');

    if (button.matches('[data-list-add]')) {
        const list = button.closest('[data-list]');
        const items = list.querySelector(':scope > [data-items]');
        const last = items.querySelector(':scope > [data-item]:last-child');
        if (!last) return;

        const copy = last.cloneNode(true);
        const from = `${list.dataset.list}[${last.dataset.item}]`;
        const to = `${list.dataset.list}[${++added}]`;

        copy.dataset.item = added;
        [copy, ...copy.querySelectorAll('*')].forEach((element) => {
            [...element.attributes].forEach((attribute) => {
                if (attribute.value.includes(from)) element.setAttribute(attribute.name, attribute.value.replaceAll(from, to));
            });
        });
        copy.querySelectorAll('input:not([type=hidden]):not([type=checkbox]), textarea').forEach((field) => {
            field.value = '';
            field.textContent = '';
        });
        copy.querySelectorAll('[data-media]').forEach((field) => {
            field.dataset.media = 'null';
            field.querySelector('input[type=hidden]').setAttribute('value', '');
        });

        items.appendChild(copy);
        copy.querySelector('input:not([type=hidden]), textarea')?.focus();
    } else if (button.matches('[data-item-remove]')) {
        if (item.parentElement.children.length === 1) {
            window.alert('A list needs at least one entry. Switch the whole section off to hide it.');
        } else if (window.confirm('Remove this entry?')) {
            item.remove();
        }
    } else if (button.matches('[data-item-up]') && item.previousElementSibling) {
        item.parentElement.insertBefore(item, item.previousElementSibling);
    } else if (button.matches('[data-item-down]') && item.nextElementSibling) {
        item.parentElement.insertBefore(item.nextElementSibling, item);
    }
});
