/* Homepage section builder (repeatable rows) */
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

/* Media image picker (choose a featured image from the Media library) */
(() => {
    const pickers = document.querySelectorAll('[data-media-picker]');
    if (!pickers.length) {
        return;
    }

    pickers.forEach((picker) => {
        const input = picker.querySelector('[data-media-input]');
        const preview = picker.querySelector('[data-media-preview]');
        const tiles = picker.querySelectorAll('[data-media-pick]');
        const clearBtn = picker.querySelector('[data-media-clear]');
        if (!input) {
            return;
        }

        const highlight = (activeId) => {
            tiles.forEach((t) => {
                t.classList.toggle('border-primary', t.getAttribute('data-id') === activeId);
                t.classList.toggle('border-2', t.getAttribute('data-id') === activeId);
            });
        };

        tiles.forEach((tile) => {
            tile.addEventListener('click', () => {
                const id = tile.getAttribute('data-id');
                input.value = id;
                highlight(id);
                if (preview) {
                    const img = tile.querySelector('img');
                    preview.innerHTML = img ? img.outerHTML : '';
                }
            });
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                input.value = '';
                highlight(null);
                if (preview) {
                    preview.innerHTML = '<span class="text-muted small">No image</span>';
                }
            });
        }
    });
})();
