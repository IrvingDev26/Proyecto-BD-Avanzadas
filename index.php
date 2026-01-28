<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto 1 | BD Avanzadas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Configuración rápida de colores personalizados
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blue: { 400: '#fb923c', 500: '#f97316', 600: '#ea580c' }, // Naranja (tu color principal)
                        indigo: { 400: '#a78bfa', 500: '#8b5cf6', 600: '#7c3aed' } // Violeta
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="min-h-screen flex flex-col bg-slate-900">

<nav class="border-b border-slate-700 bg-slate-900/80 sticky top-0 z-40 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="bg-blue-600/20 p-2 rounded-lg border border-blue-500/30">
                <i class="fas fa-database text-blue-500 text-xl"></i>
            </div>
            <span class="font-bold text-lg text-white tracking-wide">Consultas SQL</span>
        </div>
        <div class="text-sm text-slate-400 font-medium">
            Irving de Jesús Dávila Torres
        </div>
    </div>
</nav>

<main class="flex-grow p-6">
    <div class="max-w-7xl mx-auto">
        <header class="mb-10 text-center space-y-2">
            <h1 class="text-4xl font-extrabold text-white">Panel de Resultados</h1>
            <p class="text-slate-400 max-w-xl mx-auto">
                Interfaz de visualización para consultas avanzadas (Proyecto Base de Datos).
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <article onclick="consultarRequerimiento(1, 'Top 5 Clientes')" class="glass-card p-6 rounded-xl cursor-pointer group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-users fa-5x text-white"></i>
                </div>
                <div class="flex justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-lg bg-blue-500/20 text-blue-400 group-hover:bg-blue-600 group-hover:text-white transition shadow-lg shadow-blue-500/10">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                    <span class="text-xs font-mono bg-slate-800 border border-slate-700 px-2 py-1 rounded text-slate-400">REQ-01</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Top 5 Clientes</h3>
                <p class="text-sm text-slate-400">Clientes con mayores ingresos generados.</p>
            </article>

            <article onclick="consultarRequerimiento(2, 'Ventas por Región')" class="glass-card p-6 rounded-xl cursor-pointer group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-map-marked-alt fa-5x text-white"></i>
                </div>
                <div class="flex justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-lg bg-green-500/20 text-green-400 group-hover:bg-green-600 group-hover:text-white transition shadow-lg shadow-green-500/10">
                        <i class="fas fa-map-marked-alt fa-lg"></i>
                    </div>
                    <span class="text-xs font-mono bg-slate-800 border border-slate-700 px-2 py-1 rounded text-slate-400">REQ-02</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Ventas por Región</h3>
                <p class="text-sm text-slate-400">Desempeño geográfico de las ventas.</p>
            </article>

            <article onclick="consultarRequerimiento(3, 'Productos Sin Venta')" class="glass-card p-6 rounded-xl cursor-pointer group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-box-open fa-5x text-white"></i>
                </div>
                <div class="flex justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-lg bg-red-500/20 text-red-400 group-hover:bg-red-600 group-hover:text-white transition shadow-lg shadow-red-500/10">
                        <i class="fas fa-box-open fa-lg"></i>
                    </div>
                    <span class="text-xs font-mono bg-slate-800 border border-slate-700 px-2 py-1 rounded text-slate-400">REQ-03</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Productos Inactivos</h3>
                <p class="text-sm text-slate-400">Productos sin movimiento.</p>
            </article>

            <article onclick="consultarRequerimiento(4, 'Ranking de Vendedores')" class="glass-card p-6 rounded-xl cursor-pointer group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-trophy fa-5x text-white"></i>
                </div>
                <div class="flex justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-lg bg-yellow-500/20 text-yellow-400 group-hover:bg-yellow-600 group-hover:text-white transition shadow-lg shadow-yellow-500/10">
                        <i class="fas fa-trophy fa-lg"></i>
                    </div>
                    <span class="text-xs font-mono bg-slate-800 border border-slate-700 px-2 py-1 rounded text-slate-400">REQ-04</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Ranking de Vendedores</h3>
                <p class="text-sm text-slate-400">Clasificación por desempeño (Window Functions).</p>
            </article>

            <article onclick="consultarRequerimiento(5, 'Clientes y Pedidos')" class="glass-card p-6 rounded-xl cursor-pointer group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-address-book fa-5x text-white"></i>
                </div>
                <div class="flex justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-lg bg-purple-500/20 text-purple-400 group-hover:bg-purple-600 group-hover:text-white transition shadow-lg shadow-purple-500/10">
                        <i class="fas fa-address-book fa-lg"></i>
                    </div>
                    <span class="text-xs font-mono bg-slate-800 border border-slate-700 px-2 py-1 rounded text-slate-400">REQ-05</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Clientes y sus Pedidos</h3>
                <p class="text-sm text-slate-400">Listado general (incluye clientes sin compras).</p>
            </article>

            <article onclick="consultarRequerimiento(6, 'Líderes de Categoría')" class="glass-card p-6 rounded-xl cursor-pointer group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-tags fa-5x text-white"></i>
                </div>
                <div class="flex justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-lg bg-indigo-500/20 text-indigo-400 group-hover:bg-indigo-600 group-hover:text-white transition shadow-lg shadow-indigo-500/10">
                        <i class="fas fa-tags fa-lg"></i>
                    </div>
                    <span class="text-xs font-mono bg-slate-800 border border-slate-700 px-2 py-1 rounded text-slate-400">REQ-06</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Líderes de Categoría</h3>
                <p class="text-sm text-slate-400">Producto más vendido por categoría.</p>
            </article>

            <article onclick="consultarRequerimiento(7, 'Clientes VIP')" class="glass-card p-6 rounded-xl cursor-pointer group relative overflow-hidden md:col-span-2 lg:col-span-1">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-crown fa-5x text-white"></i>
                </div>
                <div class="flex justify-between mb-4 relative z-10">
                    <div class="p-3 rounded-lg bg-pink-500/20 text-pink-400 group-hover:bg-pink-600 group-hover:text-white transition shadow-lg shadow-pink-500/10">
                        <i class="fas fa-crown fa-lg"></i>
                    </div>
                    <span class="text-xs font-mono bg-slate-800 border border-slate-700 px-2 py-1 rounded text-slate-400">REQ-07</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Clientes VIP</h3>
                <p class="text-sm text-slate-400">Ventas superiores al promedio global.</p>
            </article>

        </div>
    </div>
