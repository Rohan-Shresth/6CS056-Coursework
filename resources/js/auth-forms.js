const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const passwordPattern = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;

function valuesFor(form) {
    return Object.fromEntries(
        [...form.querySelectorAll('[data-auth-input]')].map((input) => [input.name, input.value.trim()]),
    );
}

function errorsFor(form) {
    const values = valuesFor(form);
    const errors = {};

    if (form.dataset.authForm === 'login') {
        errors.email = !values.email
            ? 'Enter your email address.'
            : !emailPattern.test(values.email)
              ? 'Enter a full email, like name@example.com.'
              : '';
        errors.password = values.password ? '' : 'Enter your password.';
        return errors;
    }

    errors.name = values.name ? '' : 'Enter your full name.';
    errors.email = !values.email
        ? 'Enter your email address.'
        : !emailPattern.test(values.email)
          ? 'Enter a full email, like name@example.com.'
          : '';
    errors.phone = values.phone ? '' : 'Enter your phone number.';
    errors.password = !values.password
        ? 'Enter a password.'
        : !passwordPattern.test(values.password)
          ? 'Use at least 8 characters with a letter and a number.'
          : '';
    errors.password_confirmation = values.password_confirmation
        ? values.password_confirmation === values.password
            ? ''
            : 'Passwords do not match.'
        : 'Type your password again.';

    return errors;
}

function renderErrors(form, errors, force = false) {
    for (const [name, message] of Object.entries(errors)) {
        const input = form.querySelector(`[name="${name}"]`);
        const wrapper = input?.closest('[data-field-wrapper]');
        const error = wrapper?.querySelector('[data-field-error]');
        const shouldShow = force || input?.dataset.touched === 'true';

        if (!input || !error || !shouldShow) continue;

        input.setAttribute('aria-invalid', message ? 'true' : 'false');
        error.textContent = message;
        error.classList.toggle('hidden', !message);
    }

    const terms = form.querySelector('[data-terms]');
    const termsError = form.querySelector('[data-terms-error]');
    if (terms && termsError && (force || terms.dataset.touched === 'true')) {
        const message = terms.checked ? '' : 'Please accept the Terms and Conditions to continue.';
        termsError.classList.toggle('hidden', !message);
        terms.setAttribute('aria-invalid', message ? 'true' : 'false');
    }
}

function isFormValid(form, errors) {
    return Object.values(errors).every((message) => !message)
        && (!form.querySelector('[data-terms]') || form.querySelector('[data-terms]').checked);
}

function setupForm(form) {
    const submitButton = form.querySelector('[data-auth-submit]');
    const status = form.querySelector('[data-form-status]');

    const refresh = () => {
        const errors = errorsFor(form);
        renderErrors(form, errors, form.dataset.attempted === 'true');
        if (submitButton) submitButton.disabled = !isFormValid(form, errors);
        if (status) status.classList.add('hidden');
    };

    form.querySelectorAll('[data-auth-input]').forEach((input) => {
        input.addEventListener('blur', () => {
            input.dataset.touched = 'true';
            refresh();
        });
        input.addEventListener('input', refresh);
    });

    form.querySelector('[data-terms]')?.addEventListener('change', (event) => {
        event.currentTarget.dataset.touched = 'true';
        refresh();
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        form.dataset.attempted = 'true';
        const errors = errorsFor(form);
        renderErrors(form, errors, true);

        if (!isFormValid(form, errors)) {
            form.querySelector('[aria-invalid="true"]')?.focus();
            return;
        }

        if (status) {
            status.textContent = 'This preview is front-end only. No information was sent or saved.';
            status.classList.remove('hidden');
        }
    });
}

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const wrapper = button.closest('[data-field-wrapper]');
        const input = wrapper?.querySelector('[data-auth-input]');
        if (!input) return;

        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(showing));
        button.setAttribute('aria-label', `${showing ? 'Hide' : 'Show'} ${wrapper.querySelector('label').textContent.toLowerCase()}`);
        button.querySelector('[data-eye-open]').classList.toggle('hidden', showing);
        button.querySelector('[data-eye-closed]').classList.toggle('hidden', !showing);
    });
});

document.querySelectorAll('[data-auth-form]').forEach(setupForm);
document.querySelectorAll('[data-ui-only]').forEach((link) => link.addEventListener('click', (event) => event.preventDefault()));
