
@vite([
    'resources/css/login.css',
    'resources/js/login.js',
])

<div class="login-container register-container">

    <div class="login-card">

        <div class="logo">
            <svg
                width="30"
                height="30"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <line x1="19" y1="8" x2="19" y2="14"/>
                <line x1="16" y1="11" x2="22" y2="11"/>
            </svg>
        </div>

        <h1>Create Account</h1>

        <p class="subtitle">Register to get started</p>

        <form
            id="registerForm"
            method="POST"
            action="{{ route('register') }}"
            novalidate
        >

            @csrf

            <!-- Full Name -->

            <div class="input-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    class="{{ $errors->has('name') ? 'invalid' : '' }}"
                    required
                >

            </div>

            <!-- Email Address -->

            <div class="input-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    class="{{ $errors->has('email') ? 'invalid' : '' }}"
                    required
                >

            </div>

            <!-- Error Popup -->

            <div
                class="error-popup {{ $errors->any() ? 'show server-error' : '' }}"
                id="errorPopup"
                role="alert"
            >

                <div class="error-wrapper">

                    <div class="error-content">

                        <span class="error-icon">⚠</span>

                        <div class="error-details">

                            <strong>Registration Failed</strong>

                            <p id="errorText">
                                {{ $errors->first() }}
                            </p>

                        </div>

                        <button
                            type="button"
                            class="close-error"
                            id="closeError"
                            aria-label="Dismiss error"
                        >
                            &times;
                        </button>

                    </div>

                </div>

            </div>

            <!-- Password -->

            <div class="input-group">

                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        class="{{ $errors->has('password') ? 'invalid' : '' }}"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        id="togglePassword"
                        aria-pressed="false"
                    >
                        Show
                    </button>

                </div>

                <!-- Password Strength -->

                <div class="password-strength" id="strengthContainer">

                    <div class="strength-track">

                        <div
                            class="strength-bar"
                            id="strengthBar"
                        ></div>

                    </div>

                    <p id="strengthText">
                        Password strength
                    </p>

                </div>

            </div>

            <!-- Confirm Password -->

            <div class="input-group">

                <label for="password_confirmation">
                    Confirm Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        id="toggleConfirmPassword"
                        aria-pressed="false"
                    >
                        Show
                    </button>

                </div>

                <p class="password-match" id="passwordMatch"></p>

            </div>

            <!-- Remember Me -->

            <div class="options">

                <label class="remember">

                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >

                    Remember me

                </label>

            </div>

            <!-- Register Button -->

            <button
                type="submit"
                class="login-btn"
                id="loginBtn"
            >

                <span id="buttonText">
                    Create Account
                </span>

                <span
                    class="login-spinner"
                    id="loginSpinner"
                    aria-hidden="true"
                ></span>

            </button>

        </form>

        <!-- Back to Login -->

        <div class="signup">

            Already have an account?

            <a href="{{ route('login') }}">Login</a>

        </div>

    </div>

</div>
