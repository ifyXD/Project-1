<div class="forgot-password-wrapper">

    <div class="forgot-password-card">

        <div class="password-icon">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="30" height="30"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                <path d="M12 15v3"/>
            </svg>
        </div>

        <h1 class="forgot-title">Forgot Password?</h1>

        <p class="forgot-subtitle">
            Need help accessing your account?
        </p>

        <div class="password-notice">

            <h3 class="notice-title">
                Password Reset Assistance
            </h3>

            <p>
                For security purposes, password resets are
                handled by the DTO Administration.
            </p>

            <p>
                Please contact or visit the
                <strong>DTO Administration Office</strong>
                to request a password reset.
            </p>

            <a href="{{ route('login') }}" class="forgot-back-btn">
                <span>&larr;</span>
                Back to Login
            </a>

        </div>

        <p class="password-footer">
            Thank you for your understanding and cooperation.
        </p>

    </div>

</div>

<style>
    .forgot-password-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 100vh;
        padding: 24px;
        box-sizing: border-box;
    }

    .forgot-password-card {
        width: 100%;
        max-width: 440px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-sizing: border-box;
        text-align: center;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
    }

    .password-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
        border-radius: 50%;
    }

    .forgot-title {
        font-size: 26px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 8px;
    }

    .forgot-subtitle {
        font-size: 14px;
        color: #64748b;
        margin: 0 0 24px;
    }

    .password-notice {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px 18px;
        text-align: center;
    }

    .notice-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 14px;
    }

    .password-notice p {
        font-size: 14px;
        line-height: 1.7;
        color: #64748b;
        margin: 0 0 14px;
    }

    .password-notice strong {
        color: #1e293b;
        font-weight: 600;
    }

    .forgot-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: auto;
        padding: 11px 22px;
        margin-top: 8px;
        background: #1e40af;
        color: #ffffff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s ease,
                    transform 0.2s ease;
    }

    .forgot-back-btn:hover {
        background: #1e3a8a;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .forgot-back-btn span {
        font-size: 18px;
        line-height: 1;
    }

    .password-footer {
        margin: 22px 0 0;
        font-size: 12px;
        line-height: 1.6;
        color: #94a3b8;
    }

    @media (max-width: 480px) {
        .forgot-password-wrapper {
            padding: 16px;
        }

        .forgot-password-card {
            padding: 24px 20px;
        }

        .forgot-title {
            font-size: 23px;
        }
    }

    /* ======== PAGE ANIMATIONS ======== */

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.7);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Wrapper animation */
.forgot-password-wrapper {
    animation: fadeIn 0.4s ease-out;
}

/* Card entrance animation */
.forgot-password-card {
    animation: slideUp 0.6s ease-out both;
}

/* Lock icon animation */
.password-icon {
    animation: scaleIn 0.5s ease-out 0.2s both;
}

/* Title animation */
.forgot-title {
    animation: slideUp 0.5s ease-out 0.3s both;
}

/* Subtitle animation */
.forgot-subtitle {
    animation: slideUp 0.5s ease-out 0.4s both;
}

/* Notice animation */
.password-notice {
    animation: slideUp 0.5s ease-out 0.5s both;
}

/* Footer animation */
.password-footer {
    animation: fadeIn 0.5s ease-out 0.6s both;
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .forgot-password-wrapper,
    .forgot-password-card,
    .password-icon,
    .forgot-title,
    .forgot-subtitle,
    .password-notice,
    .password-footer {
        animation: none;
    }
}
</style>