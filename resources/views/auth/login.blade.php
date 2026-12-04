
@vite([
    'resources/css/login.css',
    'resources/js/login.js',
])

<div class="login-container">

    <div class="login-card">

        <div class="logo">✓</div>

        <h1>Welcome Back</h1>

        <p class="subtitle">Login to your account</p>

        <form
            id="loginForm"
            method="POST"
            action="{{ route('login') }}"
            novalidate
        >

            @csrf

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

                        <!-- Error Icon -->

                        <svg
                            class="error-icon"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>

                        <!-- Error Message -->

                        <div class="error-details">

                            <strong>Login Failed</strong>

                            <p id="errorText">
                                {{ $errors->first() }}
                            </p>

                        </div>

                        <!-- Exit Button -->

                        <button
                            type="button"
                            class="close-error"
                            id="closeError"
                            aria-label="Dismiss error message"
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
    placeholder="Enter your password"
    autocomplete="current-password"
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

            </div>

            <!-- Login Options -->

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

                <a href="{{ route('password.request') }}" class="forgot">
                    Forgot password?
                </a>

            </div>

            <!-- Login Button -->

            <button
                type="submit"
                class="login-btn"
                id="loginBtn"
            >

                <span id="buttonText">Login</span>

                <span
                    class="login-spinner"
                    id="loginSpinner"
                    aria-hidden="true"
                ></span>

            </button>

        </form>

        <!-- Signup -->
<div class="signup">

    Don't have an account?

    <a href="{{ route('register') }}">Create Account</a>

</div>

    </div>

</div>
