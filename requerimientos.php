<?php
// Backend simple para despachar las consultas del proyecto

require 'db.php';

header('Content-Type: application/json; charset=utf-8');

// Obtener el ID del requerimiento (si no viene, asumimos 0)
$req = isset($_GET['req']) ? (int)$_GET['req'] : 0;

try {

    $misQueries = [

        // REQ-01: Top 5 Clientes (Ingresos)
        1 => [
            "titulo" => "Top 5 Clientes por Ventas",
            "sql"    => "SELECT c.ClienteID, c.NombreCliente, c.Ciudad, c.Region, 
                         COUNT(p.PedidoID) as TotalPedidos,
                         SUM(dp.Cantidad * dp.PrecioVenta) as VentasTotales
                         FROM Clientes c
                         INNER JOIN Pedidos p ON c.ClienteID = p.ClienteID
                         INNER JOIN DetallesPedido dp ON p.PedidoID = dp.PedidoID
                         GROUP BY c.ClienteID, c.NombreCliente, c.Ciudad, c.Region
                         ORDER BY VentasTotales DESC LIMIT 5"
        ],

        // REQ-02: Ventas por Región (Geográfico)
        2 => [
            "titulo" => "Desempeño de Ventas por Región",
            "sql"    => "SELECT c.Region,
                         COUNT(DISTINCT c.ClienteID) as ClientesUnicos,
                         COUNT(DISTINCT p.PedidoID) as TotalPedidos,
                         SUM(dp.Cantidad * dp.PrecioVenta) as VentasTotales
                         FROM Clientes c
                         INNER JOIN Pedidos p ON c.ClienteID = p.ClienteID
                         INNER JOIN DetallesPedido dp ON p.PedidoID = dp.PedidoID
                         GROUP BY c.Region
                         ORDER BY VentasTotales DESC"
        ],

        // REQ-03: Productos Sin Ventas (Left Join para encontrar nulos)
        3 => [
            "titulo" => "Productos Inactivos (Sin Ventas)",
            "sql"    => "SELECT p.ProductoID, p.NombreProducto, p.Categoria, 
                         p.PrecioUnitario, p.Stock, p.Proveedor
                         FROM Productos p
                         LEFT JOIN DetallesPedido dp ON p.ProductoID = dp.ProductoID
                         WHERE dp.DetalleID IS NULL"
        ],

        // REQ-04: Ranking Vendedores (Uso de Window Functions & CTE)
        4 => [
            "titulo" => "Ranking de Vendedores",
            "sql"    => "WITH VentasVendedor AS (
                         SELECT v.VendedorID, v.NombreVendedor, v.Region, v.Comision,
                         COUNT(DISTINCT p.PedidoID) as TotalPedidos,
                         SUM(dp.Cantidad * dp.PrecioVenta) as VentasTotales
                         FROM Vendedores v
                         INNER JOIN Pedidos p ON v.VendedorID = p.VendedorID
                         INNER JOIN DetallesPedido dp ON p.PedidoID = dp.PedidoID
                         GROUP BY v.VendedorID, v.NombreVendedor, v.Region, v.Comision
                         )
                         SELECT VendedorID, NombreVendedor, Region, TotalPedidos,
                         VentasTotales,
                         ROW_NUMBER() OVER (ORDER BY VentasTotales DESC) as NumeroFila,
                         RANK() OVER (ORDER BY VentasTotales DESC) as Ranking,
                         DENSE_RANK() OVER (ORDER BY VentasTotales DESC) as RankingDenso,
                         (VentasTotales * (Comision / 100)) as ComisionGanada
                         FROM VentasVendedor"
        ],

        // REQ-05: Clientes y Pedidos (Left Join General)
        5 => [
            "titulo" => "Historial General de Clientes",
            "sql"    => "SELECT c.ClienteID, c.NombreCliente, c.Region, c.FechaRegistro,
                         COUNT(p.PedidoID) as TotalPedidos
                         FROM Clientes c
                         LEFT JOIN Pedidos p ON c.ClienteID = p.ClienteID
                         GROUP BY c.ClienteID, c.NombreCliente, c.Region, c.FechaRegistro
                         ORDER BY TotalPedidos DESC"
        ],

        // REQ-06: Líderes por Categoría (Window Functions con Partition By)
        6 => [
            "titulo" => "Productos Líderes por Categoría",
            "sql"    => "WITH VentasProducto AS (
                         SELECT p.ProductoID, p.NombreProducto, p.Categoria,
                         SUM(dp.Cantidad) AS UnidadesVendidas,
                         SUM(dp.Cantidad * dp.PrecioVenta) AS IngresosTotales
                         FROM Productos p
                         INNER JOIN DetallesPedido dp ON p.ProductoID = dp.ProductoID
                         GROUP BY p.ProductoID, p.NombreProducto, p.Categoria
                         )
                         SELECT ProductoID, NombreProducto, Categoria, UnidadesVendidas,
                         IngresosTotales,
                         DENSE_RANK() OVER (PARTITION BY Categoria ORDER BY UnidadesVendidas DESC) AS RankingEnCategoria
                         FROM VentasProducto"
        ],

        // REQ-07: Clientes VIP (Subqueries complejas en HAVING)
        7 => [
            "titulo" => "Clientes VIP (Superiores al Promedio)",
            "sql"    => "SELECT c.ClienteID, c.NombreCliente, c.Region,
                         SUM(dp.Cantidad * dp.PrecioVenta) as VentasTotales
                         FROM Clientes c
                         INNER JOIN Pedidos p ON c.ClienteID = p.ClienteID
                         INNER JOIN DetallesPedido dp ON p.PedidoID = dp.PedidoID
                         GROUP BY c.ClienteID, c.NombreCliente, c.Region
                         HAVING VentasTotales > (
                         SELECT AVG(SumaVentas) FROM (
                         SELECT SUM(d.Cantidad * d.PrecioVenta) as SumaVentas
                         FROM Pedidos pe
                         INNER JOIN DetallesPedido d ON pe.PedidoID = d.PedidoID
                         GROUP BY pe.ClienteID
                         ) as Promedios
                         )"
        ]
    ];

    // Validación: Si piden un REQ que no tengo, lanzo error controlado
    if (!array_key_exists($req, $misQueries)) {
        throw new Exception("Requerimiento no válido o no implementado.");
    }

    $consultaActual = $misQueries[$req];
    $sql = $consultaActual['sql'];

    // Ejecución de la consulta
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $dataset = $stmt->fetchAll();

    // Respuesta JSON estandarizada
    echo json_encode([
        "status" => "success",
        "info"   => $consultaActual['titulo'],
        "sql"    => $sql,
        "data"   => $dataset
    ]);

} catch (Exception $e) {
    // Manejo de errores 500
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "msg"    => $e->getMessage()
    ]);
}
?>