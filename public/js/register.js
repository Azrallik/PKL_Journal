
document.addEventListener('DOMContentLoaded', () => {

    /*
    =========================================
    SHOW / HIDE PASSWORD
    =========================================
    */

    document.querySelectorAll('[data-toggle="password"]').forEach((button) => {

        button.addEventListener('click', () => {

            const input = document.getElementById(button.dataset.toggle);

            if (!input) return;

            const showing = input.type === 'password';

            input.type = showing ? 'text' : 'password';

            button.textContent = showing ? 'HIDE' : 'SHOW';

            button.setAttribute(
                'aria-pressed',
                String(showing)
            );

            input.focus();

        });

    });


    /*
    =========================================
    PASSWORD STRENGTH
    =========================================
    */

    const password = document.getElementById('password');

    const strengthBar = document.getElementById('strengthBar');

    const strengthText = document.getElementById('strengthText');

    if (password && strengthBar && strengthText) {

        password.addEventListener('input', () => {

            const value = password.value;

            let score = 0;

            if (value.length >= 8) score++;

            if (/[A-Z]/.test(value) && /[a-z]/.test(value)) {
                score++;
            }

            if (/\d/.test(value)) score++;

            if (/[^A-Za-z0-9]/.test(value)) score++;

            const widths = [
                '0%',
                '25%',
                '50%',
                '75%',
                '100%'
            ];

            const labels = [
                'Use at least 8 characters.',
                'Weak password',
                'Fair password',
                'Good password',
                'Strong password'
            ];

            const colors = [
                '#E8C4CE',
                '#D9A5B3',
                '#C994A4',
                '#B98291',
                '#7D9B83'
            ];

            strengthBar.style.width = widths[score];

            strengthText.textContent =
                value.length === 0
                    ? labels[0]
                    : labels[score];

            strengthBar.style.backgroundColor = colors[score];

        });

    }


    /*
    =========================================
    CONFIRM PASSWORD
    =========================================
    */

    const form = document.getElementById('registerForm');

    const confirmation = document.getElementById('password_confirmation');

    const confirmError = document.getElementById('confirmError');

    if (form && password && confirmation && confirmError) {

        const checkConfirmation = () => {

            const mismatch =
                confirmation.value.length > 0 &&
                password.value !== confirmation.value;

            confirmError.hidden = !mismatch;

            confirmation.setCustomValidity(
                mismatch ? 'Passwords do not match.' : ''
            );

            return !mismatch;

        };

        confirmation.addEventListener('input', checkConfirmation);

        password.addEventListener('input', checkConfirmation);

        form.addEventListener('submit', (event) => {

            if (!checkConfirmation()) {

                event.preventDefault();

                confirmation.focus();

            }

        });

    }

});