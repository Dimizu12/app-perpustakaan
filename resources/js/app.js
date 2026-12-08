import './bootstrap';

// Show a small spinner on the primary submit button while a POST/PUT form is sent.
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (! (form instanceof HTMLFormElement) || form.method.toLowerCase() === 'get') {
        return;
    }

    const button = form.querySelector('button[type="submit"].btn');

    if (! button || button.disabled) {
        return;
    }

    button.disabled = true;
    button.dataset.originalHtml = button.innerHTML;
    button.innerHTML = '<span class="spinner" aria-hidden="true"></span><span>Saving...</span>';
});

// Mobile navigation drawer.
function initNav() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (! toggle || ! menu) {
        return;
    }

    const openIcon = toggle.querySelector('[data-nav-icon-open]');
    const closeIcon = toggle.querySelector('[data-nav-icon-close]');

    const setOpen = (open) => {
        menu.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        openIcon?.classList.toggle('hidden', open);
        closeIcon?.classList.toggle('hidden', ! open);
    };

    toggle.addEventListener('click', () => {
        setOpen(! menu.classList.contains('is-open'));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });
}

// Async typeahead comboboxes (members, books, staff).
function initComboboxes() {
    document.querySelectorAll('[data-combobox]').forEach((root) => {
        if (root.dataset.comboboxReady === '1') {
            return;
        }

        root.dataset.comboboxReady = '1';

        const input = root.querySelector('[data-combobox-input]');
        const results = root.querySelector('[data-combobox-results]');
        const chips = root.querySelector('[data-combobox-chips]');
        const spinner = root.querySelector('[data-combobox-spinner]');
        const status = root.querySelector('[data-combobox-status]');

        if (! input || ! results || ! chips) {
            return;
        }

        const multiple = root.dataset.multiple === '1';
        const name = root.dataset.name || input.name;
        const url = root.dataset.url;
        const minChars = Number.parseInt(root.dataset.minChars || '2', 10);
        const autoSubmit = root.dataset.autoSubmit === '1';
        const emptyMessage = root.dataset.emptyMessage || 'No matches found.';
        const selected = new Set(
            [...root.querySelectorAll('[data-combobox-hidden]')].map((hidden) => String(hidden.value))
        );

        let debounceTimer = null;
        let controller = null;
        let requestId = 0;
        let options = [];
        let activeIndex = -1;

        const setStatus = (text) => {
            if (status) {
                status.textContent = text;
            }
        };

        const setExpanded = (expanded) => {
            input.setAttribute('aria-expanded', String(expanded));

            if (! expanded) {
                input.removeAttribute('aria-activedescendant');
            }
        };

        const close = () => {
            results.classList.add('hidden');
            setExpanded(false);
            activeIndex = -1;
            options = [];
        };

        const open = () => {
            results.classList.remove('hidden');
            setExpanded(true);
        };

        const submitFilter = () => {
            if (autoSubmit && input.form) {
                input.form.requestSubmit();
            }
        };

        const removeChip = (chip) => {
            const hidden = chip.querySelector('[data-combobox-hidden]');

            if (hidden) {
                selected.delete(String(hidden.value));
            }

            chip.remove();
            input.focus();
            submitFilter();
        };

        const addChip = (item) => {
            const chip = document.createElement('span');
            chip.className = 'combobox-chip';
            chip.dataset.comboboxChip = '';
            chip.dataset.id = String(item.id);

            const text = document.createElement('span');
            text.className = 'combobox-chip-text';

            const label = document.createElement('span');
            label.className = 'combobox-chip-label';
            label.textContent = item.label;
            text.appendChild(label);

            if (item.meta) {
                const meta = document.createElement('span');
                meta.className = 'combobox-chip-meta';
                meta.textContent = item.meta;
                text.appendChild(meta);
            }

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'combobox-chip-remove';
            remove.dataset.comboboxRemove = '';
            remove.setAttribute('aria-label', `Remove ${item.label}`);
            remove.innerHTML = '<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>';
            remove.addEventListener('click', () => removeChip(chip));

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = multiple ? `${name}[]` : name;
            hidden.value = String(item.id);
            hidden.dataset.comboboxHidden = '';

            chip.append(text, remove, hidden);
            chips.appendChild(chip);
            selected.add(String(item.id));
        };

        const choose = (item) => {
            if (item.stock !== undefined && Number(item.stock) < 1) {
                return;
            }

            if (item.status && item.status !== 'active') {
                return;
            }

            if (multiple && selected.has(String(item.id))) {
                return;
            }

            if (! multiple) {
                [...chips.querySelectorAll('[data-combobox-chip]')].forEach((chip) => chip.remove());
                selected.clear();
            }

            addChip(item);
            input.value = '';
            close();
            setStatus(`${item.label} selected.`);
            input.focus();
            submitFilter();
        };

        const moveActive = (direction) => {
            if (! options.length) {
                return;
            }

            let next = activeIndex;

            for (let step = 0; step < options.length; step += 1) {
                next = (next + direction + options.length) % options.length;

                if (! options[next].disabled) {
                    activeIndex = next;
                    break;
                }
            }

            options.forEach((option, index) => {
                option.classList.toggle('is-active', index === activeIndex);
            });

            if (activeIndex >= 0) {
                input.setAttribute('aria-activedescendant', options[activeIndex].id);
                options[activeIndex].scrollIntoView({ block: 'nearest' });
            }
        };

        const renderOptions = (items) => {
            results.replaceChildren();
            options = [];
            activeIndex = -1;

            if (! items.length) {
                const empty = document.createElement('div');
                empty.className = 'combobox-empty';
                empty.textContent = emptyMessage;
                results.appendChild(empty);
                open();
                setStatus(emptyMessage);

                return;
            }

            items.forEach((item, index) => {
                const isSelected = multiple && selected.has(String(item.id));
                const isOutOfStock = item.stock !== undefined && Number(item.stock) < 1;
                const isInactive = item.status !== undefined && item.status !== 'active';

                const option = document.createElement('button');
                option.type = 'button';
                option.className = 'combobox-option';
                option.id = `${input.id}-option-${index}`;
                option.setAttribute('role', 'option');
                option.setAttribute('aria-selected', String(isSelected));
                option.disabled = isSelected || isOutOfStock || isInactive;

                const text = document.createElement('span');
                text.className = 'min-w-0';

                const label = document.createElement('span');
                label.className = 'combobox-option-label';
                label.textContent = item.label;
                text.appendChild(label);

                if (item.meta) {
                    const meta = document.createElement('span');
                    meta.className = 'combobox-option-meta';
                    meta.textContent = item.meta;
                    text.appendChild(meta);
                }

                option.appendChild(text);

                if (isSelected) {
                    const badge = document.createElement('span');
                    badge.className = 'chip shrink-0';
                    badge.textContent = 'Selected';
                    option.appendChild(badge);
                } else if (isOutOfStock) {
                    const badge = document.createElement('span');
                    badge.className = 'chip shrink-0';
                    badge.textContent = 'Out of stock';
                    option.appendChild(badge);
                } else if (isInactive) {
                    const badge = document.createElement('span');
                    badge.className = 'chip shrink-0';
                    badge.textContent = 'Non-active';
                    option.appendChild(badge);
                } else if (item.stock !== undefined) {
                    const badge = document.createElement('span');
                    badge.className = 'chip shrink-0';
                    badge.textContent = `${item.stock} in stock`;
                    option.appendChild(badge);
                }

                option.addEventListener('mousedown', (event) => event.preventDefault());
                option.addEventListener('click', () => choose(item));

                results.appendChild(option);
                options.push(option);
            });

            open();
            setStatus(`${items.length} ${items.length === 1 ? 'result' : 'results'} available.`);
        };

        const fetchOptions = async (query, autoSelectSingle = false) => {
            const currentRequest = requestId + 1;
            requestId = currentRequest;
            controller?.abort();
            controller = new AbortController();
            spinner?.classList.remove('hidden');

            try {
                const endpoint = new URL(url, window.location.origin);
                endpoint.searchParams.set('q', query);

                const response = await fetch(endpoint.toString(), {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: controller.signal,
                });

                if (! response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const payload = await response.json();

                if (currentRequest !== requestId) {
                    return;
                }

                const items = Array.isArray(payload.data) ? payload.data : [];
                renderOptions(items);

                if (autoSelectSingle && items.length === 1) {
                    const item = items[0];
                    const canSelect = (item.stock === undefined || Number(item.stock) > 0)
                        && (item.status === undefined || item.status === 'active');

                    if (canSelect) {
                        choose(item);
                    }
                }
            } catch (error) {
                if (error.name === 'AbortError' || currentRequest !== requestId) {
                    return;
                }

                results.replaceChildren();
                const empty = document.createElement('div');
                empty.className = 'combobox-empty';
                empty.textContent = 'Could not load results. Try again.';
                results.appendChild(empty);
                open();
                setStatus('Could not load results.');
            } finally {
                if (currentRequest === requestId) {
                    spinner?.classList.add('hidden');
                }
            }
        };

        const scheduleSearch = () => {
            window.clearTimeout(debounceTimer);
            const query = input.value.trim();

            if (query.length < minChars) {
                close();

                if (query.length > 0) {
                    setStatus(`Type at least ${minChars} characters.`);
                }

                return;
            }

            debounceTimer = window.setTimeout(() => fetchOptions(query), 250);
        };

        const searchNow = (autoSelectSingle = false) => {
            const query = input.value.trim();

            if (query.length < minChars) {
                close();

                if (query.length > 0) {
                    setStatus(`Type at least ${minChars} characters.`);
                }

                return;
            }

            fetchOptions(query, autoSelectSingle);
        };

        input.addEventListener('input', scheduleSearch);
        input.addEventListener('focus', () => {
            if (input.value.trim().length >= minChars) {
                scheduleSearch();
            }
        });
        input.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();

                if (results.classList.contains('hidden')) {
                    searchNow();

                    return;
                }

                moveActive(1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                moveActive(-1);
            } else if (event.key === 'Enter') {
                event.preventDefault();

                if (activeIndex >= 0 && options[activeIndex] && ! options[activeIndex].disabled) {
                    options[activeIndex].click();

                    return;
                }

                if (options.length === 1 && ! options[0].disabled) {
                    options[0].click();

                    return;
                }

                if (options.length > 1) {
                    moveActive(1);

                    return;
                }

                // A quick Enter after typing should still resolve a single match before the debounce fires.
                searchNow(true);
            } else if (event.key === 'Escape') {
                close();
            }
        });

        results.addEventListener('mousedown', (event) => event.preventDefault());
        document.addEventListener('click', (event) => {
            if (! root.contains(event.target)) {
                close();
            }
        });

        chips.querySelectorAll('[data-combobox-remove]').forEach((button) => {
            button.addEventListener('click', () => {
                const chip = button.closest('[data-combobox-chip]');

                if (chip) {
                    removeChip(chip);
                }
            });
        });
    });
}

// Flash messages are rendered as toasts; close them manually or after five seconds.
function initToast() {
    const toast = document.querySelector('[data-toast]');

    if (! toast) {
        return;
    }

    const dismiss = () => {
        if (toast.classList.contains('leaving')) {
            return;
        }
        toast.classList.add('leaving');
        window.setTimeout(() => toast.remove(), 300);
    };

    toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);
    window.setTimeout(dismiss, 5000);
}

function init() {
    initNav();
    initComboboxes();
    initToast();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
