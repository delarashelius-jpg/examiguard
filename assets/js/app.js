import { initAuth } from './services/auth-service.js';
import { setFormMessage } from './ui/form-feedback.js';

const initScrollAnimations = () => {
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const observedTargets = new WeakSet();
    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            currentObserver.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    const isStaggeredContainer = (element) => (
        element.classList.contains('report-panels')
        || element.classList.contains('join-class-page')
        || [...element.classList].some((className) => className.endsWith('-grid') || className.endsWith('-layout'))
    );

    const observeTargets = (elements, stagger = false) => {
        [...elements].forEach((element, index) => {
            if (!(element instanceof HTMLElement) || observedTargets.has(element)) return;
            observedTargets.add(element);
            element.dataset.reveal = element.classList.contains('auth-story')
                ? 'left'
                : element.classList.contains('auth-card') ? 'right' : 'up';
            element.style.setProperty('--reveal-delay', `${stagger ? Math.min(index * 65, 195) : 0}ms`);
            element.classList.add('scroll-reveal');
            observer.observe(element);
        });
    };

    const targetsForPageBlock = (element) => (
        isStaggeredContainer(element) ? Array.from(element.children) : [element]
    );

    const mainContent = document.getElementById('main-content');
    if (mainContent) {
        Array.from(mainContent.children).forEach((element) => {
            observeTargets(targetsForPageBlock(element), isStaggeredContainer(element));
        });
    }

    document.querySelectorAll('.auth-shell > .auth-layout').forEach((layout) => {
        observeTargets(layout.children, true);
    });
    observeTargets(document.querySelectorAll('.auth-shell > .auth-state-card'));

    const dynamicSelector = [
        '#main-content > *',
        '.auth-shell > .auth-layout > *',
        '.auth-shell > .auth-state-card',
        '.panel',
        '.metric-card',
        '.class-card',
        '.question-summary',
        '.student-exam-card',
        '.student-enrollment-card',
        '.data-table tbody tr',
        '.review-item',
        '.schedule-item',
        '.notification-page-item',
    ].join(',');

    const observeAddedNode = (node) => {
        if (!(node instanceof Element)) return;
        const candidates = [];
        const addCandidate = (element) => {
            candidates.push(...(
                element.matches('#main-content > *')
                    ? targetsForPageBlock(element)
                    : [element]
            ));
        };

        if (node.matches(dynamicSelector)) addCandidate(node);
        node.querySelectorAll(dynamicSelector).forEach(addCandidate);
        const uniqueCandidates = [...new Set(candidates)].filter((element) => (
            !observedTargets.has(element)
            && !candidates.some((ancestor) => ancestor !== element && ancestor.contains(element))
        ));
        observeTargets(uniqueCandidates, uniqueCandidates.length > 1);
    };

    const mutationRoot = mainContent || document.querySelector('.auth-shell');
    if (mutationRoot) {
        new MutationObserver((records) => {
            records.forEach((record) => record.addedNodes.forEach(observeAddedNode));
        }).observe(mutationRoot, { childList: true, subtree: true });
    }
};

