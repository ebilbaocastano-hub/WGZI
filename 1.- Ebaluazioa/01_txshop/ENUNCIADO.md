# Ariketa · TxShop Txurdinaga online denda kalkulagailua

Crear una calculadora de factura para la tienda online TxShop Txurdinaga.

## Constantes solicitadas

| Constante | Valor |
| --- | --- |
| `DENDA_IZENA` | `TxShop Txurdinaga` |
| `BEZ_EHUNEKOA` | `21` |
| `GARRAIO_PREZIOA` | `5.99` |
| `DOAN_GARRAIO_MUGA` | `50` |

## Productos

| Nombre | Precio unitario | Cantidad |
| --- | --- | --- |
| Ordenagailu sagua | 25,50 € | 2 |
| Teklatua | 45,00 € | 1 |
| Pantaila kablea | 15,75 € | 3 |

Calcular el importe de cada línea, subtotal, IVA, transporte y total. El transporte es gratis si el subtotal es **mayor que 50 €**; en caso contrario cuesta 5,99 €.

Calcular también el número total de unidades, el producto más caro por precio unitario y la media de los precios de los productos.

La página HTML debe incluir nombre de tienda, fecha actual, tabla de productos, resumen y estadísticas. Aplicar CSS básico y destacar el total. Utilizar `number_format` al presentar importes y `max` para encontrar el precio más alto.
