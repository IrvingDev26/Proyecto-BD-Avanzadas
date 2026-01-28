import { formatearSentenciaSQL } from './sql-formatter.js';

// Cacheamos los elementos del DOM para no buscarlos a cada rato
const ui = {
    modal: document.getElementById('modalResultados'),
    titulo: document.getElementById('modalTitulo'),
    codigoSql: document.getElementById('modalSql'),
    tablaContenedor: document.getElementById('contenedorTabla'),
    btnCopiar: document.getElementById('btnCopiar')
};

/**
 * Función principal para pedir los reportes al backend
 * @param {number} idReq - El número del requerimiento (1, 2, 3...)
 * @param {string} titulo - El título para mostrar en el modal
 */
const consultarRequerimiento = async (idReq, titulo) => {
    // Preparar la UI
    ui.titulo.innerText = titulo;
    ui.modal.classList.remove('hidden');

    // Loader
    ui.codigoSql.innerHTML = '<span class="text-slate-500">Conectando...</span>';
    ui.tablaContenedor.innerHTML = `
        <div class="p-10 flex flex-col justify-center items-center space-y-4">
            <div class="loader"></div>
            <span class="text-slate-400 text-sm animate-pulse">Procesando consulta...</span>
        </div>`;

    try {
        // Llamada al backend
        const response = await fetch(`requerimientos.php?req=${idReq}`);

        if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);

        const payload = await response.json();

        if (payload.status === 'error') throw new Error(payload.msg);

        // Usamos la función importada para formatear el SQL
        ui.codigoSql.innerHTML = formatearSentenciaSQL(payload.sql);

        // Renderizamos la tabla
        renderizarTablaDatos(payload.data);

    } catch (err) {
        console.error("Error:", err);
        ui.codigoSql.innerText = "Error";
        ui.tablaContenedor.innerHTML = `<div class="p-4 text-red-400 border border-red-900/50 rounded bg-red-900/20">Excepción: ${err.message}</div>`;
    }
};

// Función para pintar la tabla
const renderizarTablaDatos = (dataset) => {
    if (!dataset || dataset.length === 0) {
        ui.tablaContenedor.innerHTML = `
            <div class="p-8 text-center border border-dashed border-slate-700 rounded-lg">
                <p class="text-slate-400">Sin resultados.</p>
            </div>`;
        return;
    }

    const headers = Object.keys(dataset[0]);

    let html = `
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="bg-slate-800 uppercase font-semibold text-xs text-slate-400 sticky top-0">
                <tr>
                    ${headers.map(col => `<th class="px-6 py-4 whitespace-nowrap border-b border-slate-700 shadow-sm text-left">${col.replace(/([A-Z])/g, ' $1').trim()}</th>`).join('')}
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
    `;

    html += dataset.map((fila, idx) => {
        const bgRow = idx % 2 === 0 ? 'bg-transparent' : 'bg-slate-800/30';

        const celdas = headers.map(col => {
            let valor = fila[col];
            // Detectar moneda automáticamente
            const esMoneda = !isNaN(valor) && parseFloat(valor) > 0 &&
                /venta|total|precio|ingreso/i.test(col);

            if (esMoneda) {
                valor = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(valor);
                return `<td class="px-6 py-4 whitespace-nowrap font-mono text-green-400 text-left">${valor}</td>`;
            }

            const estilo = !isNaN(valor) ? 'font-mono text-blue-300' : 'text-slate-300';
            return `<td class="px-6 py-4 whitespace-nowrap text-left ${estilo}">${valor}</td>`;
        }).join('');

        return `<tr class="${bgRow} hover:bg-slate-700/50 transition duration-150">${celdas}</tr>`;
    }).join('');

    html += '</tbody></table></div>';
    ui.tablaContenedor.innerHTML = html;
};

// Utilidades del Modal
const copiarAlPortapapeles = () => {
    const codigo = ui.codigoSql.innerText;

    // Usamos la API del portapapeles
    navigator.clipboard.writeText(codigo).then(() => {
        // Guardamos el HTML original del botón para restaurarlo luego
        const htmlOriginal = ui.btnCopiar.innerHTML;

        // Feedback visual (Check verde)
        ui.btnCopiar.innerHTML = '<i class="fas fa-check text-green-400"></i> <span class="text-green-400">¡Copiado!</span>';
        ui.btnCopiar.classList.add('border-green-500/50');

        // Restaurar botón después de 2 segundos
        setTimeout(() => {
            ui.btnCopiar.innerHTML = htmlOriginal;
            ui.btnCopiar.classList.remove('border-green-500/50');
        }, 2000);
    }).catch(err => {
        console.error('Error al copiar:', err);
    });
};

const cerrarModal = () => ui.modal.classList.add('hidden');


window.consultarRequerimiento = consultarRequerimiento;
window.copiarAlPortapapeles = copiarAlPortapapeles;
window.cerrarModal = cerrarModal;

// Escuchar tecla Escape
document.addEventListener('keydown', (e) => { if (e.key === "Escape") cerrarModal(); });