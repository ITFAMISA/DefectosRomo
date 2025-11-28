(function () {
    const toastStack = () => document.getElementById('toast-stack');

    const sanitize = (text) => {
        if (text === null || text === undefined) {
            return '';
        }
        return String(text).replace(/[&<>"']/g, (char) => {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            };
            return map[char] || char;
        });
    };

    function buildToast(message, type) {
        const colors = {
            success: 'bg-emerald-500',
            error: 'bg-red-500',
            info: 'bg-blue-500',
            warning: 'bg-amber-500'
        };
        const icons = {
            success: 'fa-circle-check',
            error: 'fa-circle-xmark',
            info: 'fa-circle-info',
            warning: 'fa-triangle-exclamation'
        };
        const toast = document.createElement('div');
        const safeMessage = sanitize(message);
        toast.className = `min-w-[260px] max-w-sm text-white px-5 py-4 rounded-xl shadow-2xl flex items-start gap-3 animate-slide-in ${colors[type] || colors.info}`;
        toast.innerHTML = `
            <i class="fa-solid ${icons[type] || icons.info} mt-1"></i>
            <div class="text-sm font-medium leading-relaxed">${safeMessage}</div>
        `;
        toast.addEventListener('click', () => dismissToast(toast));
        return toast;
    }

    function dismissToast(toast) {
        if (!toast) return;
        toast.classList.add('animate-fade-out');
        setTimeout(() => {
            toast.remove();
        }, 200);
    }

    function showToast(message, type = 'info', duration = 4000) {
        const stack = toastStack();
        if (!stack) return;

        const toast = buildToast(message, type);
        stack.appendChild(toast);

        setTimeout(() => {
            dismissToast(toast);
        }, duration);
    }

    function confirmAction(message) {
        return window.confirm(message);
    }

    function togglePanel(id) {
        const panel = document.getElementById(id);
        if (!panel) return;
        panel.classList.toggle('hidden');
    }

    function initTurnoRadios() {
        const radios = document.querySelectorAll('#turno-group label');
        if (!radios.length) return;
        const updateStyles = () => {
            radios.forEach(label => {
                const input = label.querySelector('input[type="radio"]');
                const dot = label.querySelector('.dot');
                if (input.checked) {
                    label.classList.add('border-primario', 'text-primario', 'shadow-md');
                    if (dot) {
                        dot.classList.remove('hidden');
                    }
                } else {
                    label.classList.remove('border-primario', 'text-primario', 'shadow-md');
                    if (dot) {
                        dot.classList.add('hidden');
                    }
                }
            });
        };
        radios.forEach(label => {
            label.addEventListener('click', () => {
                const input = label.querySelector('input[type="radio"]');
                if (input) {
                    input.checked = true;
                }
                updateStyles();
            });
        });
        updateStyles();
    }

    function initPanelToggles() {
        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-panel-toggle]');
            if (!trigger) return;
            const targetId = trigger.getAttribute('data-panel-toggle');
            if (!targetId) return;
            togglePanel(targetId);
            trigger.classList.toggle('rotate-180');
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initTurnoRadios();
        initPanelToggles();
    });

    window.App = {
        showToast,
        confirm: confirmAction,
        togglePanel,
    };
})();