</main>

<div id="modalResultados" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="cerrarModal()"></div>
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full max-w-5xl px-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh] animate-fade-in-up">

            <div class="p-6 border-b border-slate-800 flex justify-between items-center bg-slate-900">
                <div class="flex items-center gap-3">
                    <div class="h-8 w-1 bg-blue-500 rounded-full"></div>
                    <h2 id="modalTitulo" class="text-xl font-bold text-white tracking-tight">Resultados</h2>
                </div>
                <button onclick="cerrarModal()" class="text-slate-400 hover:text-white hover:bg-slate-800 p-2 rounded-full transition duration-200">
                    <i class="fas fa-times fa-lg"></i>
                </button>
            </div>

            <div class="p-8 overflow-y-auto">
                <div class="mb-8">
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fas fa-code text-blue-500"></i>
                        <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider">Consulta Ejecutada</h4>
                    </div>
                    <div class="relative group">
                        <button onclick="copiarAlPortapapeles()" id="btnCopiar" class="absolute top-3 right-3 bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white border border-slate-700 px-3 py-1.5 rounded-lg text-xs font-mono transition-all flex items-center gap-2 shadow-lg">
                            <i class="fas fa-copy"></i>
                            <span>Copiar</span>
                        </button>
                        <div class="bg-slate-950 p-6 rounded-xl border border-slate-800 shadow-inner overflow-x-auto">
                            <code id="modalSql" class="text-sm font-mono text-slate-300 block min-w-max whitespace-pre-wrap leading-relaxed">...</code>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fas fa-table text-blue-500"></i>
                        <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider">Dataset Resultante</h4>
                    </div>
                    <div id="contenedorTabla" class="rounded-xl border border-slate-700 bg-slate-900 overflow-hidden shadow-sm min-h-[100px]">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module" src="js/app.js"></script>
</body>
</html>