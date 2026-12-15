document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       1. ELEMENT REFERENCES
    ========================================= */

    const mascot = document.getElementById('bearMascot');

    const passwordInput = document.getElementById('password');

    const passwordToggle = document.getElementById('passwordToggle');


    if (!mascot || !passwordInput || !passwordToggle) {
        return;
    }


    /* =========================================
       2. PASSWORD FOCUS STATE
    ========================================= */

    let passwordFocused = false;


    /* =========================================
       3. UPDATE BEAR EXPRESSION
    ========================================= */

    function updateBearExpression() {

        // Reset previous expressions.

        mascot.classList.remove(
            'password-hidden',
            'password-visible'
        );


        // If password field is not active,
        // return to normal expression.

        if (!passwordFocused) {
            return;
        }


        // If password is visible,
        // open one eye.

        if (passwordInput.type === 'text') {

            mascot.classList.add('password-visible');

        }

        // If password is hidden,
        // close both eyes.

        else {

            mascot.classList.add('password-hidden');

        }

    }


    /* =========================================
       4. PASSWORD FOCUS
    ========================================= */

    passwordInput.addEventListener('focus', function () {

        passwordFocused = true;

        updateBearExpression();

    });


    /* =========================================
       5. PASSWORD BLUR
    ========================================= */

    passwordInput.addEventListener('blur', function () {

        passwordFocused = false;

        updateBearExpression();

    });


    /* =========================================
       6. PREVENT TOGGLE FROM BLURRING INPUT
    ========================================= */

    passwordToggle.addEventListener('mousedown', function (event) {

        event.preventDefault();

    });


    /* =========================================
       7. SHOW / HIDE PASSWORD
    ========================================= */

    passwordToggle.addEventListener('click', function () {

        const passwordIsHidden =
            passwordInput.type === 'password';


        if (passwordIsHidden) {

            // Show password.

            passwordInput.type = 'text';

            passwordToggle.textContent = 'HIDE';

            passwordToggle.setAttribute(
                'aria-label',
                'Hide password'
            );

            passwordToggle.setAttribute(
                'aria-pressed',
                'true'
            );

        } else {

            // Hide password.

            passwordInput.type = 'password';

            passwordToggle.textContent = 'SHOW';

            passwordToggle.setAttribute(
                'aria-label',
                'Show password'
            );

            passwordToggle.setAttribute(
                'aria-pressed',
                'false'
            );

        }


        // Keep the password field focused.

        passwordFocused = true;

        updateBearExpression();

    });


    /* =========================================
       8. INITIAL STATE
    ========================================= */

    updateBearExpression();

});

