(() => {
    const addButton = document.querySelector('[data-add-section]');
    const list = document.querySelector('[data-section-list]');
    const template = document.querySelector('[data-section-template]');

    if (!addButton || !list || !template) {
        return;
    }

    const renameFields = (wrapper, index) => {
        wrapper.querySelectorAll('[data-name]').forEach((field) => {
            const name = field.getAttribute('data-name');
            field.name = `sections[${index}][${name}]`;
            field.id = `sections_${index}_${name}`;

            if (field.type === 'checkbox') {
                field.checked = true;
            } else if (field.tagName === 'SELECT') {
                field.selectedIndex = 0;
            } else {
                field.value = field.tagName === 'TEXTAREA' ? '' : (field.value === '0' ? '0' : '');
            }
        });
    };

    addButton.addEventListener('click', () => {
        const index = list.querySelectorAll('[data-section-item]').length;
        const clone = template.content.firstElementChild.cloneNode(true);
        renameFields(clone, index);
        list.appendChild(clone);
    });
})();
