/**
 * EventHub - Authentication Logic (Client-Side)
 * 
 * Manages user session using localStorage.
 */

const SESSION_KEY = 'eventhub_session';

const auth = {
    // Current User
    user: JSON.parse(localStorage.getItem(SESSION_KEY)),

    // Login
    login(email, password) {
        const user = db.findUserByEmail(email);
        if (user && user.password === password) { // Simple check, no hashing for client-side demo
            this.user = { id: user.id, name: user.name, email: user.email, role: user.role };
            localStorage.setItem(SESSION_KEY, JSON.stringify(this.user));
            return true;
        }
        return false;
    },

    // Register
    register(name, email, password) {
        try {
            const newUser = db.createUser({ name, email, password });
            this.login(email, password); // Auto login
            return { success: true };
        } catch (e) {
            return { success: false, message: e.message };
        }
    },

    // Logout
    logout() {
        localStorage.removeItem(SESSION_KEY);
        this.user = null;
        window.location.href = 'index.html';
    },

    // Check if logged in
    isLoggedIn() {
        return !!this.user;
    },

    // Check if admin
    isAdmin() {
        return this.user && this.user.role === 'admin';
    },

    // Enforce Login
    requireLogin() {
        if (!this.isLoggedIn()) {
            window.location.href = 'login.html';
            return false;
        }
        return true;
    },

    // Enforce Admin
    requireAdmin() {
        if (!this.isAdmin()) {
            window.location.href = 'index.html'; // Adjust relative path if needed based on current location
            return false;
        }
        return true;
    },

    // Get current user name
    getUserName() {
        return this.user ? this.user.name : 'Guest';
    }
};

// Update UI based on Auth State
document.addEventListener('DOMContentLoaded', () => {
    const navLinks = document.getElementById('navLinks');
    if (!navLinks) return;

    let html = '';
    const currentPath = window.location.pathname;
    const isRoot = !currentPath.includes('/admin/');
    const basePath = isRoot ? '' : '../';

    if (auth.isLoggedIn()) {
        html += `<li><a href="${basePath}index.html">Events</a></li>`;
        html += `<li><a href="${basePath}dashboard.html">My Bookings</a></li>`;

        if (auth.isAdmin()) {
            html += `<li><a href="${basePath}admin/index.html" class="nav-admin">Admin Panel</a></li>`;
        }

        html += `<li class="nav-user-info"><span class="nav-greeting">Hi, ${auth.getUserName()}</span></li>`;
        html += `<li><a href="#" onclick="auth.logout(); return false;" class="btn btn-outline btn-sm">Logout</a></li>`;
    } else {
        html += `<li><a href="${basePath}index.html">Events</a></li>`;
        html += `<li><a href="${basePath}login.html" class="btn btn-outline btn-sm">Login</a></li>`;
        html += `<li><a href="${basePath}register.html" class="btn btn-primary btn-sm">Register</a></li>`;
    }

    navLinks.innerHTML = html;
});
