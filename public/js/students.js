document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    if (menuButton && sidebar) {
        menuButton.addEventListener('click', function () {
            const open = sidebar.classList.toggle('open');
            menuButton.setAttribute('aria-expanded', String(open));
        });
    }

    const modal = document.getElementById('delete-modal');
    const cancel = document.getElementById('cancel-delete');
    const confirm = document.getElementById('confirm-delete');
    const description = document.getElementById('delete-description');
    let pendingForm = null;
    let previousFocus = null;

    function closeDialog() {
        if (modal) modal.hidden = true;
        if (previousFocus) previousFocus.focus();
        pendingForm = null;
    }

    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!modal || !confirm) {
                if (window.confirm('Delete this student? This action cannot be undone.')) form.submit();
                return;
            }
            pendingForm = form;
            previousFocus = document.activeElement;
            const name = form.getAttribute('data-student-name') || 'this student';
            description.textContent = 'Are you sure you want to delete ' + name + '? This action cannot be undone.';
            modal.hidden = false;
            confirm.focus();
        });
    });
    if (cancel) cancel.addEventListener('click', closeDialog);
    if (confirm) confirm.addEventListener('click', function () {
        if (pendingForm) pendingForm.submit();
    });
    if (modal) modal.addEventListener('click', function (event) {
        if (event.target === modal) closeDialog();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal && !modal.hidden) closeDialog();
        if (event.key === 'Tab' && modal && !modal.hidden) {
            const active = document.activeElement;
            if (event.shiftKey && active === confirm) { event.preventDefault(); cancel.focus(); }
            else if (!event.shiftKey && active === cancel) { event.preventDefault(); confirm.focus(); }
        }
    });

    document.querySelectorAll('.alert-close').forEach(function (button) {
        button.addEventListener('click', function () {
            const alert = button.closest('.alert');
            if (alert) alert.remove();
        });
    });
});
