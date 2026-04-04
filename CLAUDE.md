# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Running the app

Requires PHP 8.0 and a MySQL server. Serve from the project root so that `index.php` acts as the front controller:

```bash
php -S localhost:8000
```

Set up the database first:

```bash
mysql -u root -p < db/facturasmart.sql
```

Database credentials are hardcoded in `config/conexion.php` (`root` / `mario` → `facturasmart`). Update that file to match your local MySQL setup.

## Architecture

This is a plain PHP MVC app with no framework and no autoloader.

- **`index.php`** — front controller. Parses `REQUEST_URI` manually and dispatches to `ClienteController`. Also initializes the session and CSRF token.
- **`config/conexion.php`** — creates a global `$conexion` (mysqli) used by the model via `global $conexion`.
- **`controllers/ClienteController.php`** — handles all routes. Renders views by `require`-ing them directly (variables set beforehand are visible inside the view).
- **`models/ClienteModel.php`** — procedural functions (not a class) for all DB operations. Uses `real_escape_string` for sanitization (no prepared statements).
- **`views/clientes/`** — PHP template files included by the controller.

## Routes

| Method | URI                | Action                                                             |
| ------ | ------------------ | ------------------------------------------------------------------ |
| GET    | `/`                | List clients + inline edit form                                    |
| GET    | `/crear`           | New client form                                                    |
| POST   | `/guardar`         | Insert client                                                      |
| GET    | `/editar/{id}`     | Edit form (renders `views/clientes/index.php` with `$cliente` set) |
| POST   | `/actualizar/{id}` | Update client                                                      |
| POST   | `/eliminar/{id}`   | Delete client                                                      |

## Database schema

Main table: `venta_catalogo_cliente`. All catalog/lookup tables are prefixed `venta_mh_*`:

- `venta_mh_tipo_documento`, `venta_mh_departamento`, `venta_mh_municipio` (linked to departamento via `fk_id_departamento`)
- `venta_mh_tipo_contribuyente`, `venta_mh_actividad_economica`, `venta_mh_pais`

`tipo_cliente` in `venta_catalogo_cliente` controls billing type: `1` = consumidor final, `2` = créditos fiscales, `3` = extranjeros, `4` = proveedores.

## CSRF protection

All POST routes validate `$_POST['_token']` against `$_SESSION['token']` (set in `index.php`). Every form must include a hidden `_token` field.
