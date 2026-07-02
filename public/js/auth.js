function getToken() {
    return localStorage.getItem('access_token');
}

function isAuthenticated() {
    const token = getToken();
    const expiresAt = localStorage.getItem('token_expires_in');
    if (!token || !expiresAt) return false;
    return Date.now() < parseInt(expiresAt);
}

function requireAuth() {
    if (!isAuthenticated()) {
        window.location.href = '/login';
    }
}

function logout() {
    localStorage.removeItem('access_token');
    localStorage.removeItem('token_expires_in');
    window.location.href = '/login';
}

async function apiFetch(path, options = {}) {
    const apiUrl = document.querySelector('meta[name="app-url"]').content;
    const token = getToken();

    const response = await fetch(`${apiUrl}${path}`, {
        ...options,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`,
            ...(options.headers || {}),
        },
    });

    if (response.status === 401) {
        logout();
        throw new Error('Sessão expirada. Faça login novamente.');
    }

    return response;
}