(() => {
    if (!initAuth()) return;
    initScrollAnimations();

    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menu-toggle');
    const scrim = document.getElementById('sidebar-scrim');
    const toastRegion = document.getElementById('toast-region');
    const modal = document.getElementById('exam-modal');
    const popoverToggles = document.querySelectorAll('[data-popover-toggle]');
    let toastTimer;

    const setSidebarOpen = (open) => {
        if (!sidebar || !menuToggle || !scrim) return;
        sidebar.classList.toggle('is-open', open);
        scrim.classList.toggle('is-visible', open);
        menuToggle.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('nav-open', open);
    };

    const closeAllPopovers = () => {
        popoverToggles.forEach((button) => {
            button.setAttribute('aria-expanded', 'false');
            const popover = document.getElementById(button.dataset.popoverToggle);
            if (popover) popover.hidden = true;
        });
    };

    const closeModal = () => {
        if (!modal) return;
        modal.hidden = true;
        document.body.classList.remove('modal-open');
    };

    const openModal = (target) => {
        if (!target) return;
        target.hidden = false;
        document.body.classList.add('modal-open');
        target.querySelector('input')?.focus();
    };

    const showToast = (message) => {
        if (!toastRegion) return;
        toastRegion.textContent = message;
        toastRegion.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toastRegion.classList.remove('is-visible'), 2800);
    };

    menuToggle?.addEventListener('click', () => setSidebarOpen(!sidebar?.classList.contains('is-open')));
    scrim?.addEventListener('click', () => setSidebarOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setSidebarOpen(false);
            closeAllPopovers();
            closeModal();
        }
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            document.getElementById('global-search')?.focus();
        }
    });

    popoverToggles.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.stopPropagation();
            const popover = document.getElementById(button.dataset.popoverToggle);
            const shouldOpen = button.getAttribute('aria-expanded') !== 'true';
            closeAllPopovers();
            if (popover) {
                popover.hidden = !shouldOpen;
                button.setAttribute('aria-expanded', String(shouldOpen));
            }
        });
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.popover-wrap')) closeAllPopovers();
    });

    const applySearch = (input) => {
        const table = input.closest('.list-panel')?.querySelector('tbody') || document.querySelector('.data-table tbody');
        if (!table) return;
        const query = input.value.trim().toLocaleLowerCase();
        let visibleCount = 0;
        table.querySelectorAll('tr').forEach((row) => {
            const matches = !query || (row.dataset.searchable || row.textContent).toLocaleLowerCase().includes(query);
            row.hidden = !matches;
            if (matches) visibleCount += 1;
        });
        const emptyState = table.closest('.table-wrap')?.querySelector('.empty-state');
        if (emptyState) emptyState.hidden = visibleCount > 0;
    };

    const updateEmptyState = () => {
        document.querySelectorAll('.table-wrap').forEach((wrap) => {
            const rows = [...wrap.querySelectorAll('tbody tr')];
            const empty = wrap.querySelector('.empty-state');
            if (empty && rows.length) empty.hidden = rows.some((row) => !row.hidden);
        });
    };

    document.querySelectorAll('[data-table-search]').forEach((input) => {
        input.addEventListener('input', () => applySearch(input));
    });
    const globalSearch = document.getElementById('global-search');
    globalSearch?.addEventListener('input', () => {
        const localSearch = document.querySelector('[data-table-search]');
        if (localSearch) {
            localSearch.value = globalSearch.value;
            applySearch(localSearch);
            return;
        }
        const query = globalSearch.value.trim().toLocaleLowerCase();
        document.querySelectorAll('[data-searchable]').forEach((item) => {
            item.hidden = !!query && !item.dataset.searchable.toLocaleLowerCase().includes(query);
        });
    });

    document.querySelectorAll('[data-status-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('[data-status-filter]').forEach((other) => {
                other.classList.toggle('is-selected', other === button);
            });
            const status = button.dataset.statusFilter;
            document.querySelectorAll('#exams-table tbody tr').forEach((row) => {
                const query = document.querySelector('[data-table-search]')?.value.trim().toLocaleLowerCase() || '';
                const statusMatch = status === 'all' || row.dataset.status === status;
                const searchMatch = !query || row.dataset.searchable.toLocaleLowerCase().includes(query);
                row.hidden = !(statusMatch && searchMatch);
            });
            updateEmptyState();
        });
    });

    document.querySelectorAll('[data-select-filter]').forEach((select) => {
        select.addEventListener('change', () => {
            const key = select.dataset.selectFilter;
            const value = select.value.toLocaleLowerCase();
            const rows = select.closest('.list-panel')?.querySelectorAll('tbody tr') || [];
            rows.forEach((row) => {
                const filterValue = (row.dataset[key] || '').toLocaleLowerCase();
                row.hidden = !!value && filterValue !== value;
            });
            updateEmptyState();
        });
    });

    document.querySelectorAll('[data-modal-open]').forEach((button) => {
        button.addEventListener('click', () => {
            openModal(document.getElementById(button.dataset.modalOpen));
        });
    });
    if (window.location.hash === '#new-exam') openModal(modal);
    document.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', closeModal);
    });
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.getElementById('exam-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        if (!form.reportValidity()) return;
        const title = form.elements.title.value.trim();
        const className = form.elements.class.value;
        if (title.length < 3) {
            setFormMessage(document.getElementById('exam-form-message'), 'Enter an examination title with at least 3 characters.');
            form.elements.title.focus();
            return;
        }
        const row = document.createElement('tr');
        row.dataset.status = 'Draft';
        row.dataset.searchable = `${title} ${className} Draft`.toLocaleLowerCase();
        row.innerHTML = `<td><div class="exam-title-cell"><span class="exam-row-icon"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="5" y="5" width="14" height="16" rx="2"/><path d="M9 5.5V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.5M9 11h6M9 15h6"/></svg></span><span><strong></strong><small></small></span></div></td><td><span class="status-badge status-draft"><span class="status-dot"></span>Draft</span></td><td>Not scheduled</td><td>—</td><td>0 questions</td><td>—</td>`;
        row.querySelector('strong').textContent = title;
        row.querySelector('small').textContent = className;
        document.querySelector('#exams-table tbody')?.prepend(row);
        form.reset();
        closeModal();
        showToast('Draft created in this browser session.');
    });

    document.querySelectorAll('[data-export-table]').forEach((button) => {
        button.addEventListener('click', () => {
            const table = document.getElementById(button.dataset.exportTable);
            if (!table) return;
            const csv = [...table.rows].map((row) => [...row.cells].map((cell) => {
                const value = cell.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""');
                return `"${value}"`;
            }).join(',')).join('\r\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'examiguard-report.csv';
            document.body.append(link);
            link.click();
            link.remove();
            window.setTimeout(() => URL.revokeObjectURL(link.href), 1000);
            showToast('Your CSV export is ready.');
        });
    });

    document.querySelectorAll('[data-review-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const row = button.closest('tr');
            const badge = row?.querySelector('.status-badge');
            if (!row || !badge) return;
            badge.className = 'status-badge status-reviewed';
            badge.innerHTML = '<span class="status-dot"></span>Reviewed';
            button.textContent = 'Reviewed';
            button.disabled = true;
            row.dataset.reviewStatus = 'reviewed';
            showToast('Marked reviewed in this demo.');
        });
    });

    document.getElementById('access-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const result = document.getElementById('access-result');
        const code = form.elements.code.value.trim().toLocaleUpperCase();
        if (code.length < 6) {
            result.textContent = 'Enter the class code shared by your Professor.';
            result.className = 'access-result is-error';
            result.hidden = false;
            form.elements.code.focus();
            return;
        }
        if (!/^[A-Z0-9]{6,16}$/.test(code)) {
            result.textContent = 'Use a class code containing 6 to 16 letters or numbers.';
            result.className = 'access-result is-error';
            result.hidden = false;
            form.elements.code.focus();
            return;
        }
        if (code === 'IT204A') {
            result.textContent = 'Demo roster match: your enrollment is approved for Information Assurance (IT 204).';
            result.className = 'access-result is-info';
        } else if (code === 'CS210B') {
            result.textContent = 'Demo class found: your enrollment request is pending Professor approval. The class remains locked for now.';
            result.className = 'access-result is-info';
        } else {
            result.textContent = 'We could not find an open class for that code. Check the code with your Professor.';
            result.className = 'access-result is-error';
        }
        result.hidden = false;
    });
})();
