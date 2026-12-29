/* --------------------------------------------------------------------------
 | 1. Landing page: filter katalog menu (kategori, label preferensi, search)
 | ------------------------------------------------------------------------ */
(function initMenuFilter() {
    const grid = document.getElementById('menu-grid');

    if (!grid) {
        return;
    }

    const categoryTabs = Array.from(document.querySelectorAll('.category-tab'));
    const tagFilters = Array.from(document.querySelectorAll('.tag-filter'));
    const searchInput = document.getElementById('menu-search');
    const emptyMsg = document.getElementById('menu-empty');
    const cards = Array.from(grid.querySelectorAll('.menu-card'));

    let activeCategory = 'all';
    let activeTag = null;
    let searchQuery = '';

    const categoryActiveClasses = ['bg-light-primary', 'text-light-on-primary'];
    const categoryIdleClasses = ['border', 'border-light-outline-variant', 'bg-light-surface-container-lowest', 'text-light-on-surface', 'hover:bg-light-surface-container'];
    const tagActiveClasses = ['bg-light-secondary-container', 'text-light-on-secondary-container'];
    const tagIdleClasses = ['border', 'border-light-outline-variant', 'bg-light-surface-container-lowest', 'text-light-on-surface', 'hover:bg-light-surface-container'];

    function filterMenu() {
        let visibleCount = 0;

        cards.forEach((card) => {
            const category = card.getAttribute('data-category') || '';
            const tags = (card.getAttribute('data-tags') || '')
                .split(',')
                .map((tag) => tag.trim())
                .filter(Boolean);
            const name = card.getAttribute('data-name') || '';

            const matchCategory = activeCategory === 'all' || category === activeCategory;
            const matchTag = !activeTag || tags.includes(activeTag);
            const matchSearch = !searchQuery || name.includes(searchQuery);

            if (matchCategory && matchTag && matchSearch) {
                card.removeAttribute('hidden');
                visibleCount += 1;
            } else {
                card.setAttribute('hidden', '');
            }
        });

        if (emptyMsg) {
            if (visibleCount === 0) {
                emptyMsg.removeAttribute('hidden');
            } else {
                emptyMsg.setAttribute('hidden', '');
            }
        }
    }

    categoryTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeCategory = tab.getAttribute('data-category') || 'all';

            categoryTabs.forEach((candidate) => {
                const isSelected = candidate === tab;
                candidate.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                candidate.classList.remove(...categoryActiveClasses, ...categoryIdleClasses);

                if (isSelected) {
                    candidate.classList.add(...categoryActiveClasses);
                } else {
                    candidate.classList.add(...categoryIdleClasses);
                }
            });

            filterMenu();
        });
    });

    tagFilters.forEach((button) => {
        button.addEventListener('click', () => {
            const tag = button.getAttribute('data-tag') || '';
            activeTag = activeTag === tag ? null : tag;

            tagFilters.forEach((candidate) => {
                const isActive = candidate.getAttribute('data-tag') === activeTag;
                candidate.classList.remove(...tagActiveClasses, ...tagIdleClasses);
                candidate.setAttribute('aria-pressed', isActive ? 'true' : 'false');

                if (isActive) {
                    candidate.classList.add(...tagActiveClasses);
                } else {
                    candidate.classList.add(...tagIdleClasses);
                }
            });

            filterMenu();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', (event) => {
            searchQuery = (event.target.value || '').toLowerCase().trim();
            filterMenu();
        });
    }
})();

/* --------------------------------------------------------------------------
 | 2. Form reservasi publik: cegah submit ganda & scroll ke pesan error
 | ------------------------------------------------------------------------ */
(function initReservationForm() {
    const errors = document.getElementById('reservation-errors');

    if (errors) {
        errors.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    const form = document.getElementById('reservation-form');

    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        if (form.dataset.submitting === '1') {
            event.preventDefault();
            return;
        }

        form.dataset.submitting = '1';
        const submitButton = document.getElementById('res-submit');

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.classList.add('opacity-60', 'cursor-not-allowed');
            const label = submitButton.querySelector('span:last-child');

            if (label) {
                label.textContent = 'Mengirim Pengajuan...';
            }
        }
    });
})();

/* --------------------------------------------------------------------------
 | 3. Admin: sidebar mobile
 | ------------------------------------------------------------------------ */
(function initAdminSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-sidebar-overlay');

    if (!sidebar || !overlay) {
        return;
    }

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', openSidebar);
    });

    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        button.addEventListener('click', closeSidebar);
    });

    overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });
})();

/* --------------------------------------------------------------------------
 | 4. Admin: konfirmasi sebelum submit form destruktif
 | ------------------------------------------------------------------------ */
(function initConfirmForms() {
    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const message = form.getAttribute('data-confirm');

        if (message && !window.confirm(message)) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }, true);
})();

/* --------------------------------------------------------------------------
 | 5. Admin: repeater dinamis (highlight hero & fasilitas)
 | ------------------------------------------------------------------------ */
