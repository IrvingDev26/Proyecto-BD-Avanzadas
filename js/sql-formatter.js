//Formatea cadenas SQL crudas para visualización con colores.
export const formatearSentenciaSQL = (sqlRaw) => {
    if (!sqlRaw) return "";

    // Limpieza inicial
    let sqlLimpio = sqlRaw.replace(/\s+/g, ' ').trim();

    // Definición de diccionarios para colorear
    const PALABRAS_CLAVE = [
        "SELECT", "FROM", "WHERE", "GROUP BY", "ORDER BY", "LIMIT",
        "JOIN", "LEFT JOIN", "INNER JOIN", "ON", "AS", "HAVING",
        "WITH", "OVER", "PARTITION BY", "AND", "OR", "IS NULL", "DESC", "ASC", "UNION", "VALUES"
    ];

    const FUNCIONES_AGREGACION = [
        "COUNT", "SUM", "AVG", "MAX", "MIN", "RANK", "DENSE_RANK", "ROW_NUMBER", "DISTINCT"
    ];

    // Saltos de línea
    PALABRAS_CLAVE.forEach(keyword => {
        const regex = new RegExp(`\\b${keyword}\\b`, 'gi');
        sqlLimpio = sqlLimpio.replace(regex, `\n${keyword}`);
    });


    sqlLimpio = sqlLimpio.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");

    //Aplicar colores
    // Funciones en azul
    FUNCIONES_AGREGACION.forEach(fn => {
        sqlLimpio = sqlLimpio.replace(new RegExp(`\\b${fn}\\b`, 'gi'), `<span class="text-blue-400 font-bold">${fn}</span>`);
    });

    // Morado
    PALABRAS_CLAVE.forEach(kw => {
        sqlLimpio = sqlLimpio.replace(new RegExp(`\\b${kw}\\b`, 'gi'), `<span class="text-purple-400 font-bold">${kw}</span>`);
    });

    // Strings en amarillo
    sqlLimpio = sqlLimpio.replace(/'([^']*)'/g, '<span class="text-yellow-300">\'$1\'</span>');

    return sqlLimpio;
};