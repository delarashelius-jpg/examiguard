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
    const modal = document.getElementById('quiz-modal');
    const distributionModal = document.getElementById('distribution-modal');
    const questionEditorModal = document.getElementById('question-editor-modal');
    const rosterImportModal = document.getElementById('roster-import-modal');
    const attemptDrawer = document.getElementById('attempt-drawer');
    const incidentDrawer = document.getElementById('incident-drawer');
    const popoverToggles = document.querySelectorAll('[data-popover-toggle]');
    let toastTimer;
    let modalReturnFocus = null;
    let attemptDrawerReturnFocus = null;
    let incidentDrawerReturnFocus = null;

    const setSidebarOpen = (open) => {
        if (!sidebar || !menuToggle || !scrim) return;
        sidebar.classList.toggle('is-open', open);
        scrim.classList.toggle('is-visible', open);
        menuToggle.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('nav-open', open);
        if (document.body.dataset.currentPage === 'monitoring') {
            document.body.classList.toggle('monitor-nav-hidden', !open);
            monitorNavToggle?.setAttribute('aria-expanded', String(open));
            monitorNavToggle?.setAttribute('aria-label', open ? 'Hide navigation' : 'Show navigation');
        }
    };

    const closeAllPopovers = () => {
        popoverToggles.forEach((button) => {
            button.setAttribute('aria-expanded', 'false');
            const popover = document.getElementById(button.dataset.popoverToggle);
            if (popover) popover.hidden = true;
        });
    };

    const closeModal = (target = modal) => {
        if (!target) return;
        target.hidden = true;
        document.body.classList.remove('modal-open');
        if (modalReturnFocus?.isConnected) modalReturnFocus.focus();
        modalReturnFocus = null;
    };

    const openModal = (target) => {
        if (!target) return;
        modalReturnFocus = document.activeElement;
        target.hidden = false;
        document.body.classList.add('modal-open');
        (target.querySelector('[data-modal-autofocus]')
            || target.querySelector('input:not([type="file"])')
            || target.querySelector('select')
            || target.querySelector('button'))?.focus();
    };

    const closeAttemptDrawer = () => {
        if (!attemptDrawer || attemptDrawer.hidden) return;
        attemptDrawer.hidden = true;
        document.body.classList.remove('modal-open');
        if (attemptDrawerReturnFocus?.isConnected) attemptDrawerReturnFocus.focus();
        attemptDrawerReturnFocus = null;
    };

    const closeIncidentDrawer = () => {
        if (!incidentDrawer || incidentDrawer.hidden) return;
        incidentDrawer.hidden = true;
        document.body.classList.remove('modal-open');
        if (incidentDrawerReturnFocus?.isConnected) incidentDrawerReturnFocus.focus();
        incidentDrawerReturnFocus = null;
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
            closeModal(questionEditorModal);
            closeModal(distributionModal);
            closeModal(rosterImportModal);
            closeAttemptDrawer();
            closeIncidentDrawer();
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
            localSearch.dispatchEvent(new Event('input', { bubbles: true }));
            return;
        }
        const query = globalSearch.value.trim().toLocaleLowerCase();
        document.querySelectorAll('[data-searchable]').forEach((item) => {
            item.hidden = !!query && !item.dataset.searchable.toLocaleLowerCase().includes(query);
        });
    });

    const applyQuizListFilters = () => {
        const selectedFilter = document.querySelector('[data-status-filter].is-selected')?.dataset.statusFilter || 'all';
        const query = document.querySelector('#exams-table')?.closest('.list-panel')?.querySelector('[data-table-search]')?.value.trim().toLocaleLowerCase() || '';
        document.querySelectorAll('#exams-table tbody tr').forEach((row) => {
            const statusMatch = selectedFilter === 'all' || row.dataset.status === selectedFilter;
            const searchMatch = !query || row.dataset.searchable.toLocaleLowerCase().includes(query);
            row.hidden = !(statusMatch && searchMatch);
        });
        updateEmptyState();
    };

    document.querySelectorAll('[data-status-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('[data-status-filter]').forEach((other) => {
                other.classList.toggle('is-selected', other === button);
            });
            applyQuizListFilters();
        });
    });
    document.querySelector('#exams-table')?.closest('.list-panel')?.querySelector('[data-table-search]')?.addEventListener('input', applyQuizListFilters);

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

    const questionBankPanel = document.querySelector('#question-bank-groups')?.closest('.list-panel');
    const questionBankSearch = questionBankPanel?.querySelector('[data-table-search]');
    const questionBankTypeFilter = questionBankPanel?.querySelector('[data-select-filter="type"]');
    const questionBankGroups = [...(questionBankPanel?.querySelectorAll('[data-question-group]') || [])];
    const applyQuestionBankFilters = () => {
        const query = questionBankSearch.value.trim().toLocaleLowerCase();
        const type = questionBankTypeFilter.value.toLocaleLowerCase();
        const hasFilter = !!query || !!type;
        let visibleCount = 0;
        questionBankGroups.forEach((group) => {
            let groupVisibleCount = 0;
            group.querySelectorAll('tbody tr').forEach((row) => {
                const searchMatch = !query || row.dataset.searchable.toLocaleLowerCase().includes(query);
                const typeMatch = !type || row.dataset.type.toLocaleLowerCase() === type;
                row.hidden = !(searchMatch && typeMatch);
                if (!row.hidden) {
                    visibleCount += 1;
                    groupVisibleCount += 1;
                }
            });
            group.hidden = hasFilter && groupVisibleCount === 0;
            group.open = hasFilter && groupVisibleCount > 0;
        });
        const emptyState = questionBankPanel.querySelector('#question-bank-empty');
        if (emptyState) emptyState.hidden = !hasFilter || visibleCount > 0;
    };
    questionBankSearch?.addEventListener('input', applyQuestionBankFilters);
    questionBankTypeFilter?.addEventListener('change', applyQuestionBankFilters);

    document.querySelectorAll('[data-modal-open]').forEach((button) => {
        button.addEventListener('click', () => {
            openModal(document.getElementById(button.dataset.modalOpen));
        });
    });
    if (window.location.hash === '#new-exam' || window.location.hash === '#new-quiz') openModal(modal);
    document.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', () => closeModal());
    });
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
    rosterImportModal?.querySelectorAll('[data-roster-modal-close]').forEach((button) => {
        button.addEventListener('click', () => closeModal(rosterImportModal));
    });
    rosterImportModal?.addEventListener('click', (event) => {
        if (event.target === rosterImportModal) closeModal(rosterImportModal);
    });

    const questionEditorForm = document.getElementById('question-editor-form');
    const questionEditorList = document.getElementById('question-editor-list');
    const questionEditorTitle = document.getElementById('question-editor-title');
    const questionEditorDescription = document.getElementById('question-editor-description');
    const questionEditorMessage = document.getElementById('question-editor-message');
    const questionEditorAdd = document.getElementById('question-add-button');
    const questionTypePicker = document.getElementById('question-type-picker');
    const newQuestionType = document.getElementById('new-question-type');
    const addSelectedQuestion = document.getElementById('add-selected-question');
    const cancelQuestionType = document.getElementById('cancel-question-type');
    const questionEditorSave = document.getElementById('question-editor-save');
    const questionSetStorageKey = 'examiguard-quiz-question-edits';
    const assignmentStorageKey = 'examiguard-quiz-section-assignments';
    const createdQuizStorageKey = 'examiguard-created-quizzes';
    const questionTypes = ['Multiple choice', 'Typed response', 'True or false'];
    const formatQuestionCount = (count) => `${count} ${count === 1 ? 'question' : 'questions'}`;
    const distributionForm = document.getElementById('distribution-form');
    const distributionSectionList = document.getElementById('distribution-section-list');
    const distributionTitle = document.getElementById('distribution-title');
    const distributionDescription = document.getElementById('distribution-description');
    const distributionMessage = document.getElementById('distribution-message');
    const sectionOptions = (() => {
        try {
            const options = JSON.parse(distributionModal?.dataset.sectionOptions || '[]');
            if (!Array.isArray(options)) throw new Error('Section options must be a list.');
            return options;
        } catch (error) {
            showToast('Class section options could not be loaded.');
            return [];
        }
    })();
    let activeQuestionRow = null;
    let activeQuestionSet = [];
    let activeQuestionSetOriginalLength = 0;
    let activeAssignmentRow = null;
    let savedQuestionSets = {};
    let savedAssignmentSets = {};

    const readSessionMap = (key, errorMessage) => {
        try {
            const storedValue = sessionStorage.getItem(key);
            if (!storedValue) return {};
            const parsedValue = JSON.parse(storedValue);
            if (!parsedValue || typeof parsedValue !== 'object' || Array.isArray(parsedValue)) {
                throw new Error('Saved data has an invalid format.');
            }
            return parsedValue;
        } catch (error) {
            showToast(errorMessage);
            return {};
        }
    };

    savedAssignmentSets = readSessionMap(assignmentStorageKey, 'Saved section assignments could not be loaded. Original demo assignments are shown.');

    const summarizeAssignmentStatus = (assignments) => {
        const statuses = assignments.map((assignment) => assignment.status);
        if (statuses.includes('Ongoing')) return 'Ongoing';
        if (statuses.includes('Scheduled')) return 'Scheduled';
        if (statuses.includes('Draft') || statuses.length === 0) return 'Draft';
        return 'Completed';
    };

    const updateQuizRowSummary = (row, assignments) => {
        row.dataset.assignments = JSON.stringify(assignments);
        const status = summarizeAssignmentStatus(assignments);
        const questionsLocked = assignments.some((assignment) => ['Ongoing', 'Completed'].includes(assignment.status));
        row.dataset.status = status;
        row.dataset.questionsLocked = String(questionsLocked);
        const statusCell = row.querySelector('[data-quiz-status-cell]');
        if (statusCell) {
            statusCell.innerHTML = `<span class="status-badge status-${status.toLocaleLowerCase()}"><span class="status-dot"></span>${status}</span>`;
        }

        const sectionsCell = row.querySelector('[data-quiz-sections-cell]');
        if (sectionsCell) {
            sectionsCell.replaceChildren();
            if (!assignments.length) {
                const emptyLabel = document.createElement('span');
                emptyLabel.className = 'quiz-no-sections';
                emptyLabel.textContent = 'Not distributed yet';
                sectionsCell.append(emptyLabel);
            } else {
                const chipList = document.createElement('div');
                chipList.className = 'quiz-section-chip-list';
                assignments.forEach((assignment) => {
                    const chip = document.createElement('span');
                    chip.className = 'quiz-section-chip';
                    const label = document.createElement('strong');
                    label.textContent = assignment.sectionLabel;
                    const assignmentStatus = document.createElement('small');
                    assignmentStatus.textContent = assignment.status;
                    chip.append(label, assignmentStatus);
                    chipList.append(chip);
                });
                sectionsCell.append(chipList);
            }
        }

        const title = row.querySelector('.exam-title-cell strong')?.textContent.trim() || '';
        const sectionText = assignments.map((assignment) => `${assignment.sectionLabel} ${assignment.status}`).join(' ');
        row.dataset.searchable = `${title} ${status} ${sectionText}`.toLocaleLowerCase();
        const questionButton = row.querySelector('[data-quiz-question-open]');
        if (questionButton) questionButton.textContent = questionsLocked ? 'View questions' : 'Edit questions';
        applyQuizListFilters();
    };

    const readQuizAssignments = (row) => {
        try {
            const assignments = JSON.parse(row.dataset.assignments || '[]');
            if (!Array.isArray(assignments)) throw new Error('Assignments must be a list.');
            return assignments;
        } catch (error) {
            showToast('This quiz’s section assignments could not be loaded.');
            return [];
        }
    };

    const createQuizRow = (quiz) => {
        const row = document.createElement('tr');
        row.dataset.quizId = quiz.id;
        row.dataset.questionSet = JSON.stringify(quiz.questionItems || []);
        row.dataset.questionCount = String(quiz.questions || 0);
        row.dataset.duration = `${quiz.duration} min`;
        row.dataset.status = 'Draft';
        row.dataset.questionsLocked = 'false';
        row.dataset.searchable = `${quiz.title} Draft`.toLocaleLowerCase();
        row.innerHTML = `<td><div class="exam-title-cell"><span class="exam-row-icon"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="5" y="5" width="14" height="16" rx="2"/><path d="M9 5.5V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.5M9 11h6M9 15h6"/></svg></span><span><strong></strong><small>Shared quiz template</small></span></div></td><td data-quiz-status-cell></td><td data-quiz-sections-cell></td><td><span data-quiz-duration></span></td><td><span data-quiz-question-count></span></td><td><div class="quiz-row-actions"><button class="button button-outline button-small" type="button" data-quiz-question-open>Edit questions</button><button class="button button-quiet button-small" type="button" data-quiz-distribute>Distribute</button></div></td>`;
        row.querySelector('.exam-title-cell strong').textContent = quiz.title;
        row.querySelector('[data-quiz-duration]').textContent = row.dataset.duration;
        row.querySelector('[data-quiz-question-count]').textContent = formatQuestionCount(Number(quiz.questions) || 0);
        document.querySelector('#exams-table tbody')?.prepend(row);
        updateQuizRowSummary(row, []);
        return row;
    };

    let createdQuizzes = [];
    try {
        const storedQuizzes = sessionStorage.getItem(createdQuizStorageKey);
        if (storedQuizzes) {
            const parsedQuizzes = JSON.parse(storedQuizzes);
            if (!Array.isArray(parsedQuizzes)) throw new Error('Created quizzes must be a list.');
            createdQuizzes = parsedQuizzes.filter((quiz) => (
                quiz && typeof quiz.id === 'string'
                && typeof quiz.title === 'string'
                && Number.isInteger(Number(quiz.duration))
                && Number(quiz.duration) > 0
                && Number.isInteger(Number(quiz.questions))
                && Number(quiz.questions) >= 0
            ));
        }
    } catch (error) {
        showToast('Created quizzes could not be restored from this browser session.');
    }

    try {
        const storedQuestionSets = sessionStorage.getItem(questionSetStorageKey);
        if (storedQuestionSets) {
            const parsedQuestionSets = JSON.parse(storedQuestionSets);
            if (!parsedQuestionSets || typeof parsedQuestionSets !== 'object' || Array.isArray(parsedQuestionSets)) {
                throw new Error('Saved question edits have an invalid format.');
            }
            savedQuestionSets = parsedQuestionSets;
        }
    } catch (error) {
        showToast('Saved question edits could not be loaded. Original demo questions are shown.');
    }

    document.querySelectorAll('#exams-table tbody tr[data-quiz-id]').forEach((row) => {
        if (Object.prototype.hasOwnProperty.call(savedAssignmentSets, row.dataset.quizId)) {
            const assignments = savedAssignmentSets[row.dataset.quizId];
            if (!Array.isArray(assignments)) {
                showToast('A saved section assignment is invalid. Original demo assignments are shown for that quiz.');
            } else {
                updateQuizRowSummary(row, assignments);
            }
        }
        const savedSet = savedQuestionSets[row.dataset.quizId];
        if (!savedSet) return;
        if (!Array.isArray(savedSet.questions) || !Number.isInteger(savedSet.count) || savedSet.count < 0) {
            showToast('A saved question set is invalid. Original demo questions are shown for that exam.');
            return;
        }
        row.dataset.questionSet = JSON.stringify(savedSet.questions);
        row.dataset.questionCount = String(savedSet.count);
        const countLabel = row.querySelector('[data-quiz-question-count]');
        if (countLabel) countLabel.textContent = formatQuestionCount(savedSet.count);
    });
    createdQuizzes.forEach((quiz) => {
        const row = createQuizRow(quiz);
        const assignments = savedAssignmentSets[quiz.id] || [];
        updateQuizRowSummary(row, assignments);
        const savedSet = savedQuestionSets[quiz.id];
        if (savedSet && Array.isArray(savedSet.questions) && Number.isInteger(savedSet.count) && savedSet.count >= 0) {
            row.dataset.questionSet = JSON.stringify(savedSet.questions);
            row.dataset.questionCount = String(savedSet.count);
            row.querySelector('[data-quiz-question-count]').textContent = formatQuestionCount(savedSet.count);
        }
    });

    const normalizeQuestion = (question) => ({
        prompt: typeof question.prompt === 'string' ? question.prompt : '',
        type: questionTypes.includes(question.type) ? question.type : 'Multiple choice',
        options: Array.isArray(question.options) ? question.options.filter((option) => typeof option === 'string') : [],
        answer: typeof question.answer === 'string' ? question.answer : '',
    });

    const readQuestionSet = (row) => {
        try {
            const questionSet = JSON.parse(row.dataset.questionSet || '[]');
            if (!Array.isArray(questionSet)) throw new Error('The question set must be a list.');
            return questionSet.map(normalizeQuestion);
        } catch (error) {
            showToast('This exam’s question list could not be loaded.');
            return [];
        }
    };

    const makeQuestionField = (labelText, fieldName, value, readOnly, multiline = false) => {
        const label = document.createElement('label');
        label.className = 'question-editor-field';
        const labelTextNode = document.createElement('span');
        labelTextNode.textContent = labelText;
        const control = document.createElement(multiline ? 'textarea' : 'input');
        control.className = 'form-control';
        control.dataset.questionField = fieldName;
        control.value = value;
        control.disabled = readOnly;
        if (multiline) control.rows = fieldName === 'options' ? 3 : 2;
        if (fieldName === 'prompt') control.required = true;
        label.append(labelTextNode, control);
        return label;
    };

    const renderQuestionSet = (readOnly) => {
        if (!questionEditorList) return;
        questionEditorList.replaceChildren();
        if (!activeQuestionSet.length) {
            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'question-editor-empty';
            emptyMessage.textContent = readOnly
                ? 'No question details are available for this exam.'
                : 'No questions yet. Add a question to start building this exam.';
            questionEditorList.append(emptyMessage);
        }

        activeQuestionSet.forEach((question, index) => {
            const card = document.createElement('article');
            card.className = 'question-editor-item';
            card.dataset.questionCard = '';
            const heading = document.createElement('div');
            heading.className = 'question-editor-item-heading';
            const number = document.createElement('strong');
            number.textContent = `Question ${index + 1}`;
            heading.append(number);
            if (!readOnly) {
                const removeButton = document.createElement('button');
                removeButton.className = 'button button-quiet button-small';
                removeButton.type = 'button';
                removeButton.dataset.questionRemove = String(index);
                removeButton.textContent = 'Remove';
                removeButton.setAttribute('aria-label', `Remove question ${index + 1}`);
                heading.append(removeButton);
            }

            const typeLabel = document.createElement('label');
            typeLabel.className = 'question-editor-field';
            const typeText = document.createElement('span');
            typeText.textContent = 'Question type';
            const typeSelect = document.createElement('select');
            typeSelect.className = 'form-control';
            typeSelect.dataset.questionField = 'type';
            typeSelect.disabled = readOnly;
            questionTypes.forEach((type) => {
                const option = document.createElement('option');
                option.value = type;
                option.textContent = type;
                option.selected = question.type === type;
                typeSelect.append(option);
            });
            typeLabel.append(typeText, typeSelect);

            const promptField = makeQuestionField('Question text', 'prompt', question.prompt, readOnly, true);
            const optionsText = question.options.join('\n');
            const optionsField = makeQuestionField('Answer choices (one per line)', 'options', optionsText, readOnly, true);
            const answerField = makeQuestionField('Correct answer / expected response', 'answer', question.answer, readOnly);
            card.append(heading, typeLabel, promptField, optionsField, answerField);
            questionEditorList.append(card);
        });
    };

    const defaultScheduleDate = () => {
        const date = new Date();
        date.setDate(date.getDate() + 1);
        return [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0'),
        ].join('-');
    };

    const addDistributionField = (container, labelText, fieldName, type, value, disabled, required) => {
        const label = document.createElement('label');
        label.className = 'distribution-field';
        const caption = document.createElement('span');
        caption.textContent = labelText;
        const input = document.createElement('input');
        input.className = 'form-control';
        input.type = type;
        input.dataset.assignmentField = fieldName;
        input.value = String(value ?? '');
        input.disabled = disabled;
        input.required = required;
        if (fieldName === 'attempts') {
            input.min = '1';
            input.max = '10';
            input.step = '1';
        }
        label.append(caption, input);
        container.append(label);
        return input;
    };

    const renderDistributionSections = (row) => {
        if (!distributionSectionList) return;
        distributionSectionList.replaceChildren();
        let currentAssignments = [];
        try {
            currentAssignments = JSON.parse(row.dataset.assignments || '[]');
            if (!Array.isArray(currentAssignments)) throw new Error('Assignments must be a list.');
        } catch (error) {
            showToast('This quiz’s section assignments could not be loaded.');
        }
        const assignmentsBySection = new Map(currentAssignments.map((assignment) => [assignment.sectionCode, assignment]));
        if (!sectionOptions.length) {
            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'question-editor-empty';
            emptyMessage.textContent = 'No class sections are available to assign.';
            distributionSectionList.append(emptyMessage);
            return;
        }

        sectionOptions.forEach((section) => {
            const assignment = assignmentsBySection.get(section.code);
            const locked = !!assignment && ['Ongoing', 'Completed'].includes(assignment.status);
            const unavailable = !assignment && section.status !== 'Active';
            const selected = !!assignment;
            const card = document.createElement('article');
            card.className = 'distribution-section-card';
            card.dataset.distributionSection = section.code;

            const header = document.createElement('div');
            header.className = 'distribution-section-heading';
            const sectionLabel = document.createElement('label');
            sectionLabel.className = 'distribution-section-label';
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.dataset.sectionToggle = '';
            checkbox.value = section.code;
            checkbox.checked = selected;
            checkbox.disabled = locked || unavailable;
            checkbox.setAttribute('aria-label', `Assign this quiz to ${section.section} · ${section.code}`);
            const sectionName = document.createElement('span');
            sectionName.textContent = `${section.section} · ${section.code} · ${section.name}`;
            sectionLabel.append(checkbox, sectionName);
            header.append(sectionLabel);
            if (assignment) {
                const status = document.createElement('span');
                status.className = `status-badge status-${assignment.status.toLocaleLowerCase().replace(/\s+/g, '-')}`;
                status.textContent = assignment.status;
                header.append(status);
            } else if (unavailable) {
                const status = document.createElement('span');
                status.className = 'distribution-unavailable';
                status.textContent = section.status;
                header.append(status);
            }

            const settings = document.createElement('div');
            settings.className = 'distribution-section-settings';
            settings.hidden = !selected;
            const disabled = !selected || locked || unavailable;
            const opensOn = assignment?.opensOn || defaultScheduleDate();
            const opensAt = assignment?.opensAt || '09:00';
            const closesOn = assignment?.closesOn || defaultScheduleDate();
            const closesAt = assignment?.closesAt || '10:00';
            const attempts = assignment?.attempts || 1;
            addDistributionField(settings, 'Opens on', 'opensOn', 'date', opensOn, disabled, selected && !locked);
            addDistributionField(settings, 'Opens at', 'opensAt', 'time', opensAt, disabled, selected && !locked);
            addDistributionField(settings, 'Closes on', 'closesOn', 'date', closesOn, disabled, selected && !locked);
            addDistributionField(settings, 'Closes at', 'closesAt', 'time', closesAt, disabled, selected && !locked);
            addDistributionField(settings, 'Attempts allowed', 'attempts', 'number', attempts, disabled, selected && !locked);
            card.append(header, settings);
            distributionSectionList.append(card);
        });
    };

    const openDistributionModal = (row, returnFocus) => {
        if (!row || !distributionModal) return;
        if (Number(row.dataset.questionCount) < 1) {
            showToast('Add at least one question before distributing this quiz.');
            return;
        }
        activeAssignmentRow = row;
        const title = row.querySelector('.exam-title-cell strong')?.textContent.trim() || 'Quiz';
        distributionTitle.textContent = `Distribute ${title}`;
        distributionDescription.textContent = `${row.dataset.duration} · Choose sections and set a separate access window and attempt limit for each.`;
        distributionMessage.hidden = true;
        renderDistributionSections(row);
        openModal(distributionModal);
        if (returnFocus instanceof HTMLElement) modalReturnFocus = returnFocus;
    };

    distributionSectionList?.addEventListener('change', (event) => {
        const checkbox = event.target.closest('[data-section-toggle]');
        if (!checkbox) return;
        const card = checkbox.closest('[data-distribution-section]');
        const settings = card?.querySelector('.distribution-section-settings');
        if (!settings) return;
        settings.hidden = !checkbox.checked;
        settings.querySelectorAll('input').forEach((input) => {
            input.disabled = !checkbox.checked || checkbox.disabled;
            input.required = checkbox.checked && !checkbox.disabled;
        });
    });

    document.getElementById('exams-table')?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-quiz-distribute]');
        if (button) openDistributionModal(button.closest('tr'), button);
    });
    distributionModal?.querySelectorAll('[data-distribution-close]').forEach((button) => {
        button.addEventListener('click', () => closeModal(distributionModal));
    });
    distributionModal?.addEventListener('click', (event) => {
        if (event.target === distributionModal) closeModal(distributionModal);
    });
    distributionForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!activeAssignmentRow || !distributionForm.reportValidity()) return;
        const currentAssignments = readQuizAssignments(activeAssignmentRow);
        const currentBySection = new Map(currentAssignments.map((assignment) => [assignment.sectionCode, assignment]));
        const assignments = [];
        let invalidSchedule = false;
        distributionSectionList.querySelectorAll('[data-distribution-section]').forEach((card) => {
            const checkbox = card.querySelector('[data-section-toggle]');
            if (!checkbox.checked) return;
            const existing = currentBySection.get(checkbox.value);
            const valueFor = (field) => card.querySelector(`[data-assignment-field="${field}"]`).value;
            const opensOn = valueFor('opensOn');
            const opensAt = valueFor('opensAt');
            const closesOn = valueFor('closesOn');
            const closesAt = valueFor('closesAt');
            const start = new Date(`${opensOn}T${opensAt}`);
            const close = new Date(`${closesOn}T${closesAt}`);
            const attempts = Number(valueFor('attempts'));
            if (Number.isNaN(start.getTime()) || Number.isNaN(close.getTime()) || close <= start || !Number.isInteger(attempts) || attempts < 1 || attempts > 10) {
                invalidSchedule = true;
                return;
            }
            const section = sectionOptions.find((option) => option.code === checkbox.value);
            if (!section) return;
            assignments.push({
                id: existing?.id || `assignment-${activeAssignmentRow.dataset.quizId}-${section.code.replace(/\s+/g, '-').toLocaleLowerCase()}`,
                quizId: activeAssignmentRow.dataset.quizId,
                sectionCode: section.code,
                sectionLabel: `${section.section} · ${section.code}`,
                status: existing?.status === 'Draft' ? 'Scheduled' : existing?.status || 'Scheduled',
                opensOn,
                opensAt,
                closesOn,
                closesAt,
                attempts,
                participants: existing?.participants || '—',
            });
        });
        if (invalidSchedule) {
            setFormMessage(distributionMessage, 'Each section’s closing time must be after its opening time, with an attempt limit from 1 to 10.');
            return;
        }

        const nextSavedAssignments = { ...savedAssignmentSets, [activeAssignmentRow.dataset.quizId]: assignments };
        try {
            sessionStorage.setItem(assignmentStorageKey, JSON.stringify(nextSavedAssignments));
        } catch (error) {
            setFormMessage(distributionMessage, 'Could not save section assignments in this browser session. Please try again.');
            return;
        }
        savedAssignmentSets = nextSavedAssignments;
        updateQuizRowSummary(activeAssignmentRow, assignments);
        closeModal(distributionModal);
        showToast('Section assignments saved in this browser session.');
    });

    const openQuestionEditor = (row, returnFocus) => {
        if (!row || !questionEditorModal) return;
        activeQuestionRow = row;
        activeQuestionSet = readQuestionSet(row);
        activeQuestionSetOriginalLength = activeQuestionSet.length;
        const title = row.querySelector('.exam-title-cell strong')?.textContent.trim() || 'Quiz';
        const questionCount = Number(row.dataset.questionCount) || 0;
        const readOnly = row.dataset.questionsLocked === 'true';
        questionEditorTitle.textContent = readOnly ? 'View exam questions' : 'Edit exam questions';
        questionEditorDescription.textContent = readOnly
            ? `${title} · ${questionCount} questions. At least one section has started or completed this quiz, so the shared question set is read-only.`
            : `${title} · ${activeQuestionSet.length} sample questions loaded (${questionCount} total). Add, edit, or remove questions; changes stay in this browser session.`;
        questionEditorAdd.hidden = readOnly;
        questionTypePicker.hidden = true;
        newQuestionType.value = '';
        newQuestionType.setCustomValidity('');
        questionEditorSave.hidden = readOnly;
        const cancelButton = questionEditorModal.querySelector('[data-question-cancel]');
        if (cancelButton) cancelButton.textContent = readOnly ? 'Close' : 'Cancel';
        questionEditorMessage.hidden = true;
        renderQuestionSet(readOnly);
        openModal(questionEditorModal);
        if (returnFocus instanceof HTMLElement) modalReturnFocus = returnFocus;
        const editorCard = questionEditorModal.querySelector('.question-editor-card');
        if (editorCard) editorCard.scrollTop = 0;
        questionEditorModal.scrollTop = 0;
        questionEditorModal.querySelector('[data-question-field="prompt"]')?.focus({ preventScroll: true });
    };

    document.getElementById('exams-table')?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-quiz-question-open]');
        if (button) openQuestionEditor(button.closest('tr'), button);
    });
    questionEditorModal?.querySelectorAll('[data-question-modal-close]').forEach((button) => {
        button.addEventListener('click', () => closeModal(questionEditorModal));
    });
    questionEditorModal?.addEventListener('click', (event) => {
        if (event.target === questionEditorModal) closeModal(questionEditorModal);
    });
    const addQuestionWithSelectedType = () => {
        if (!newQuestionType.value) {
            newQuestionType.setCustomValidity('Choose a question type before adding this question.');
            newQuestionType.reportValidity();
            return;
        }
        newQuestionType.setCustomValidity('');
        const type = newQuestionType.value;
        activeQuestionSet.push({
            prompt: '',
            type,
            options: type === 'Multiple choice'
                ? ['Option A', 'Option B']
                : type === 'True or false' ? ['True', 'False'] : [],
            answer: type === 'Multiple choice' ? 'Option A' : type === 'True or false' ? 'True' : '',
        });
        questionTypePicker.hidden = true;
        questionEditorAdd.hidden = false;
        questionEditorMessage.hidden = true;
        newQuestionType.value = '';
        renderQuestionSet(false);
        questionEditorList?.querySelector('[data-question-card]:last-child [data-question-field="prompt"]')?.focus();
    };
    questionEditorAdd?.addEventListener('click', () => {
        questionEditorAdd.hidden = true;
        questionTypePicker.hidden = false;
        newQuestionType.value = '';
        newQuestionType.setCustomValidity('');
        newQuestionType.focus();
    });
    newQuestionType?.addEventListener('change', () => newQuestionType.setCustomValidity(''));
    addSelectedQuestion?.addEventListener('click', addQuestionWithSelectedType);
    cancelQuestionType?.addEventListener('click', () => {
        questionTypePicker.hidden = true;
        questionEditorAdd.hidden = false;
        newQuestionType.value = '';
        newQuestionType.setCustomValidity('');
        questionEditorAdd.focus();
    });
    questionEditorList?.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-question-remove]');
        if (!removeButton) return;
        activeQuestionSet.splice(Number(removeButton.dataset.questionRemove), 1);
        renderQuestionSet(false);
    });
    questionEditorForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!activeQuestionRow) return;
        if (!questionTypePicker.hidden) {
            addQuestionWithSelectedType();
            return;
        }
        if (!questionEditorForm.reportValidity()) return;
        const questions = [...questionEditorList.querySelectorAll('[data-question-card]')].map((card) => {
            const options = card.querySelector('[data-question-field="options"]').value
                .split(/\r?\n/)
                .map((option) => option.trim())
                .filter(Boolean);
            return {
                prompt: card.querySelector('[data-question-field="prompt"]').value.trim(),
                type: card.querySelector('[data-question-field="type"]').value,
                options,
                answer: card.querySelector('[data-question-field="answer"]').value.trim(),
            };
        });
        const invalidQuestion = questions.find((question) => (
            !question.prompt
            || !question.answer
            || (question.type === 'Multiple choice' && (
                question.options.length < 2 || !question.options.includes(question.answer)
            ))
        ));
        if (invalidQuestion) {
            setFormMessage(
                questionEditorMessage,
                invalidQuestion.type === 'Multiple choice'
                    ? 'Each question needs text, at least two answer choices, and a correct answer that matches one choice.'
                    : 'Each question needs question text and an expected answer.',
            );
            return;
        }

        const nextCount = Number(activeQuestionRow.dataset.questionCount) + questions.length - activeQuestionSetOriginalLength;
        const nextSavedQuestionSets = {
            ...savedQuestionSets,
            [activeQuestionRow.dataset.quizId]: { questions, count: nextCount },
        };
        try {
            sessionStorage.setItem(questionSetStorageKey, JSON.stringify(nextSavedQuestionSets));
        } catch (error) {
            setFormMessage(questionEditorMessage, 'Could not save your question changes in this browser session. Please try again.');
            return;
        }

        savedQuestionSets = nextSavedQuestionSets;
        activeQuestionSet = questions;
        activeQuestionSetOriginalLength = questions.length;
        activeQuestionRow.dataset.questionSet = JSON.stringify(questions);
        activeQuestionRow.dataset.questionCount = String(nextCount);
        const countLabel = activeQuestionRow.querySelector('[data-quiz-question-count]');
        if (countLabel) countLabel.textContent = formatQuestionCount(nextCount);
        closeModal(questionEditorModal);
        showToast('Question changes saved in this browser session.');
    });

    document.getElementById('quiz-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        if (!form.reportValidity()) return;
        const title = form.elements.title.value.trim();
        const duration = Number(form.elements.duration.value);
        if (title.length < 3) {
            setFormMessage(document.getElementById('quiz-form-message'), 'Enter a quiz title with at least 3 characters.');
            form.elements.title.focus();
            return;
        }
        const duplicateTitle = [...document.querySelectorAll('#exams-table .exam-title-cell strong')]
            .some((existingTitle) => existingTitle.textContent.trim().toLocaleLowerCase() === title.toLocaleLowerCase());
        if (duplicateTitle) {
            setFormMessage(document.getElementById('quiz-form-message'), 'A quiz with this title already exists. Open it to distribute it to another section.');
            form.elements.title.focus();
            return;
        }
        const quiz = {
            id: `quiz-created-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
            title,
            duration,
            questions: 0,
            questionItems: [],
        };
        const nextCreatedQuizzes = [...createdQuizzes, quiz];
        try {
            sessionStorage.setItem(createdQuizStorageKey, JSON.stringify(nextCreatedQuizzes));
        } catch (error) {
            setFormMessage(document.getElementById('quiz-form-message'), 'Could not save this quiz in the browser session. Please try again.');
            return;
        }
        createdQuizzes = nextCreatedQuizzes;
        createQuizRow(quiz);
        form.reset();
        closeModal();
        showToast('Quiz created. Add questions, then distribute it to sections.');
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

    const rosterDropzone = document.getElementById('roster-dropzone');
    const rosterFile = document.getElementById('roster-file');
    const rosterStatus = document.getElementById('roster-import-status');
    const rosterPreview = document.getElementById('roster-preview');
    const rosterPreviewBody = document.getElementById('roster-preview-body');
    const rosterPreviewCount = document.getElementById('roster-preview-count');

    const normalizeRosterHeader = (value) => String(value || '')
        .toLocaleLowerCase()
        .replace(/[^a-z0-9]/g, '');

    const parseDelimitedText = (text) => {
        const delimiter = text.includes('\t') ? '\t' : (text.includes(';') ? ';' : ',');
        const rows = [];
        let row = [];
        let field = '';
        let quoted = false;
        for (let index = 0; index < text.length; index += 1) {
            const character = text[index];
            if (character === '"' ) {
                if (quoted && text[index + 1] === '"') {
                    field += '"';
                    index += 1;
                } else {
                    quoted = !quoted;
                }
            } else if (character === delimiter && !quoted) {
                row.push(field.trim());
                field = '';
            } else if ((character === '\n' || character === '\r') && !quoted) {
                if (character === '\r' && text[index + 1] === '\n') index += 1;
                row.push(field.trim());
                if (row.some((value) => value)) rows.push(row);
                row = [];
                field = '';
            } else {
                field += character;
            }
        }
        row.push(field.trim());
        if (row.some((value) => value)) rows.push(row);
        return rows;
    };

    const loadXlsxParser = () => new Promise((resolve, reject) => {
        if (window.XLSX) {
            resolve(window.XLSX);
            return;
        }
        const existing = document.querySelector('script[data-xlsx-parser]');
        if (existing) {
            existing.addEventListener('load', () => resolve(window.XLSX), { once: true });
            existing.addEventListener('error', () => reject(new Error('Excel parser could not load.')), { once: true });
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js';
        script.dataset.xlsxParser = 'true';
        script.onload = () => resolve(window.XLSX);
        script.onerror = () => reject(new Error('Excel parser could not load.'));
        document.head.append(script);
    });

    const parseRosterRows = (rows) => {
        if (!rows.length) return [];
        const headers = rows[0].map(normalizeRosterHeader);
        const nameIndex = headers.findIndex((header) => ['name', 'fullname', 'studentname'].includes(header));
        const emailIndex = headers.findIndex((header) => ['email', 'institutionalemail', 'studentemail'].includes(header));
        const numberIndex = headers.findIndex((header) => ['studentnumber', 'id', 'studentid', 'number'].includes(header));
        if (nameIndex < 0 || emailIndex < 0 || numberIndex < 0) {
            throw new Error('Required columns are missing. Use Name, Email, and Student Number.');
        }
        return rows.slice(1).map((cells) => ({
            name: String(cells[nameIndex] || '').trim(),
            email: String(cells[emailIndex] || '').trim(),
            number: String(cells[numberIndex] || '').trim(),
        })).filter((student) => student.name || student.email || student.number);
    };

    const showRosterStatus = (message, state = '') => {
        if (!rosterStatus) return;
        rosterStatus.textContent = message;
        rosterStatus.className = `roster-import-status${state ? ` is-${state}` : ''}`;
        rosterStatus.hidden = false;
    };

    const showRosterPreview = (students) => {
        if (!rosterPreview || !rosterPreviewBody) return;
        rosterPreviewBody.replaceChildren();
        students.forEach((student) => {
            const row = document.createElement('tr');
            const values = [student.name, student.email, student.number];
            values.forEach((value) => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.append(cell);
            });
            const accountCell = document.createElement('td');
            const badge = document.createElement('span');
            badge.className = 'status-badge status-pending';
            badge.innerHTML = '<span class="status-dot"></span>To be created';
            accountCell.append(badge);
            row.append(accountCell);
            rosterPreviewBody.append(row);
        });
        rosterPreviewCount.textContent = `${students.length} student${students.length === 1 ? '' : 's'}`;
        rosterPreview.hidden = false;
    };

    const processRosterFile = async (file) => {
        if (!file) return;
        const extension = file.name.split('.').pop()?.toLocaleLowerCase();
        if (!['csv', 'xls', 'xlsx'].includes(extension || '')) {
            showRosterStatus('Choose an Excel (.xls or .xlsx) or CSV file.', 'error');
            return;
        }
        showRosterStatus(`Reading ${file.name}...`);
        rosterPreview.hidden = true;
        try {
            let rows;
            if (extension === 'csv') {
                rows = parseDelimitedText(await file.text());
            } else {
                const XLSX = await loadXlsxParser();
                const workbook = XLSX.read(await file.arrayBuffer(), { type: 'array' });
                const worksheet = workbook.Sheets[workbook.SheetNames[0]];
                rows = XLSX.utils.sheet_to_json(worksheet, { header: 1, defval: '' });
            }
            const students = parseRosterRows(rows);
            if (!students.length) throw new Error('No student rows were found in the file.');
            showRosterPreview(students);
            showRosterStatus(`${students.length} valid roster row${students.length === 1 ? '' : 's'} ready for review.`, 'success');
        } catch (error) {
            showRosterStatus(error instanceof Error ? error.message : 'The roster could not be read.', 'error');
        }
    };

    if (rosterDropzone && rosterFile) {
        rosterFile.addEventListener('change', () => processRosterFile(rosterFile.files?.[0]));
        ['dragenter', 'dragover'].forEach((eventName) => {
            rosterDropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                rosterDropzone.classList.add('is-dragging');
            });
        });
        ['dragleave', 'drop'].forEach((eventName) => {
            rosterDropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                rosterDropzone.classList.remove('is-dragging');
            });
        });
        rosterDropzone.addEventListener('drop', (event) => processRosterFile(event.dataTransfer?.files?.[0]));
    }
    document.getElementById('roster-cancel')?.addEventListener('click', () => {
        rosterPreview.hidden = true;
        rosterStatus.hidden = true;
        rosterFile.value = '';
    });
    document.getElementById('roster-confirm')?.addEventListener('click', () => {
        const classSelect = document.getElementById('roster-class-select');
        const classCode = classSelect?.value || 'this class';
        showRosterStatus(`Roster import prepared for ${classCode}. Accounts and enrollment are ready for the connected system.`, 'success');
        showToast('Student accounts and enrollment added to this demo class.');
    });

    const monitorSection = document.getElementById('monitor-section');
    const monitorExam = document.getElementById('monitor-exam');
    const monitorStart = document.getElementById('monitor-start');
    const monitorContent = document.getElementById('monitor-live-content');
    const monitorNavToggle = document.getElementById('monitor-nav-toggle');
    const monitorSessions = {
        'IT 204': [{ title: 'Midterm Examination - Data Structures', time: '119:58', active: 3 }],
        'CS 210': [{ title: 'Web Systems Midterm', time: '74:31', active: 3 }],
    };

    if (monitorSection && window.matchMedia('(max-width: 930px)').matches) {
        setSidebarOpen(false);
        document.body.classList.add('monitor-nav-hidden');
        monitorNavToggle?.setAttribute('aria-expanded', 'false');
        monitorNavToggle?.setAttribute('aria-label', 'Show navigation');
    }

    monitorSection?.addEventListener('change', () => {
        const sessions = monitorSessions[monitorSection.value] || [];
        monitorExam.replaceChildren(new Option('Choose an examination', ''));
        sessions.forEach((session) => monitorExam.add(new Option(session.title, session.title)));
        monitorExam.disabled = sessions.length === 0;
        monitorStart.disabled = true;
        monitorContent.hidden = true;
        if (sessions.length) {
            setSidebarOpen(false);
            document.body.classList.add('monitor-focus-mode');
            document.body.classList.add('monitor-nav-hidden');
            monitorNavToggle?.setAttribute('aria-expanded', 'false');
            monitorNavToggle?.setAttribute('aria-label', 'Show navigation');
            monitorExam.focus();
            if (document.fullscreenEnabled && !document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(() => {
                    showToast('Focus view is active. Use your browser controls if full-screen mode is unavailable.');
                });
            }
        } else {
            setSidebarOpen(true);
            document.body.classList.remove('monitor-focus-mode', 'monitor-nav-hidden');
            if (document.fullscreenElement) document.exitFullscreen();
        }
    });
    monitorNavToggle?.addEventListener('click', () => {
        const showNavigation = document.body.classList.contains('monitor-nav-hidden');
        setSidebarOpen(showNavigation);
    });

    const closeSeatEventPopovers = (except = null) => {
        document.querySelectorAll('[data-seat-event]').forEach((button) => {
            if (button === except) return;
            button.setAttribute('aria-expanded', 'false');
            button.closest('.seat-position')?.classList.remove('has-open-popover');
            const popover = document.getElementById(button.getAttribute('aria-controls'));
            if (popover) popover.hidden = true;
        });
    };

    document.querySelectorAll('[data-seat-event]').forEach((button) => {
        button.addEventListener('click', () => {
            const popover = document.getElementById(button.getAttribute('aria-controls'));
            if (!popover) return;
            const isOpen = button.getAttribute('aria-expanded') === 'true';
            closeSeatEventPopovers(button);
            button.setAttribute('aria-expanded', String(!isOpen));
            button.closest('.seat-position')?.classList.toggle('has-open-popover', !isOpen);
            popover.hidden = isOpen;
        });
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.seat-position')) closeSeatEventPopovers();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSeatEventPopovers();
    });

    monitorExam?.addEventListener('change', () => {
        monitorStart.disabled = !monitorExam.value;
    });
    monitorStart?.addEventListener('click', () => {
        const sessions = monitorSessions[monitorSection.value] || [];
        const session = sessions.find((item) => item.title === monitorExam.value);
        if (!session) return;
        document.getElementById('monitor-exam-name').textContent = session.title;
        document.getElementById('monitor-time').textContent = session.time;
        document.getElementById('monitor-active-count').textContent = String(session.active);
        monitorContent.hidden = false;
        monitorContent.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    const renderEventTimeline = (list, events) => {
        list.replaceChildren();
        if (!events.length) {
            const empty = document.createElement('li');
            empty.textContent = 'No recent events are available.';
            list.append(empty);
            return;
        }
        events.forEach((event) => {
            const item = document.createElement('li');
            const time = document.createElement('time');
            const type = document.createElement('strong');
            const details = document.createElement('p');
            time.textContent = event.occurred_at;
            type.textContent = event.event_type.replace(/_/g, ' ');
            details.textContent = event.details;
            item.append(time, type, details);
            list.append(item);
        });
    };

    const openAttemptDrawer = (row) => {
        if (!attemptDrawer) return;
        document.getElementById('attempt-drawer-student').textContent = row.dataset.student;
        document.getElementById('attempt-drawer-time').textContent = row.dataset.time;
        document.getElementById('attempt-drawer-connection').textContent = row.dataset.connection;
        document.getElementById('attempt-drawer-flags').textContent = row.dataset.flags;
        renderEventTimeline(document.getElementById('attempt-event-timeline'), JSON.parse(row.dataset.events || '[]'));
        attemptDrawerReturnFocus = row;
        attemptDrawer.hidden = false;
        document.body.classList.add('modal-open');
        attemptDrawer.querySelector('[data-attempt-drawer-close]')?.focus();
    };

    document.querySelectorAll('[data-attempt-row]').forEach((row) => {
        row.addEventListener('click', () => openAttemptDrawer(row));
        row.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openAttemptDrawer(row);
            }
        });
    });
    attemptDrawer?.querySelectorAll('[data-attempt-drawer-close]').forEach((button) => {
        button.addEventListener('click', closeAttemptDrawer);
    });
    attemptDrawer?.addEventListener('click', (event) => {
        if (event.target === attemptDrawer) closeAttemptDrawer();
    });

    const incidentSectionSelect = document.getElementById('incident-section-select');
    const incidentQueueResults = document.getElementById('incident-queue-results');
    const incidentSeverityFilter = document.getElementById('incident-severity-filter');
    const incidentStatusFilter = document.getElementById('incident-status-filter');
    const incidentQueueEmpty = document.getElementById('incident-queue-empty');
    const incidentRows = [...document.querySelectorAll('[data-incident-row]')];
    const incidentReviewForm = document.getElementById('incident-review-form');
    const incidentReviewStatus = document.getElementById('incident-review-status');
    const incidentReviewNote = document.getElementById('incident-review-note');
    let activeIncidentRow = null;
    const incidentStatusLabels = {
        'needs-review': 'Needs review',
        reviewed: 'Reviewed',
        dismissed: 'Dismissed',
    };

    const applyIncidentFilters = () => {
        const selectedSection = incidentSectionSelect.value;
        const severity = incidentSeverityFilter.value;
        const status = incidentStatusFilter.value;
        let visibleRows = 0;
        incidentRows.forEach((row) => {
            const matches = row.dataset.sectionCode === selectedSection
                && (!severity || row.dataset.severity === severity)
                && (!status || row.dataset.status === status);
            row.hidden = !matches;
            if (matches) visibleRows += 1;
        });
        incidentQueueEmpty.hidden = visibleRows > 0;
    };

    incidentSectionSelect?.addEventListener('change', () => {
        closeIncidentDrawer();
        incidentQueueResults.hidden = !incidentSectionSelect.value;
        if (!incidentSectionSelect.value) return;
        const selectedLabel = incidentSectionSelect.options[incidentSectionSelect.selectedIndex].text;
        document.getElementById('incident-section-label').textContent = selectedLabel;
        incidentSeverityFilter.value = '';
        incidentStatusFilter.value = '';
        applyIncidentFilters();
    });
    incidentSeverityFilter?.addEventListener('change', applyIncidentFilters);
    incidentStatusFilter?.addEventListener('change', applyIncidentFilters);

    const updateIncidentStatusBadge = (row, status) => {
        const badge = row.querySelector('[data-incident-status]');
        if (!badge) return;
        badge.className = `status-badge status-${status}`;
        const dot = document.createElement('span');
        dot.className = 'status-dot';
        badge.replaceChildren(dot, document.createTextNode(incidentStatusLabels[status]));
    };

    const setIncidentReviewRecord = (row) => {
        document.getElementById('incident-reviewed-by').textContent = row.dataset.reviewedBy || 'Not reviewed';
        document.getElementById('incident-reviewed-at').textContent = row.dataset.reviewedAt || '—';
        document.getElementById('incident-recorded-note').textContent = row.dataset.reviewNote || '—';
        const reviewerCell = row.querySelector('[data-incident-reviewer]');
        if (reviewerCell) reviewerCell.textContent = row.dataset.reviewedBy || '—';
    };

    const openIncidentDrawer = (row) => {
        activeIncidentRow = row;
        document.getElementById('incident-drawer-title').textContent = `Incident detail · ${row.dataset.student}`;
        document.getElementById('incident-detail-rule').textContent = row.dataset.rule;
        document.getElementById('incident-detail-severity').textContent = row.dataset.severity.charAt(0).toUpperCase() + row.dataset.severity.slice(1);
        document.getElementById('incident-detail-status').textContent = incidentStatusLabels[row.dataset.status];
        document.getElementById('incident-detail-student').textContent = row.dataset.student;
        document.getElementById('incident-detail-exam').textContent = row.dataset.exam;
        document.getElementById('incident-detail-created').textContent = row.dataset.createdAt;
        document.getElementById('incident-detail-metadata').textContent = row.dataset.metadata;
        incidentReviewStatus.value = row.dataset.status;
        incidentReviewNote.value = row.dataset.reviewNote || '';
        renderEventTimeline(document.getElementById('incident-event-timeline'), JSON.parse(row.dataset.events || '[]'));
        setIncidentReviewRecord(row);
        incidentDrawerReturnFocus = row;
        incidentDrawer.hidden = false;
        document.body.classList.add('modal-open');
        incidentDrawer.querySelector('[data-incident-drawer-close]')?.focus();
    };

    incidentRows.forEach((row) => {
        row.addEventListener('click', () => openIncidentDrawer(row));
        row.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openIncidentDrawer(row);
            }
        });
    });
    incidentDrawer?.querySelectorAll('[data-incident-drawer-close]').forEach((button) => {
        button.addEventListener('click', closeIncidentDrawer);
    });
    incidentDrawer?.addEventListener('click', (event) => {
        if (event.target === incidentDrawer) closeIncidentDrawer();
    });
    incidentReviewForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!activeIncidentRow || !incidentReviewForm.reportValidity()) return;
        const status = incidentReviewStatus.value;
        const note = incidentReviewNote.value.trim();
        if (!note) {
            incidentReviewNote.focus();
            return;
        }
        const reviewer = sessionStorage.getItem('egName') || 'Professor';
        const reviewedAt = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date());
        activeIncidentRow.dataset.status = status;
        activeIncidentRow.dataset.reviewNote = note;
        activeIncidentRow.dataset.reviewedBy = reviewer;
        activeIncidentRow.dataset.reviewedAt = reviewedAt;
        updateIncidentStatusBadge(activeIncidentRow, status);
        setIncidentReviewRecord(activeIncidentRow);
        applyIncidentFilters();
        showToast('Review recorded in this demo session.');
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
