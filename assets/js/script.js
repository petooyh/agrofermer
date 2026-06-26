// assets/js/script.js
// Простой роутер SPA на хэшах и обработка формы заявки.

document.addEventListener('DOMContentLoaded', function () {
    var views = document.querySelectorAll('.view');
    var navLinks = document.querySelectorAll('[data-route]');
    var burger = document.getElementById('burger');
    var mainNav = document.getElementById('main-nav');

    function showView(name) {
        var found = false;

        views.forEach(function (section) {
            if (section.dataset.view === name) {
                section.hidden = false;
                found = true;
            } else {
                section.hidden = true;
            }
        });

        // если такой секции нет — показываем главную (заодно ловим левые хэши)
        if (!found) {
            views.forEach(function (section) {
                section.hidden = section.dataset.view !== 'home';
            });
            name = 'home';
        }

        navLinks.forEach(function (link) {
            if (link.classList.contains('logo')) return;
            link.classList.toggle('active', link.dataset.route === name);
        });

        // закрываем мобильное меню после перехода
        if (mainNav.classList.contains('open')) {
            mainNav.classList.remove('open');
            burger.setAttribute('aria-expanded', 'false');
        }

        window.scrollTo({ top: 0, behavior: 'instant' in window ? 'instant' : 'auto' });
    }

    function routeFromHash() {
        var hash = window.location.hash.replace('#', '') || 'home';
        showView(hash);
    }

    window.addEventListener('hashchange', routeFromHash);
    routeFromHash();

    burger.addEventListener('click', function () {
        var isOpen = mainNav.classList.toggle('open');
        burger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // ===== Форма заявки =====
    var form = document.getElementById('request-form');
    if (!form) return;

    var statusEl = document.getElementById('form-status');

    function setStatus(message, type) {
        statusEl.textContent = message;
        statusEl.className = 'form-status ' + (type || '');
    }

    function markInvalid(field, isInvalid) {
        field.classList.toggle('invalid', isInvalid);
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var nameField = document.getElementById('f-name');
        var phoneField = document.getElementById('f-phone');
        var emailField = document.getElementById('f-email');

        var nameOk = nameField.value.trim().length >= 2;
        var digitsOnly = phoneField.value.replace(/\D/g, '');
        var phoneOk = digitsOnly.length >= 10 && digitsOnly.length <= 11;
        var emailOk = emailField.value.trim() === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value.trim());

        markInvalid(nameField, !nameOk);
        markInvalid(phoneField, !phoneOk);
        markInvalid(emailField, !emailOk);

        if (!nameOk || !phoneOk || !emailOk) {
            setStatus('Проверьте поля, отмеченные красным.', 'error');
            return;
        }

        var submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        setStatus('Отправляем...', '');

        var formData = new FormData(form);

        fetch('includes/send_request.php', {
            method: 'POST',
            body: formData
        })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { ok: response.ok, data: data };
                });
            })
            .then(function (result) {
                if (result.data && result.data.success) {
                    setStatus('Заявка отправлена. Менеджер свяжется с вами в ближайшее время.', 'ok');
                    form.reset();
                } else {
                    setStatus((result.data && result.data.error) || 'Не удалось отправить заявку.', 'error');
                }
            })
            .catch(function () {
                setStatus('Ошибка соединения. Проверьте интернет и попробуйте снова.', 'error');
            })
            .finally(function () {
                submitBtn.disabled = false;
            });
    });
});
