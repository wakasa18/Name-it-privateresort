<style>
    .admin-login-wrap {
        min-height: calc(100vh - 120px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
        background:
            radial-gradient(circle at top left, rgba(14, 165, 164, .10), transparent 28%),
            radial-gradient(circle at bottom right, rgba(15, 118, 110, .08), transparent 24%),
            linear-gradient(180deg, #f8fafc 0%, #eef6f7 100%);
    }

    .admin-login-card {
        width: 100%;
        max-width: 460px;
        background: rgba(255, 255, 255, .96);
        border: 1px solid rgba(226, 232, 240, .95);
        border-radius: 28px;
        box-shadow: 0 24px 60px rgba(2, 6, 23, .10);
        padding: 32px;
        backdrop-filter: blur(10px);
    }

    .admin-login-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(14, 165, 164, .08);
        border: 1px solid rgba(14, 165, 164, .16);
        color: #0f766e;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .2px;
        margin-bottom: 16px;
    }

    .admin-login-title {
        font-size: 30px;
        line-height: 1.05;
        font-weight: 950;
        color: #0f172a;
        margin: 0;
        letter-spacing: -.02em;
    }

    .admin-login-sub {
        margin-top: 10px;
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
    }

    .admin-login-alert {
        margin-top: 18px;
        padding: 13px 14px;
        border-radius: 16px;
        border: 1px solid rgba(239, 68, 68, .20);
        background: rgba(239, 68, 68, .06);
        color: #b91c1c;
        font-size: 14px;
        line-height: 1.55;
        font-weight: 600;
    }

    .admin-login-divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(226, 232, 240, 1), transparent);
        margin: 22px 0;
    }

    .admin-login-form {
        display: grid;
        gap: 16px;
    }

    .admin-login-field label {
        display: block;
        margin-bottom: 8px;
        color: #0f172a;
        font-size: 13px;
        font-weight: 850;
    }

    .admin-login-input-wrap {
        position: relative;
    }

    .admin-login-input {
        width: 100%;
        height: 50px;
        border-radius: 16px;
        border: 1px solid rgba(203, 213, 225, .95);
        background: #fff;
        padding: 0 15px;
        font-size: 14px;
        color: #0f172a;
        transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease;
        box-sizing: border-box;
    }

    .admin-login-input:focus {
        outline: none;
        border-color: rgba(14, 165, 164, .55);
        box-shadow: 0 0 0 4px rgba(14, 165, 164, .12);
    }

    .admin-login-password {
        padding-right: 48px;
    }

    .toggle-pass {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #64748b;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
        padding: 4px;
    }

    .toggle-pass:hover {
        color: #0f172a;
    }

    .admin-login-btn {
        width: 100%;
        border: none;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #0ea5a4, #0f766e);
        color: #fff;
        font-size: 15px;
        font-weight: 900;
        letter-spacing: .2px;
        cursor: pointer;
        box-shadow: 0 14px 28px rgba(14, 165, 164, .28);
        transition: transform .16s ease, box-shadow .16s ease, filter .16s ease;
    }

    .admin-login-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 18px 34px rgba(14, 165, 164, .30);
        filter: brightness(1.02);
    }

    .admin-login-btn:active {
        transform: translateY(0);
    }

    .admin-login-foot {
        margin-top: 16px;
        text-align: center;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 640px) {
        .admin-login-wrap {
            padding: 24px 14px;
            min-height: auto;
        }

        .admin-login-card {
            padding: 22px 18px;
            border-radius: 22px;
        }

        .admin-login-title {
            font-size: 26px;
        }

        .admin-login-sub {
            font-size: 13px;
        }

        .admin-login-input {
            height: 48px;
            font-size: 14px;
        }

        .admin-login-btn {
            height: 50px;
            font-size: 14px;
        }
    }
</style>

<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="admin-login-badge">Admin Portal</div>

        <h1 class="admin-login-title">Welcome back</h1>
        <div class="admin-login-sub">Sign in to manage reservations, payments, blocked dates, and resort schedule.</div>

        <?php if (!empty($error)): ?>
            <div class="admin-login-alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="admin-login-divider"></div>

        <form method="post" action="<?= base_url('index.php/admin/login') ?>" class="admin-login-form">
            <div class="admin-login-field">
                <label for="username">Username</label>
                <div class="admin-login-input-wrap">
                    <input id="username" class="admin-login-input" type="text" name="username"
                        placeholder="Enter your username" required>
                </div>
            </div>

            <div class="admin-login-field">
                <label for="password">Password</label>
                <div class="admin-login-input-wrap">
                    <input id="password" class="admin-login-input admin-login-password" type="password" name="password"
                        placeholder="Enter your password" required>
                    <button type="button" class="toggle-pass" id="togglePass" aria-label="Show password">👁</button>
                </div>
            </div>

            <button class="admin-login-btn" type="submit">Login to Admin Panel</button>
        </form>

        <div class="admin-login-foot">
            Serene Infinity Private Resort Administration
        </div>
    </div>
</div>

<script>
    (function () {
        const pass = document.getElementById('password');
        const btn = document.getElementById('togglePass');

        if (!pass || !btn) return;

        btn.addEventListener('click', function () {
            const isPassword = pass.getAttribute('type') === 'password';
            pass.setAttribute('type', isPassword ? 'text' : 'password');
            btn.textContent = isPassword ? '🙈' : '👁';
            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    })();
</script>