(function initRepeaters() {
    document.addEventListener('click', (event) => {
        const addButton = event.target.closest('[data-repeater-add]');

        if (addButton) {
            const name = addButton.getAttribute('data-repeater-add');
            const container = document.querySelector(`[data-repeater="${name}"]`);
            const template = document.querySelector(`template[data-repeater-template="${name}"]`);

            if (!container || !template) {
                return;
            }

            const nextIndex = Number(addButton.getAttribute('data-repeater-next') || container.querySelectorAll('[data-repeater-row]').length);
            addButton.setAttribute('data-repeater-next', String(nextIndex + 1));

            const wrapper = document.createElement('div');
            wrapper.innerHTML = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
            const row = wrapper.firstElementChild;

            if (row) {
                container.appendChild(row);
                const firstInput = row.querySelector('input, textarea, select');

                if (firstInput) {
                    firstInput.focus();
                }
            }

            return;
        }

        const removeButton = event.target.closest('[data-repeater-remove]');

        if (removeButton) {
            const row = removeButton.closest('[data-repeater-row]');

            if (row) {
                row.remove();
            }
        }
    });
})();

/* --------------------------------------------------------------------------
 | 6. Admin: Media Picker Dialog (pakai window.__mediaAssets dari layout)
 | ------------------------------------------------------------------------ */
(function initMediaPicker() {
    const dialog = document.getElementById('media-picker-dialog');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const grid = dialog.querySelector('[data-media-grid]');
    const search = dialog.querySelector('[data-media-search]');
    const empty = dialog.querySelector('[data-media-empty]');
    const placeholder = dialog.getAttribute('data-placeholder') || '/images/placeholder.svg';
    const assets = Array.isArray(window.__mediaAssets) ? window.__mediaAssets : [];

    const state = {
        inputId: null,
        previewId: null,
        mode: 'id',
        selectedId: null,
    };

    function currentInput() {
        return state.inputId ? document.getElementById(state.inputId) : null;
    }

    function currentPreview() {
        return state.previewId ? document.getElementById(state.previewId) : null;
    }

    function setPreview(url, alt) {
        const preview = currentPreview();

        if (!preview) {
            return;
        }

        if (url) {
            preview.src = url;
            preview.alt = alt || 'Pratinjau gambar';
            preview.classList.remove('opacity-40', 'p-6');
        } else {
            preview.src = placeholder;
            preview.alt = 'Belum ada gambar dipilih';
            preview.classList.add('opacity-40', 'p-6');
        }
    }

    function selectAsset(asset) {
        const input = currentInput();

        if (input) {
            input.value = state.mode === 'path' ? asset.path : String(asset.id);
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        setPreview(asset.url, asset.alt);
        dialog.close();
    }

    function renderGrid() {
        if (!grid) {
            return;
        }

        const query = (search?.value || '').toLowerCase().trim();
        const filtered = assets.filter((asset) => {
            if (!query) {
                return true;
            }

            return `${asset.name || ''} ${asset.alt || ''} ${asset.path || ''}`.toLowerCase().includes(query);
        });

        grid.innerHTML = '';

        filtered.forEach((asset) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'group text-left rounded-lg border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden hover:border-light-primary transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary';
            button.dataset.mediaSelect = String(asset.id);

            if (state.selectedId !== null && String(state.selectedId) === String(asset.id)) {
                button.classList.add('ring-2', 'ring-light-primary');
            }

            const image = document.createElement('img');
            image.src = asset.url;
            image.alt = asset.alt || 'Media';
            image.loading = 'lazy';
            image.className = 'w-full aspect-[4/3] object-cover bg-light-surface-container';
            image.onerror = () => {
                image.src = placeholder;
            };

            const caption = document.createElement('span');
            caption.className = 'block px-2.5 py-2 font-label text-label-sm text-light-on-surface truncate';
            caption.textContent = asset.alt || asset.name || `Media #${asset.id}`;

            button.appendChild(image);
            button.appendChild(caption);
            button.addEventListener('click', () => selectAsset(asset));
            grid.appendChild(button);
        });

        if (empty) {
            if (filtered.length === 0) {
                empty.removeAttribute('hidden');
            } else {
                empty.setAttribute('hidden', '');
            }
        }
    }

    document.addEventListener('click', (event) => {
        const opener = event.target.closest('[data-media-open]');

        if (!opener) {
            return;
        }

        event.preventDefault();
        state.inputId = opener.getAttribute('data-media-target');
        state.previewId = opener.getAttribute('data-media-preview');
        state.mode = opener.getAttribute('data-media-mode') === 'path' ? 'path' : 'id';

        const input = currentInput();
        state.selectedId = input && input.value !== '' ? input.value : null;

        if (search) {
            search.value = '';
        }

        renderGrid();

        if (!dialog.open) {
            dialog.showModal();
        }
    });

    dialog.querySelectorAll('[data-media-close]').forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    const clearButton = dialog.querySelector('[data-media-clear]');

    if (clearButton) {
        clearButton.addEventListener('click', () => {
            const input = currentInput();

            if (input) {
                input.value = '';
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }

            setPreview(null, null);
            state.selectedId = null;
            dialog.close();
        });
    }

    if (search) {
        search.addEventListener('input', renderGrid);
    }
})();
