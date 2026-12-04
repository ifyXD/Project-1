// =================================
// DETECT LOGIN OR REGISTER FORM
// =================================

const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const isRegister = Boolean(registerForm);
const form = loginForm || registerForm;

// =================================
// SELECT ELEMENTS (Safe selection with optional chaining)
// =================================

const fullName = document.getElementById('name');
const email = document.getElementById('email');
const password = document.getElementById('password');
const confirmPassword = document.getElementById('password_confirmation');

const togglePassword = document.getElementById('togglePassword');
const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');

const errorPopup = document.getElementById('errorPopup');
const errorText = document.getElementById('errorText');
const closeError = document.getElementById('closeError');

const loginBtn = document.getElementById('loginBtn');
const buttonText = document.getElementById('buttonText');
const loginSpinner = document.getElementById('loginSpinner');

const remember = document.getElementById('remember');

const strengthContainer = document.getElementById('strengthContainer');
const strengthBar = document.getElementById('strengthBar');
const strengthText = document.getElementById('strengthText');

const passwordMatch = document.getElementById('passwordMatch');

// =================================
// PASSWORD VISIBILITY TOGGLE
// =================================

function setupPasswordToggle(input, button) {
    if (!input || !button) return;

    button.addEventListener('click', (e) => {
        e.preventDefault();
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        button.textContent = isHidden ? 'Hide' : 'Show';
        button.setAttribute('aria-pressed', String(isHidden));
    });
}

setupPasswordToggle(password, togglePassword);
setupPasswordToggle(confirmPassword, toggleConfirmPassword);

// =================================
// SHOW ERROR POPUP
// =================================

function showError(text, inputs = []) {
    if (!errorPopup || !errorText) return;

    errorText.textContent = text;
    errorPopup.classList.remove('shake-error', 'server-error');
    errorPopup.classList.add('show');

    // Restart shake animation
    void errorPopup.offsetWidth;
    errorPopup.classList.add('shake-error');

    // Highlight invalid inputs
    inputs.forEach((input) => {
        if (!input) return;
        input.classList.remove('valid');
        input.classList.add('invalid');
        input.setAttribute('aria-invalid', 'true');
    });

    // Focus first invalid input
    if (inputs[0]) {
        inputs[0].focus();
    }
}

// =================================
// CLEAR ERROR POPUP
// =================================

function clearError() {
    if (!errorPopup) return;

    errorPopup.classList.remove('show', 'shake-error', 'server-error');

    if (form) {
        form.querySelectorAll('.invalid').forEach((input) => {
            input.classList.remove('invalid');
            input.setAttribute('aria-invalid', 'false');
        });
    }
}

// =================================
// CLOSE ERROR BUTTON
// =================================

if (closeError) {
    closeError.addEventListener('click', () => {
        clearError();
        email?.focus();
    });
}

// =================================
// CLEAR ERROR WHEN TYPING
// =================================

[fullName, email, password, confirmPassword].forEach((input) => {
    input?.addEventListener('input', clearError);
});

// =================================
// PASSWORD STRENGTH INDICATOR
// =================================

function checkPasswordStrength() {
    if (!strengthContainer || !strengthBar || !strengthText || !password) {
        return;
    }

    const value = password.value;

    // Hide if empty
    if (value.length === 0) {
        strengthContainer.classList.remove('active');
        strengthBar.className = 'strength-bar';
        strengthText.textContent = 'Password strength';
        return;
    }

    // Show strength indicator
    strengthContainer.classList.add('active');

    let score = 0;
    let level = 'weak';

    // Length scoring
    if (value.length >= 8) score++;
    if (value.length >= 12) score++;
    if (value.length >= 16) score++;

    // Character type scoring
    if (/[a-z]/.test(value)) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    // Determine level
    if (value.length < 8) {
        level = 'weak';
    } else if (score >= 6) {
        level = 'strong';
    } else if (score >= 5) {
        level = 'good';
    } else if (score >= 4) {
        level = 'fair';
    } else {
        level = 'weak';
    }

    // Update UI
    strengthBar.className = `strength-bar ${level}`;
    strengthText.className = `strength-text ${level}`;

    const labels = {
        weak: 'Weak password',
        fair: 'Fair password',
        good: 'Good password',
        strong: 'Strong password',
    };

    strengthText.textContent = labels[level];
}

