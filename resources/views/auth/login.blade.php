@extends('layouts.app')
@section('title', 'Login - Encurtador de URL')

@section('content')
<div class="flex items-center justify-center min-h-screen px-4 bg-gradient-to-br from-blue-50 via-white to-indigo-100">
    <div class="bg-white p-8 sm:p-10 rounded-xl shadow-xl border border-gray-100 w-full max-w-sm">
        <div class="flex justify-center mb-4">
            <div class="bg-blue-100 text-blue-600 rounded-full p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 010 5.656l-3 3a4 4 0 01-5.656-5.656l1.5-1.5M10.172 13.828a4 4 0 010-5.656l3-3a4 4 0 015.656 5.656l-1.5 1.5" />
                </svg>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-center text-gray-800">Encurtador de URL</h1>
        <p class="text-sm text-gray-500 text-center mt-1 mb-6">Entre para gerenciar suas URLs encurtadas</p>

        <div id="error-message" class="hidden bg-red-100 text-red-700 text-sm p-3 rounded-lg mb-4"></div>

        <form id="login-form" class="space-y-5">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                <input type="email" id="email" name="email" required
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                <input type="password" id="password" name="password" required
                       class="w-full border border-gray-300 rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" id="login-btn"
                    class="w-full bg-blue-600 text-white py-2.5 rounded-lg shadow-sm hover:bg-blue-700 transition disabled:opacity-50">
                Entrar
            </button>
        </form>
    </div>
</div>

<script>
    const form = document.getElementById('login-form');
    const errorBox = document.getElementById('error-message');
    const loginBtn = document.getElementById('login-btn');
    const apiUrl = document.querySelector('meta[name="app-url"]').content;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');
        loginBtn.disabled = true;
        loginBtn.textContent = 'Entrando...';

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const response = await fetch(`${apiUrl}/api/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ email, password }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Falha ao realizar login.');
            }

            // guarda o token pra usar nas próximas requisições
            localStorage.setItem('access_token', data.access_token);
            localStorage.setItem('token_expires_in', Date.now() + (data.expires_in * 1000));

            window.location.href = '/shortenerList';
        } catch (err) {
            errorBox.textContent = err.message;
            errorBox.classList.remove('hidden');
        } finally {
            loginBtn.disabled = false;
            loginBtn.textContent = 'Entrar';
        }
    });
</script>
@endsection
