(() => {
    'use strict';

    document.documentElement.classList.add('js-enabled');

    const shell = document.getElementById('appShell');
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const storageKey = 'webSlipSidebarCollapsed';

    if (toggle && shell) {
        try {
            if (window.innerWidth > 760 && localStorage.getItem(storageKey) === '1') {
                shell.classList.add('sidebar-collapsed');
            }
        } catch (_) {
            // Sidebar preference remains optional if browser storage is disabled.
        }

        toggle.addEventListener('click', () => {
            if (window.innerWidth <= 760) {
                shell.classList.toggle('sidebar-open');
                toggle.setAttribute('aria-expanded', shell.classList.contains('sidebar-open') ? 'true' : 'false');
                return;
            }

            shell.classList.toggle('sidebar-collapsed');
            toggle.setAttribute('aria-expanded', shell.classList.contains('sidebar-collapsed') ? 'false' : 'true');
            try {
                localStorage.setItem(storageKey, shell.classList.contains('sidebar-collapsed') ? '1' : '0');
            } catch (_) {
                // The interface still works when storage is unavailable.
            }
        });

        document.addEventListener('click', (event) => {
            const clickedInsideSidebar = event.target.closest('#sidebar');
            const clickedToggle = event.target.closest('[data-sidebar-toggle]');
            if (window.innerWidth <= 760 && shell.classList.contains('sidebar-open') && !clickedInsideSidebar && !clickedToggle) {
                shell.classList.remove('sidebar-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && shell.classList.contains('sidebar-open')) {
                shell.classList.remove('sidebar-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    }

    // Dismissible feedback messages.
    const dismiss = (alert) => {
        if (!alert || !alert.isConnected) return;
        alert.classList.add('is-hiding');
        window.setTimeout(() => alert.remove(), 260);
    };
    document.querySelectorAll('[data-close]').forEach((button) => {
        button.addEventListener('click', () => dismiss(button.closest('.alert')));
    });
    document.querySelectorAll('[data-dismiss]').forEach((alert) => {
        window.setTimeout(() => dismiss(alert), 6500);
    });

    // Confirm destructive or irreversible actions before continuing.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
    document.querySelectorAll('[data-confirm-submit]').forEach((button) => {
        button.form?.addEventListener('submit', (event) => {
            if (!window.confirm(button.dataset.confirmSubmit)) event.preventDefault();
        });
    });

    // Prevent accidental double-click submission while preserving native validation.
    document.querySelectorAll('form[data-lock-submit]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented || form.dataset.submitting === '1') return;
            form.dataset.submitting = '1';
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
                button.disabled = true;
                button.classList.add('is-loading');
            });
        });
    });

    // Password visibility control for authentication forms.
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);
            if (!input) return;
            const shouldShow = input.type === 'password';
            input.type = shouldShow ? 'text' : 'password';
            button.textContent = shouldShow ? 'Sembunyikan' : 'Lihat';
            button.setAttribute('aria-label', shouldShow ? 'Sembunyikan password' : 'Tampilkan password');
            input.focus({ preventScroll: true });
        });
    });

    // Client-side table filtering with a useful empty result state.
    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const table = document.getElementById(input.dataset.tableSearch);
        if (!table) return;
        const tbody = table.querySelector('tbody');
        if (!tbody) return;
        let emptyRow = tbody.querySelector('[data-search-empty]');

        input.addEventListener('input', () => {
            const term = input.value.toLocaleLowerCase('id').trim();
            let visibleRows = 0;
            tbody.querySelectorAll('tr:not([data-search-empty])').forEach((row) => {
                const matches = row.textContent.toLocaleLowerCase('id').includes(term);
                row.hidden = !matches;
                if (matches) visibleRows += 1;
            });

            if (term && visibleRows === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.dataset.searchEmpty = '1';
                    const cell = document.createElement('td');
                    cell.colSpan = Math.max(1, table.querySelectorAll('thead th').length);
                    cell.className = 'table-search-empty';
                    cell.textContent = 'Tidak ada data yang cocok dengan pencarian.';
                    emptyRow.appendChild(cell);
                    tbody.appendChild(emptyRow);
                }
                emptyRow.hidden = false;
            } else if (emptyRow) {
                emptyRow.hidden = true;
            }
        });
    });

    // Payroll mode: show employee selection only for individual processing.
    const mode = document.getElementById('payrollMode');
    const employeeSelect = document.getElementById('employeeSelect');
    if (mode && employeeSelect) {
        const select = employeeSelect.querySelector('select');
        if (select) {
            const sync = () => {
                const individual = mode.value === 'individual';
                employeeSelect.hidden = !individual;
                select.required = individual;
            };
            mode.addEventListener('change', sync);
            sync();
        }
    }

    // Add and remove editable payroll detail rows.
    document.querySelectorAll('[data-add-row]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.addRow);
            const templateId = target?.id === 'componentRows' ? 'componentTemplate' : 'transactionTemplate';
            const template = document.getElementById(templateId);
            if (!target || !template) return;
            const fragment = template.content.cloneNode(true);
            const row = fragment.querySelector('tr');
            if (row) row.classList.add('row-added');
            target.appendChild(fragment);
            target.lastElementChild?.querySelector('input, select, textarea')?.focus({ preventScroll: true });
        });
    });
    document.addEventListener('click', (event) => {
        const remove = event.target.closest('[data-remove-row]');
        if (!remove) return;
        const row = remove.closest('tr');
        if (row) {
            row.classList.add('row-removing');
            window.setTimeout(() => row.remove(), 160);
        }
    });

    // Avoid animated entrance effects for elements while the user is printing.
    window.addEventListener('beforeprint', () => document.body.classList.add('is-printing'));
    window.addEventListener('afterprint', () => document.body.classList.remove('is-printing'));
})();
