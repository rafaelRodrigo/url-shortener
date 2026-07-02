@extends('layouts.app')

@section('title', 'Minhas URLs - Encurtador')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Minhas URLs</h1>
        <button onclick="logout()" class="text-sm text-red-600 hover:underline">Sair</button>
    </div>

    <!-- Formulário de criação -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div id="form-error" class="hidden bg-red-100 text-red-700 text-sm p-3 rounded mb-4"></div>
        <form id="create-form" class="flex gap-2">
            <input type="url" id="original_url" placeholder="https://meusite.com/produto/123" required
                   class="flex-1 border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" id="create-btn"
                    class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition disabled:opacity-50">
                Encurtar
            </button>
        </form>
    </div>

    <!-- Busca -->
    <div class="mb-4">
        <input type="text" id="search-input" placeholder="Buscar por URL ou código..."
               class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- Tabela -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">URL Original</th>
                <th class="px-4 py-3">URL Curta</th>
                <th class="px-4 py-3">Cliques</th>
                <th class="px-4 py-3">Criada em</th>
                <th class="px-4 py-3 text-right">Ações</th>
            </tr>
            </thead>
            <tbody id="urls-table-body" class="divide-y divide-gray-100">
            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Carregando...</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Paginação -->
    <div id="pagination" class="flex justify-center gap-2 mt-6"></div>
</div>

<!-- Modal de edição -->
<div id="edit-modal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-lg font-bold mb-4">Editar URL</h2>
        <div id="edit-error" class="hidden bg-red-100 text-red-700 text-sm p-3 rounded mb-4"></div>
        <form id="edit-form">
            <input type="hidden" id="edit-id">
            <label class="block text-sm font-medium text-gray-700 mb-1">URL Original</label>
            <input type="url" id="edit-original-url" required
                   class="w-full border border-gray-300 rounded-md p-2 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 rounded-md border border-gray-300 hover:bg-gray-50">Cancelar</button>
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">Salvar</button>
            </div>
        </form>
    </div>
</div>

<script src="/js/auth.js"></script>
<script>
    requireAuth();

    let currentPage = 1;
    let searchTerm = '';
    let searchTimeout = null;

    async function loadUrls(page = 1) {
        currentPage = page;
        const tbody = document.getElementById('urls-table-body');
        tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Carregando...</td></tr>`;

        try {
            const params = new URLSearchParams({ page });
            if (searchTerm) params.append('search', searchTerm);

            const response = await apiFetch(`/api/urls?${params.toString()}`);
            const data = await response.json();

            renderTable(data.data);
            renderPagination(data.meta);
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-6 text-center text-red-500">${err.message}</td></tr>`;
        }
    }

    function renderTable(urls) {
        const tbody = document.getElementById('urls-table-body');

        if (urls.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Nenhuma URL cadastrada.</td></tr>`;
            return;
        }

        tbody.innerHTML = urls.map(url => `
            <tr>
                <td class="px-4 py-3">${url.id}</td>
                <td class="px-4 py-3 max-w-xs truncate" title="${url.original_url}">${url.original_url}</td>
                <td class="px-4 py-3">
                    <a href="${url.short_url}" target="_blank" class="text-blue-600 hover:underline">${url.short_url}</a>
                    <button onclick="copyToClipboard('${url.short_url}')" class="ml-2 text-gray-400 hover:text-gray-700" title="Copiar">📋</button>
                </td>
                <td class="px-4 py-3">${url.clicks}</td>
                <td class="px-4 py-3">${url.created_at}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <button onclick='openEditModal(${JSON.stringify(url)})' class="text-blue-600 hover:underline text-xs">Editar</button>
                    <button onclick="deleteUrl(${url.id})" class="text-red-600 hover:underline text-xs">Excluir</button>
                </td>
            </tr>
        `).join('');
    }

    function renderPagination(meta) {
        const container = document.getElementById('pagination');
        if (!meta || meta.last_page <= 1) {
            container.innerHTML = '';
            return;
        }

        let buttons = '';
        for (let i = 1; i <= meta.last_page; i++) {
            buttons += `<button onclick="loadUrls(${i})"
                class="px-3 py-1 rounded ${i === meta.current_page ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300'}">
                ${i}
            </button>`;
        }
        container.innerHTML = buttons;
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text);
    }

    // Criar
    document.getElementById('create-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('create-btn');
        const errorBox = document.getElementById('form-error');
        errorBox.classList.add('hidden');
        btn.disabled = true;
        btn.textContent = 'Encurtando...';

        try {
            const response = await apiFetch('/api/urls', {
                method: 'POST',
                body: JSON.stringify({
                    original_url: document.getElementById('original_url').value,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || Object.values(data.errors || {}).flat().join(' '));
            }

            document.getElementById('original_url').value = '';
            loadUrls(1);
        } catch (err) {
            errorBox.textContent = err.message;
            errorBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Encurtar';
        }
    });

    // Buscar (com debounce)
    document.getElementById('search-input').addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchTerm = e.target.value;
            loadUrls(1);
        }, 400);
    });

    // Editar
    function openEditModal(url) {
        document.getElementById('edit-id').value = url.id;
        document.getElementById('edit-original-url').value = url.original_url;
        document.getElementById('edit-error').classList.add('hidden');
        document.getElementById('edit-modal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }

    document.getElementById('edit-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('edit-id').value;
        const errorBox = document.getElementById('edit-error');

        try {
            const response = await apiFetch(`/api/urls/${id}`, {
                method: 'PUT',
                body: JSON.stringify({
                    original_url: document.getElementById('edit-original-url').value,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || Object.values(data.errors || {}).flat().join(' '));
            }

            closeEditModal();
            loadUrls(currentPage);
        } catch (err) {
            errorBox.textContent = err.message;
            errorBox.classList.remove('hidden');
        }
    });

    // Excluir
    async function deleteUrl(id) {
        if (!confirm('Tem certeza que deseja excluir esta URL?')) return;

        try {
            const response = await apiFetch(`/api/urls/${id}`, { method: 'DELETE' });
            if (!response.ok) throw new Error('Erro ao excluir.');
            loadUrls(currentPage);
        } catch (err) {
            alert(err.message);
        }
    }

    loadUrls();
</script>
@endsection
