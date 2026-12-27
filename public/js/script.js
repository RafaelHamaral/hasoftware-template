/**
 * SITE INSTITUCIONAL - SCRIPT PRINCIPAL
 * Responsável por: menu mobile, scroll suave, animações ao rolar e interações.
 */

(function () {
    'use strict';

    // ========== ELEMENTOS DO DOM ==========
    const header = document.getElementById('header');
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    const navLinks = document.querySelectorAll('.nav__link');
    const currentYearEl = document.getElementById('currentYear');

    // ========== MENU MOBILE ==========
    /**
     * Abre ou fecha o menu em telas pequenas.
     * Atualiza aria-expanded para acessibilidade.
     */
    function toggleMenu() {
        const isOpen = mainNav.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', isOpen);
        menuToggle.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    /**
     * Fecha o menu ao clicar em um link (útil em mobile).
     */
    function closeMenu() {
        mainNav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Abrir menu');
        document.body.style.overflow = '';
    }

    var headerVisibilityToggle = document.getElementById('headerVisibilityToggle');
    if (headerVisibilityToggle) {
        headerVisibilityToggle.addEventListener('click', function () {
            document.body.classList.toggle('is-header-hidden');
            var hidden = document.body.classList.contains('is-header-hidden');
            headerVisibilityToggle.setAttribute('aria-expanded', hidden ? 'false' : 'true');
            headerVisibilityToggle.setAttribute('aria-label', hidden ? 'Mostrar menu' : 'Ocultar menu');
            headerVisibilityToggle.textContent = hidden ? 'Mostrar menu' : 'Ocultar menu';
        });
    }

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', toggleMenu);
        navLinks.forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });
    }

    // ========== SCROLL SUAVE PARA ÂNCORAS ==========
    /**
     * Garante que links internos (#inicio, #sobre, etc.) rolem suavemente.
     * O CSS já define scroll-behavior: smooth no html; aqui tratamos o offset do header fixo.
     */
    navLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href && href.startsWith('#')) {
                const id = href.slice(1);
                const target = document.getElementById(id);
                if (target) {
                    e.preventDefault();
                    const headerHeight = header ? header.offsetHeight : 0;
                    const top = target.getBoundingClientRect().top + window.scrollY - headerHeight;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                }
            }
        });
    });

    // ========== HEADER COM EFEITO AO ROLAR ==========
    /**
     * Adiciona classe 'scrolled' no header após rolar um pouco, para sombra/destaque.
     */
    function updateHeaderOnScroll() {
        if (!header) return;
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
    updateHeaderOnScroll(); // estado inicial

    // ========== ANIMAÇÕES AO ROLAR A PÁGINA (REVEAL) ==========
    /**
     * Elementos com classe .reveal são animados quando entram na viewport.
     * Usa IntersectionObserver para performance.
     */
    const revealElements = document.querySelectorAll('.section__title, .section__subtitle, .about__container, .service-card, .contact__info, .contact__form');

    function addRevealClass() {
        revealElements.forEach(function (el) {
            el.classList.add('reveal');
        });
    }

    addRevealClass();

    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -60px 0px', // dispara um pouco antes de entrar na tela
        threshold: 0.1
    };

    const revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
            }
        });
    }, observerOptions);

    revealElements.forEach(function (el) {
        revealObserver.observe(el);
    });

    // ========== ANO ATUAL NO FOOTER ==========
    if (currentYearEl) {
        currentYearEl.textContent = new Date().getFullYear();
    }

    var contactMessage = document.getElementById('message');
    var draftKey = contactMessage && contactMessage.getAttribute('data-draft-key')
        ? contactMessage.getAttribute('data-draft-key')
        : 'hasoftware_contato_message';

    if (contactMessage) {
        try {
            var storedMessage = sessionStorage.getItem(draftKey);
            if (storedMessage !== null && storedMessage.trim() !== '') {
                contactMessage.value = storedMessage;
            }
        } catch (err) {
            // sessionStorage pode estar indisponível
        }

        contactMessage.addEventListener('input', function () {
            try {
                sessionStorage.setItem(draftKey, contactMessage.value);
            } catch (err) {
                // ignora falha de armazenamento
            }
        });
    }

    var WEEKS_PER_MONTH = 52 / 12;

    function parseRequiredPositiveNumber(raw) {
        var text = String(raw == null ? '' : raw).trim();
        if (text === '') {
            return { error: 'empty' };
        }
        var normalized = text.replace(',', '.');
        var value = Number(normalized);
        if (!isFinite(value)) {
            return { error: 'invalid' };
        }
        if (value <= 0) {
            return { error: 'negative' };
        }
        return { value: value };
    }

    function parseOptionalPositiveNumber(raw) {
        var text = String(raw == null ? '' : raw).trim();
        if (text === '') {
            return { value: null };
        }
        return parseRequiredPositiveNumber(text);
    }

    function monthlyHoursFromTask(timesPerWeek, minutesEach) {
        return timesPerWeek * minutesEach * WEEKS_PER_MONTH / 60;
    }

    function formatHoursAmount(hours) {
        var rounded = Math.round(hours * 10) / 10;
        if (Math.abs(rounded - Math.round(rounded)) < 0.05) {
            return String(Math.round(rounded)).replace('.', ',');
        }
        return String(rounded).replace('.', ',');
    }

    function formatBRL(amount) {
        try {
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(amount);
        } catch (err) {
            return 'R$ ' + formatHoursAmount(amount);
        }
    }

    function buildTaskCalcSummary(monthlyHours, yearlyHours, hourlyRate) {
        var message = 'Olá, calculei uma tarefa repetitiva: '
            + formatHoursAmount(monthlyHours)
            + ' horas/mês e '
            + formatHoursAmount(yearlyHours)
            + ' horas/ano. Quero automatizá-la.';
        if (hourlyRate != null) {
            var monthlyMoney = formatBRL(monthlyHours * hourlyRate);
            var yearlyMoney = formatBRL(yearlyHours * hourlyRate);
            message += ' Custo estimado: '
                + monthlyMoney
                + '/mês e '
                + yearlyMoney
                + '/ano. Economia potencial se deixar de fazer manualmente: '
                + monthlyMoney
                + '/mês e '
                + yearlyMoney
                + '/ano.';
        }
        return message;
    }

    var taskCalcForm = document.getElementById('taskCalcForm');
    var taskCalcTimes = document.getElementById('taskCalcTimes');
    var taskCalcMinutes = document.getElementById('taskCalcMinutes');
    var taskCalcRate = document.getElementById('taskCalcRate');
    var taskCalcError = document.getElementById('taskCalcError');
    var taskCalcResult = document.getElementById('taskCalcResult');
    var taskCalcTime = document.getElementById('taskCalcTime');
    var taskCalcCost = document.getElementById('taskCalcCost');
    var taskCalcSave = document.getElementById('taskCalcSave');
    var taskCalcCostRow = document.getElementById('taskCalcCostRow');
    var taskCalcSaveRow = document.getElementById('taskCalcSaveRow');
    var taskCalcCta = document.getElementById('taskCalcCta');
    var lastTaskSummary = '';
    var GENERIC_AUTOMATION_MESSAGE = (taskCalcCta && taskCalcCta.getAttribute('data-generic-message'))
        || 'Olá, quero automatizar uma tarefa repetitiva do meu negócio.';

    function showTaskCalcError(message) {
        lastTaskSummary = '';
        if (taskCalcError) {
            taskCalcError.hidden = false;
            taskCalcError.textContent = message;
        }
        if (taskCalcResult) {
            taskCalcResult.hidden = true;
        }
        if (taskCalcTime) {
            taskCalcTime.textContent = '';
        }
        if (taskCalcCost) {
            taskCalcCost.textContent = '';
        }
        if (taskCalcSave) {
            taskCalcSave.textContent = '';
        }
        if (taskCalcCostRow) {
            taskCalcCostRow.hidden = true;
        }
        if (taskCalcSaveRow) {
            taskCalcSaveRow.hidden = true;
        }
    }

    function runTaskCalc() {
        if (!taskCalcTimes || !taskCalcMinutes) {
            return false;
        }
        var timesParsed = parseRequiredPositiveNumber(taskCalcTimes.value);
        var minutesParsed = parseRequiredPositiveNumber(taskCalcMinutes.value);
        var rateParsed = parseOptionalPositiveNumber(taskCalcRate ? taskCalcRate.value : '');
        if (timesParsed.error === 'empty' || minutesParsed.error === 'empty') {
            showTaskCalcError('Preencha as vezes por semana e os minutos por execução com números maiores que zero.');
            return false;
        }
        if (timesParsed.error === 'negative' || minutesParsed.error === 'negative') {
            showTaskCalcError('Use apenas números positivos, sem zero ou valores negativos.');
            return false;
        }
        if (timesParsed.error || minutesParsed.error) {
            showTaskCalcError('Informe números válidos nas vezes por semana e nos minutos por execução.');
            return false;
        }
        if (rateParsed.error === 'negative') {
            showTaskCalcError('O custo por hora, se informado, deve ser um número positivo.');
            return false;
        }
        if (rateParsed.error) {
            showTaskCalcError('Informe um custo por hora válido ou deixe o campo em branco.');
            return false;
        }
        var monthlyHours = monthlyHoursFromTask(timesParsed.value, minutesParsed.value);
        var yearlyHours = monthlyHours * 12;
        var hourlyRate = rateParsed.value;
        lastTaskSummary = buildTaskCalcSummary(monthlyHours, yearlyHours, hourlyRate);
        if (taskCalcTime) {
            taskCalcTime.textContent = formatHoursAmount(monthlyHours)
                + ' h/mês · '
                + formatHoursAmount(yearlyHours)
                + ' h/ano';
        }
        if (hourlyRate != null) {
            var moneyMonth = formatBRL(monthlyHours * hourlyRate);
            var moneyYear = formatBRL(yearlyHours * hourlyRate);
            var moneyText = moneyMonth + '/mês · ' + moneyYear + '/ano';
            if (taskCalcCost) {
                taskCalcCost.textContent = moneyText;
            }
            if (taskCalcSave) {
                taskCalcSave.textContent = moneyText;
            }
            if (taskCalcCostRow) {
                taskCalcCostRow.hidden = false;
            }
            if (taskCalcSaveRow) {
                taskCalcSaveRow.hidden = false;
            }
        } else if (taskCalcCostRow && taskCalcSaveRow) {
            taskCalcCostRow.hidden = true;
            taskCalcSaveRow.hidden = true;
        }
        if (taskCalcError) {
            taskCalcError.hidden = true;
            taskCalcError.textContent = '';
        }
        if (taskCalcResult) {
            taskCalcResult.hidden = false;
        }
        return true;
    }

    function taskCalcFieldsAreEmpty() {
        var timesEmpty = !taskCalcTimes || String(taskCalcTimes.value).trim() === '';
        var minutesEmpty = !taskCalcMinutes || String(taskCalcMinutes.value).trim() === '';
        var rateEmpty = !taskCalcRate || String(taskCalcRate.value).trim() === '';
        return timesEmpty && minutesEmpty && rateEmpty;
    }

    function applyTaskCalcMessage(message) {
        var whatsappNumber = taskCalcCta ? String(taskCalcCta.getAttribute('data-whatsapp-number') || '') : '';
        if (whatsappNumber !== '') {
            taskCalcCta.setAttribute(
                'href',
                'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(message)
            );
            return 'whatsapp';
        }
        if (contactMessage) {
            contactMessage.value = message;
        }
        try {
            sessionStorage.setItem(draftKey, message);
        } catch (err) {
            // segue para o formulário
        }
        return 'contato';
    }

    function scrollToContactForm() {
        var contact = document.getElementById('contato');
        if (!contact) {
            return;
        }
        var headerHeight = header ? (header.offsetHeight || 0) : 0;
        var top = contact.getBoundingClientRect().top + window.scrollY - headerHeight;
        window.scrollTo({ top: top, behavior: 'smooth' });
        window.location.hash = 'contato';
    }

    if (taskCalcForm) {
        taskCalcForm.addEventListener('submit', function (e) {
            e.preventDefault();
            runTaskCalc();
        });
    }

    if (taskCalcCta) {
        taskCalcCta.addEventListener('click', function (e) {
            var message = GENERIC_AUTOMATION_MESSAGE;
            if (!taskCalcFieldsAreEmpty()) {
                if (!runTaskCalc()) {
                    e.preventDefault();
                    return;
                }
                message = lastTaskSummary || GENERIC_AUTOMATION_MESSAGE;
            }
            var dest = applyTaskCalcMessage(message);
            if (dest === 'contato') {
                e.preventDefault();
                scrollToContactForm();
            }
        });
    }

    var demoPanelCta = document.getElementById('demoPanelCta');
    if (demoPanelCta) {
        demoPanelCta.addEventListener('click', function () {
            try {
                var existing = sessionStorage.getItem(draftKey);
                if (existing !== null && existing.trim() !== '') {
                    return;
                }
                var preset = demoPanelCta.getAttribute('data-painel-message') || '';
                if (preset !== '') {
                    sessionStorage.setItem(draftKey, preset);
                }
            } catch (err) {
                // segue o href com o parâmetro interesse=painel
            }
        });
    }

    var configFlash = document.getElementById('configFlash');
    if (configFlash && configFlash.open && configFlash.classList.contains('config-popup--success')) {
        setTimeout(function () {
            if (typeof configFlash.close === 'function') {
                configFlash.close();
            }
        }, 4000);
    }

    var COOKIE_NOTICE_KEY = 'hasoftware_cookie_notice';
    var cookieBanner = document.getElementById('cookie-banner');
    var cookieAck = document.getElementById('cookieBannerAck');
    var cookiePrefs = document.getElementById('cookiePreferencesLink');

    function cookieNoticeRead() {
        try {
            var raw = localStorage.getItem(COOKIE_NOTICE_KEY);
            if (!raw) {
                return null;
            }
            var data = JSON.parse(raw);
            return data && data.ack === true ? data : null;
        } catch (err) {
            return null;
        }
    }

    function cookieNoticeWrite() {
        try {
            localStorage.setItem(COOKIE_NOTICE_KEY, JSON.stringify({
                ack: true,
                at: Date.now()
            }));
        } catch (err) {
            // navegador sem armazenamento
        }
        document.cookie = 'cookie_notice=1; Path=/; Max-Age=31536000; SameSite=Lax';
    }

    function cookieBannerShow(focusBtn) {
        if (!cookieBanner) {
            return;
        }
        cookieBanner.hidden = false;
        if (focusBtn && cookieAck) {
            cookieAck.focus();
        }
    }

    function cookieBannerHide() {
        if (!cookieBanner) {
            return;
        }
        cookieBanner.hidden = true;
    }

    if (cookieBanner) {
        if (!cookieNoticeRead()) {
            cookieBannerShow(false);
        }

        if (cookieAck) {
            cookieAck.addEventListener('click', function () {
                cookieNoticeWrite();
                cookieBannerHide();
                if (cookiePrefs) {
                    cookiePrefs.focus();
                }
            });
        }

        if (cookiePrefs) {
            cookiePrefs.addEventListener('click', function (event) {
                event.preventDefault();
                cookieBannerShow(true);
            });
        }

        cookieBanner.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') {
                return;
            }
            if (cookieNoticeRead()) {
                cookieBannerHide();
                if (cookiePrefs) {
                    cookiePrefs.focus();
                }
            }
        });
    }

})();
