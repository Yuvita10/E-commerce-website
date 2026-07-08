<?php
$pageTitle = 'Login / Register';
require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
    <div class="auth-card">

        <!-- HEADER -->
        <div class="auth-header">
            <div class="logo" style="color:#fff;">
                <span class="logo-icon"><i class="fas fa-bag-shopping"></i></span>
                <span class="logo-text">Style<em>Hub</em></span>
            </div>
            <p>Welcome back! Login to continue shopping 🛍️</p>
        </div>

        <!-- TABS -->
        <div class="auth-tabs">
            <button class="auth-tab active" data-tab="loginForm">Login</button>
            <button class="auth-tab" data-tab="registerForm">Sign Up</button>
        </div>

        <div class="auth-body">

            <!-- ================= LOGIN ================= -->
            <form class="auth-form active" id="loginForm" onsubmit="handleAuth(event, 'login')">

                <div class="error-msg" id="loginError"></div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit" class="auth-submit">
                    Login
                </button>
                <p style="text-align:center;margin-top:14px;font-size:14px;">
                 Don’t have an account?
                <span style="color:var(--rose-dark);cursor:pointer;font-weight:600;"
                   onclick="switchTab('registerForm')">
                   Create Account
                </span>
                </p>

            </form>


            <!-- ================= REGISTER ================= -->
            <form class="auth-form" id="registerForm" onsubmit="handleAuth(event, 'register')">

                <div class="error-msg" id="registerError"></div>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min 6 characters" required minlength="6">
                </div>

                <button type="submit" class="auth-submit">
                    Create Account
                </button>
                 <p style="text-align:center;margin-top:14px;font-size:14px;">
                Already have an account?
                <span style="color:var(--rose-dark);cursor:pointer;font-weight:600;"
                  onclick="switchTab('loginForm')">
                    Login
                </span>
                 </p>
            </form>

        </div>
    </div>
</section>

<script>
async function handleAuth(e, action) {
    e.preventDefault();

    const form = e.target;
    const errorId = action === 'login' ? 'loginError' : 'registerError';
    const errorEl = document.getElementById(errorId);

    if (errorEl) errorEl.style.display = 'none';

    const data = {};
    form.querySelectorAll('input[name]').forEach(i => {
        data[i.name] = i.value;
    });

    try {
        const res = await fetch('/fashion-store/api/auth.php?action=' + action, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const result = await res.json();

        if (result.success) {
            showToast('Welcome ' + result.name, 'success');

            setTimeout(() => {
                window.location.href = '/fashion-store/index.php';
            }, 1000);

        } else {
            if (errorEl) {
                errorEl.textContent = result.error;
                errorEl.style.display = 'block';
            }
        }

    } catch (err) {
        if (errorEl) {
            errorEl.textContent = 'Something went wrong!';
            errorEl.style.display = 'block';
        }
    }
}

/* ================= TAB SWITCH ================= */
document.querySelectorAll('.auth-tab').forEach(tab => {
    tab.addEventListener('click', function () {

        document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));

        this.classList.add('active');

        const target = document.getElementById(this.dataset.tab);
        if (target) target.classList.add('active');
    });
});

function switchTab(tabId) {
    document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));

    document.getElementById(tabId).classList.add('active');

    document.querySelector(`.auth-tab[data-tab="${tabId}"]`).classList.add('active');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>