// =================================
// PASSWORD MATCH INDICATOR
// =================================

function checkPasswordMatch() {
    if (!confirmPassword || !passwordMatch || !password) return;

    confirmPassword.classList.remove('valid', 'invalid');

    // Clear if empty
    if (confirmPassword.value === '') {
        passwordMatch.textContent = '';
        passwordMatch.className = 'password-match';
        confirmPassword.setAttribute('aria-invalid', 'false');
        return;
    }

    // Check if passwords match
    if (password.value === confirmPassword.value) {
        passwordMatch.textContent = '✓ Passwords match';
        passwordMatch.className = 'password-match success';
        confirmPassword.classList.add('valid');
        confirmPassword.setAttribute('aria-invalid', 'false');
    } else {
        passwordMatch.textContent = '✕ Passwords do not match';
        passwordMatch.className = 'password-match error';
        confirmPassword.classList.add('invalid');
        confirmPassword.setAttribute('aria-invalid', 'true');
    }
}

// =================================
// PASSWORD EVENT LISTENERS
// =================================

if (password) {
    password.addEventListener('input', () => {
        checkPasswordStrength();
        checkPasswordMatch();
    });
}

if (confirmPassword) {
    confirmPassword.addEventListener('input', checkPasswordMatch);
}

// =================================
// REMEMBER EMAIL (LOGIN ONLY)
// =================================

if (loginForm && remember && email) {
    try {
        const savedEmail = localStorage.getItem('rememberedEmail');
        if (savedEmail && !email.value) {
            email.value = savedEmail;
            remember.checked = true;
        }
    } catch (error) {
        // Continue if storage unavailable
    }

    remember.addEventListener('change', () => {
        if (!remember.checked) {
            try {
                localStorage.removeItem('rememberedEmail');
            } catch (error) {
                // Storage unavailable
            }
        }
    });
}

// =================================
// FORM VALIDATION & SUBMISSION
// =================================

if (form) {
    form.addEventListener('submit', (event) => {
        clearError();

        // Validate full name (register only)
        if (isRegister && fullName && !fullName.value.trim()) {
            event.preventDefault();
            showError('Please enter your full name.', [fullName]);
            return;
        }

        // Validate email
        if (email && !email.value.trim()) {
            event.preventDefault();
            showError('Please enter your email address.', [email]);
            return;
        }

        if (email && !email.validity.valid) {
            event.preventDefault();
            showError('Please enter a valid email address.', [email]);
            return;
        }

        // Validate password
        if (!password || !password.value) {
            event.preventDefault();
            showError('Please enter your password.', [password]);
            return;
        }

        // Additional validation for register
        if (isRegister) {
            // Check password length
            if (password.value.length < 8) {
                event.preventDefault();
                showError('Password must be at least 8 characters.', [password]);
                return;
            }

            // Check password confirmation
            if (!confirmPassword || !confirmPassword.value) {
                event.preventDefault();
                showError('Please confirm your password.', [confirmPassword]);
                return;
            }

            // Check passwords match
            if (password.value !== confirmPassword.value) {
                event.preventDefault();
                showError('Passwords do not match.', [confirmPassword]);
                return;
            }
        }

        // Save email if remember is checked (login only)
        if (loginForm && remember) {
            try {
                if (remember.checked) {
                    localStorage.setItem('rememberedEmail', email.value.trim());
                } else {
                    localStorage.removeItem('rememberedEmail');
                }
            } catch (error) {
                // Continue without saving
            }
        }

        // Show loading state
        if (loginBtn && buttonText && loginSpinner) {
            loginBtn.disabled = true;
            buttonText.textContent = isRegister ? 'Creating account...' : 'Logging in...';
            loginSpinner.classList.add('active');
        }
    });
}

// =================================
// RESET BUTTON STATE ON PAGE RESTORE
// =================================

window.addEventListener('pageshow', () => {
    if (loginBtn && buttonText && loginSpinner) {
        loginBtn.disabled = false;
        buttonText.textContent = isRegister ? 'Create Account' : 'Login';
        loginSpinner.classList.remove('active');
    }
});
