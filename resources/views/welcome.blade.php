<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuspiroShop - Panel de Control & Catálogo</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                        'primary-dark': '#4338ca',
                        secondary: '#06b6d4',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xl shadow-md">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-slate-900 leading-tight">SuspiroShop</h1>
                    <p class="text-xs text-slate-500">Tienda &bull; Panel Web MVC</p>
                </div>
            </div>

            <!-- API Status Badge & Action -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-200 rounded-full text-xs font-medium text-emerald-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    API: <code id="apiBaseUrl" class="font-mono text-emerald-800">/api/v1/productos</code>
                </div>

                <button onclick="fetchProductos()" title="Recargar datos" class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-slate-100 rounded-lg transition">
                    <i class="fa-solid fa-rotate text-sm"></i>
                </button>

                <button onclick="openCreateModal()" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm hover:shadow transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>Nuevo Producto</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">

        <!-- Métricas / Estadísticas del Inventario -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Tarjeta 1: Total de productos -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Productos</p>
                    <h3 id="statTotal" class="text-2xl font-bold text-slate-800 mt-1">0</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
            </div>

            <!-- Tarjeta 2: Valor del inventario -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Valor Inventario</p>
                    <h3 id="statValor" class="text-2xl font-bold text-slate-800 mt-1">$0.00</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-dollar-sign"></i>
                </div>
            </div>

            <!-- Tarjeta 3: Unidades en Stock -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Stock Total</p>
                    <h3 id="statStock" class="text-2xl font-bold text-slate-800 mt-1">0</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-warehouse"></i>
                </div>
            </div>

            <!-- Tarjeta 4: Stock Crítico / Bajo -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Stock Bajo (&lt; 10)</p>
                    <h3 id="statLowStock" class="text-2xl font-bold text-amber-600 mt-1">0</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
        </div>

        <!-- Filtros y Barra de Búsqueda -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm mb-6 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
            <!-- Barra de búsqueda -->
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" id="searchInput" oninput="filterProductos()" placeholder="Buscar por nombre o descripción..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm">
            </div>

            <div class="flex items-center gap-3">
                <!-- Selector de categorías -->
                <select id="categoryFilter" onchange="filterProductos()" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white text-slate-700">
                    <option value="">Todas las categorías</option>
                </select>

                <!-- Conmutador de vista (Cards vs Table) -->
                <div class="bg-slate-100 p-1 rounded-xl flex items-center gap-1 border border-slate-200">
                    <button id="btnViewGrid" onclick="setViewMode('grid')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-indigo-600 shadow-sm">
                        <i class="fa-solid fa-grid-2 mr-1"></i> Tarjetas
                    </button>
                    <button id="btnViewTable" onclick="setViewMode('table')" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800">
                        <i class="fa-solid fa-table-list mr-1"></i> Tabla
                    </button>
                </div>
            </div>
        </div>

        <!-- Vista Grid de Productos -->
        <div id="gridContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Se llena dinámicamente -->
        </div>

        <!-- Vista Tabla de Productos (Oculta por defecto) -->
        <div id="tableContainer" class="hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500">
                        <tr>
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Producto</th>
                            <th class="py-3 px-4">Categoría</th>
                            <th class="py-3 px-4">Precio</th>
                            <th class="py-3 px-4">Stock</th>
                            <th class="py-3 px-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody" class="divide-y divide-slate-100">
                        <!-- Se llena dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Estado de Carga -->
        <div id="loadingState" class="py-16 text-center">
            <div class="w-10 h-10 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
            <p class="text-sm text-slate-500 font-medium">Consultando API de Productos...</p>
        </div>

        <!-- Estado Vacío -->
        <div id="emptyState" class="hidden py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-base font-bold text-slate-800">No se encontraron productos</h3>
            <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">No hay registros que coincidan con tu búsqueda o catálogo.</p>
            <button onclick="openCreateModal()" class="mt-4 inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl">
                <i class="fa-solid fa-plus"></i> Crear Producto
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-400">
        <p>SuspiroShop API &bull; Arquitectura MVC con Eloquent ORM &bull; Desplegado en Oracle Cloud (OCI)</p>
    </footer>

    <!-- MODAL: Crear / Editar Producto -->
    <div id="productModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div id="modalIcon" class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <h3 id="modalTitle" class="text-lg font-bold text-slate-800">Nuevo Producto</h3>
                </div>
                <button onclick="closeProductModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Form -->
            <form id="productForm" onsubmit="handleFormSubmit(event)" class="p-6 space-y-4">
                <input type="hidden" id="productId">

                <!-- Nombre -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nombre del Producto *</label>
                    <input type="text" id="inputNombre" required placeholder="Ej: Laptop Gamer RTX 4060" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                </div>

                <!-- Categoría -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Categoría *</label>
                    <input type="text" id="inputCategoria" required placeholder="Ej: Computadoras, Audio, Accesorios..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                </div>

                <!-- Precio y Stock en 2 columnas -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Precio ($ MXN) *</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">$</span>
                            <input type="number" step="0.01" min="0" id="inputPrecio" required placeholder="0.00" class="w-full pl-8 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Stock (Unidades) *</label>
                        <input type="number" min="0" id="inputStock" required placeholder="0" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                    </div>
                </div>

                <!-- Descripción -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Descripción Detallada *</label>
                    <textarea id="inputDescripcion" rows="3" required placeholder="Detalles técnicos, procesador, garantía, especificaciones..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm resize-none"></textarea>
                </div>

                <!-- Botones de Acción -->
                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeProductModal()" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                        Cancelar
                    </button>
                    <button type="submit" id="btnSubmitForm" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md transition">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span id="btnSubmitText">Guardar Producto</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Confirmar Eliminación -->
    <div id="deleteModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-trash-can"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">¿Eliminar Producto?</h3>
            <p id="deleteMessage" class="text-sm text-slate-500 mt-2">Esta acción no se puede deshacer y borrará el registro de la base de datos.</p>
            
            <div class="mt-6 flex items-center justify-center gap-3">
                <button onclick="closeDeleteModal()" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                    Cancelar
                </button>
                <button onclick="confirmDelete()" id="btnConfirmDelete" class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold px-5 py-2 rounded-xl shadow-md transition">
                    Sí, Eliminar
                </button>
            </div>
        </div>
    </div>

    <!-- Contenedor Toast / Notificaciones -->
    <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2"></div>

    <!-- LÓGICA JAVASCRIPT: Consumo de la API REST -->
    <script>
        const API_URL = '/api/v1/productos';
        let allProductos = [];
        let currentViewMode = 'grid';
        let productToDeleteId = null;

        // Cargar productos al iniciar la página
        document.addEventListener('DOMContentLoaded', () => {
            fetchProductos();
        });

        // 1. OBTENER PRODUCTOS (GET /api/v1/productos)
        async function fetchProductos() {
            showLoading(true);
            try {
                const response = await fetch(API_URL);
                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    allProductos = data.data || [];
                    updateStats(allProductos);
                    populateCategories(allProductos);
                    renderProductos(allProductos);
                } else {
                    showToast('Error al consultar productos: ' + (data.message || 'Error desconocido'), 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('Error de conexión con la API REST', 'error');
            } finally {
                showLoading(false);
            }
        }

        // 2. RENDERIZAR PRODUCTOS (Grid y Tabla)
        function renderProductos(productos) {
            const grid = document.getElementById('gridContainer');
            const tbody = document.getElementById('tableBody');
            const emptyState = document.getElementById('emptyState');

            if (productos.length === 0) {
                grid.innerHTML = '';
                tbody.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');

            // Render Tarjetas (Grid)
            grid.innerHTML = productos.map(prod => `
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between group">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600">
                                ${prod.categoria}
                            </span>
                            <span class="text-xs font-mono font-medium ${prod.stock < 10 ? 'text-amber-600 bg-amber-50' : 'text-slate-500 bg-slate-100'} px-2 py-0.5 rounded-md">
                                Stock: ${prod.stock}
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-slate-800 group-hover:text-indigo-600 transition leading-snug">
                            ${prod.nombre}
                        </h4>
                        <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                            ${prod.descripcion}
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">Precio</span>
                            <span class="text-lg font-bold text-slate-900">$${parseFloat(prod.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 })}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button onclick="openEditModal(${prod.id})" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Editar">
                                <i class="fa-solid fa-pen-to-square text-sm"></i>
                            </button>
                            <button onclick="openDeleteModal(${prod.id}, '${prod.nombre.replace(/'/g, "\\'")}')" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Eliminar">
                                <i class="fa-solid fa-trash-can text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            // Render Tabla
            tbody.innerHTML = productos.map(prod => `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3 px-4 font-mono font-semibold text-slate-400 text-xs">#${prod.id}</td>
                    <td class="py-3 px-4">
                        <span class="font-semibold text-slate-800 block">${prod.nombre}</span>
                        <span class="text-xs text-slate-400 line-clamp-1">${prod.descripcion}</span>
                    </td>
                    <td class="py-3 px-4">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600">
                            ${prod.categoria}
                        </span>
                    </td>
                    <td class="py-3 px-4 font-bold text-slate-800">$${parseFloat(prod.precio).toLocaleString('es-MX', { minimumFractionDigits: 2 })}</td>
                    <td class="py-3 px-4">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold ${prod.stock < 10 ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-600'}">
                            ${prod.stock} unids.
                        </span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <button onclick="openEditModal(${prod.id})" class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Editar">
                            <i class="fa-solid fa-pen-to-square text-sm"></i>
                        </button>
                        <button onclick="openDeleteModal(${prod.id}, '${prod.nombre.replace(/'/g, "\\'")}')" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Eliminar">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // 3. ACTUALIZAR ESTADÍSTICAS
        function updateStats(productos) {
            const total = productos.length;
            const valorTotal = productos.reduce((sum, p) => sum + (parseFloat(p.precio) * parseInt(p.stock)), 0);
            const stockTotal = productos.reduce((sum, p) => sum + parseInt(p.stock), 0);
            const lowStock = productos.filter(p => parseInt(p.stock) < 10).length;

            document.getElementById('statTotal').innerText = total;
            document.getElementById('statValor').innerText = '$' + valorTotal.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('statStock').innerText = stockTotal.toLocaleString('es-MX');
            document.getElementById('statLowStock').innerText = lowStock;
        }

        // 4. LLENAR CATEGORÍAS
        function populateCategories(productos) {
            const categories = [...new Set(productos.map(p => p.categoria).filter(Boolean))];
            const select = document.getElementById('categoryFilter');
            const currentSelected = select.value;

            select.innerHTML = '<option value="">Todas las categorías</option>' + 
                categories.map(c => `<option value="${c}" ${c === currentSelected ? 'selected' : ''}>${c}</option>`).join('');
        }

        // 5. FILTRAR PRODUCTOS (Buscador y Categoría)
        function filterProductos() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const cat = document.getElementById('categoryFilter').value;

            const filtered = allProductos.filter(p => {
                const matchQuery = p.nombre.toLowerCase().includes(query) || p.descripcion.toLowerCase().includes(query);
                const matchCat = cat === '' || p.categoria === cat;
                return matchQuery && matchCat;
            });

            renderProductos(filtered);
        }

        // 6. CREAR O EDITAR PRODUCTO (POST o PUT)
        async function handleFormSubmit(event) {
            event.preventDefault();
            const id = document.getElementById('productId').value;
            const isEditing = Boolean(id);

            const payload = {
                nombre: document.getElementById('inputNombre').value.trim(),
                categoria: document.getElementById('inputCategoria').value.trim(),
                precio: parseFloat(document.getElementById('inputPrecio').value),
                stock: parseInt(document.getElementById('inputStock').value),
                descripcion: document.getElementById('inputDescripcion').value.trim()
            };

            const submitBtn = document.getElementById('btnSubmitForm');
            submitBtn.disabled = true;

            try {
                const url = isEditing ? `${API_URL}/${id}` : API_URL;
                const method = isEditing ? 'PUT' : 'POST';

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    showToast(isEditing ? '¡Producto actualizado correctamente!' : '¡Producto creado exitosamente!', 'success');
                    closeProductModal();
                    await fetchProductos();
                } else {
                    showToast(data.message || 'Error al procesar la solicitud', 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('Error de conexión con el servidor', 'error');
            } finally {
                submitBtn.disabled = false;
            }
        }

        // 7. ELIMINAR PRODUCTO (DELETE /api/v1/productos/:id)
        function openDeleteModal(id, nombre) {
            productToDeleteId = id;
            document.getElementById('deleteMessage').innerText = `¿Estás seguro de eliminar "${nombre}"? Esta operación usará el ORM para removerlo de la base de datos.`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            productToDeleteId = null;
            document.getElementById('deleteModal').classList.add('hidden');
        }

        async function confirmDelete() {
            if (!productToDeleteId) return;

            const btn = document.getElementById('btnConfirmDelete');
            btn.disabled = true;

            try {
                const response = await fetch(`${API_URL}/${productToDeleteId}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    showToast('¡Producto eliminado exitosamente!', 'success');
                    closeDeleteModal();
                    await fetchProductos();
                } else {
                    showToast(data.message || 'Error al eliminar el producto', 'error');
                }
            } catch (error) {
                console.error(error);
                showToast('Error de conexión al eliminar', 'error');
            } finally {
                btn.disabled = false;
            }
        }

        // 8. MODALES APERTURA Y CIERRE
        function openCreateModal() {
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('modalTitle').innerText = 'Nuevo Producto';
            document.getElementById('btnSubmitText').innerText = 'Guardar Producto';
            document.getElementById('modalIcon').innerHTML = '<i class="fa-solid fa-plus"></i>';
            document.getElementById('productModal').classList.remove('hidden');
        }

        function openEditModal(id) {
            const prod = allProductos.find(p => p.id === id);
            if (!prod) return;

            document.getElementById('productId').value = prod.id;
            document.getElementById('inputNombre').value = prod.nombre;
            document.getElementById('inputCategoria').value = prod.categoria;
            document.getElementById('inputPrecio').value = prod.precio;
            document.getElementById('inputStock').value = prod.stock;
            document.getElementById('inputDescripcion').value = prod.descripcion;

            document.getElementById('modalTitle').innerText = 'Editar Producto #' + prod.id;
            document.getElementById('btnSubmitText').innerText = 'Actualizar Cambios';
            document.getElementById('modalIcon').innerHTML = '<i class="fa-solid fa-pen-to-square"></i>';
            document.getElementById('productModal').classList.remove('hidden');
        }

        function closeProductModal() {
            document.getElementById('productModal').classList.add('hidden');
        }

        // 9. CONMUTADOR DE VISTAS (Grid vs Tabla)
        function setViewMode(mode) {
            currentViewMode = mode;
            const grid = document.getElementById('gridContainer');
            const table = document.getElementById('tableContainer');
            const btnGrid = document.getElementById('btnViewGrid');
            const btnTable = document.getElementById('btnViewTable');

            if (mode === 'grid') {
                grid.classList.remove('hidden');
                table.classList.add('hidden');
                btnGrid.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-indigo-600 shadow-sm';
                btnTable.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800';
            } else {
                grid.classList.add('hidden');
                table.classList.remove('hidden');
                btnTable.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-indigo-600 shadow-sm';
                btnGrid.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800';
            }
        }

        function showLoading(show) {
            const loader = document.getElementById('loadingState');
            if (show) loader.classList.remove('hidden');
            else loader.classList.add('hidden');
        }

        // 10. NOTIFICACIONES TOAST
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');

            const bgClass = type === 'success' ? 'bg-slate-900 text-white' : 'bg-rose-600 text-white';
            const icon = type === 'success' ? 'fa-circle-check text-emerald-400' : 'fa-circle-xmark text-white';

            toast.className = `flex items-center gap-3 px-4 py-3 rounded-2xl shadow-xl text-sm font-medium ${bgClass} transition-all duration-300 transform translate-y-2 opacity-0`;
            toast.innerHTML = `<i class="fa-solid ${icon}"></i><span>${message}</span>`;

            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }
    </script>
</body>
</html>
