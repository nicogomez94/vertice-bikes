# Sitios WordPress de Fardella y Sprint Coffee

| Tienda | Dominio | Carpeta en cPanel | Base de datos | Modo |
| --- | --- | --- | --- | --- |
| Mayorista Fardella | https://fardella.com.ar | `/home/fardellacom/public_html` | `fardellacom_wp731` | `wholesale` |
| Minorista Sprint Coffee | https://sprintcoffee.com.ar | `/home/fardellacom/sprintcoffee.com.ar` | `fardellacom_retail26` | `retail` |

Las instalaciones, bases de datos y sesiones son independientes. El tema fuente está en `wordpress/fardella-theme`. Para construir su variante minorista, ejecutar `python3 wordpress/build-retail-theme.py`: produce `wordpress/dist/sprint-coffee-theme`. El modo de cada instalación se fija mediante `FARDELLA_STORE_MODE` en su `wp-config.php`. Ese archivo y las credenciales no se versionan.

## Entrega y respaldo del 30 de diciembre de 2026

- Sprint Coffee se instaló desde el paquete Duplicator minorista, disponible en [Drive](https://drive.google.com/drive/folders/16qS4aKhhHdn_sHJa9Mo0EarM0D_qA-NE). Su archivo original tiene SHA-256 `d4af446d69959c2572cc02fd72b03873c1ee9dcbef67d64ae715bf86e26b0987`.
- La instalación previa de Sprint Coffee quedó en `/home/fardellacom/sprintcoffee-previous-20261230` y su base `fardellacom_wp946` se conservó sin modificaciones.
- Los archivos previos de ambos sitios se guardaron en `/home/fardellacom/wordpress-backups/` como `minorista-predeploy-20261230-1708.tar.gz` y `mayorista-predeploy-20261230-1708.tar.gz`.
- La versión minorista publicada también quedó respaldada en `minorista-live-20261230.tar.gz` (SHA-256 `26492a0ee93c8990b27bb38bf23513fa0308726b4e892718743a3553ac4405a2`) y en el SQL local `minorista-live-fardellacom_retail26.sql.gz`.
- Hay una copia local adicional de esos archivos y de los SQL en `~/Documents/Fardella-private-backups/2026-12-30/`, fuera de Git.
- Los datos de acceso al panel van en un documento restringido, nunca en este repositorio.

Para restaurar una versión anterior, primero identificar el dominio y su base de datos en la tabla; no mezclar archivos ni SQL de ambas tiendas. Restaurar los archivos del respaldo correspondiente y luego su base con la copia `.sql.gz` de la misma fecha.
