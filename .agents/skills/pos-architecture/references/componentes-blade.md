# Componentes Blade: catálogo real y cuándo usar cada uno

> Fuente de verdad: `resources/views/components/*.blade.php` (se usan como `<x-nombre>`). Antes de crear marcado nuevo, revisa si ya existe el componente.

## 1. Catálogo POS (14 componentes activos y sus props reales)

> Existen además 13 componentes Breeze en `resources/views/components/` (`application-logo`, `auth-session-status`, `danger-button`, `dropdown`, `dropdown-link`, `input-error`, `input-label`, `nav-link`, `primary-button`, `responsive-nav-link`, `secondary-button`, `text-input`) usados solo en `auth/**` y `profile/**`; no usar en `Sistema/**`.

| Componente | Props principales | Uso |
|---|---|---|
| `<x-button>` | `variant` (`primary`, `success`, `outline-dark`, `outline-danger`, `outline-success`, `outline-secondary`…), `size` (`xs`/`sm`/`md`/`lg`), `rounded` (`pill`/`3`/`4`/`circle`/`0`), `type`, `icon`, `iconColor`, `iconPosition`, `text`, `badge`, `badgeVariant`, `badgeId`, `href`, `target`, `disabled` | Botón/enlace genérico. Acciones secundarias, filtros, exportaciones. |
| `<x-btn-action>` | `icon`, `text`, `type`, `variant`, `href`, `target` | CTA principal con gradiente. **Solo en `@section('acciones')`** de la cabecera de página (crear, ir a otro módulo). Envolver en `@can('{modulo}.crear')`. |
| `<x-input>` | `name`, `id`, `label`, `icon`, `type`, `placeholder`, `required`, `maxlength`, `col`, `value`, `readonly`, `disabled`, `autocomplete` (`off`), `optionalText`, `addonIcon`, `addonText`, `addonPosition` (`left`/`right`), `helpText` | Input estándar con icono/addon. |
| `<x-select>` | `name`, `id`, `label`, `icon`, `required`, `col`, `disabled`, `optionalText` | `<select>` simple sin búsqueda. No tiene `placeholder`. |
| `<x-select2>` | `name`, `id`, `label`, `icon`, `placeholder`, `required`, `col`, `disabled`, `optionalText`, `modalParent`, `allowClear`, `actionText`, `actionIcon`, `actionOnClick` | Select con búsqueda. Obligatorio para catálogos (clientes, productos, proveedores, usuarios). Se inicializa en JS con `crearSelect2`. |
| `<x-input-documento>` | `label`, `icon`, `selectName`, `inputName`, `types` (fallback `config('pos.prefijos_cedula')`), `defaultType` (`'V-'`), `required`, `col`, `maxlength`, `placeholder` | Tipo + número de cédula/RIF (solo dígitos). |
| `<x-input-telefono>` | `label`, `icon`, `selectName`, `inputName`, `defaultCode` (`'+58'`), `countries` (fallback `config('pos.codigos_pais')`), `required`, `optionalText`, `col`, `maxlength`, `placeholder` | Código de país + teléfono. |
| `<x-checkbox>` | `name`, `id`, `value`, `label`, `description`, `checked`, `disabled`, `switch`, `inline`, `col`, `labelClass`, `wrapperClass` | Checkbox o switch (`switch="true"`). |
| `<x-radio>` | `name`, `id`, `value`, `label`, `description`, `checked`, `disabled`, `inline`, `card`, `cardId`, `cardClass`, `icon`, `iconColor`, `iconBg`, `col`, `labelClass` | Radio normal o en formato card. |
| `<x-modal>` | `id`, `title`, `subtitle`, `icon`, `size`, `headerColor`, `formId`, `submitButton`, `submitText`, `submitIcon`, slot `footer` (`data-bs-backdrop="static"`) | Único modal permitido. *(Requiere `<form id="...">` explícito si usas `formId`.)* |
| `<x-section-header>` | `title`, `subtitle`/`description`, `icon`, `class` + slot (botones) | Encabezado de subformularios/secciones/filtros (reemplaza alertas grises). |
| `<x-table-dynamic>` | `id`, `bodyId`, `headers` (`['label' => 'X', 'width' => '20%', 'class' => 'text-end']`), `class` | Tabla de subformulario o tabla armada por JS (no DataTables). *(Ver trampa #6.)* |
| `<x-datatable>` | `id`, `tbodyId`, `headers` (strings o `['title' => 'X', 'class' => '', 'width' => '', 'style' => '']`), `withCard` (def. `true`), `tableClass`, `theadClass`, `cardClass`, `cardBodyClass` | Tabla DataTables server-side. Pasa `:withCard="false"` si ya está dentro de otro contenedor. |
| `<x-search-filter>` | `inputId`, `counterId`, `placeholder`, `loadingText`, `counterIcon`, `badgeClass` *(no usada)* + slots `$filters`, `$actions`, `$bottom` | Barra de búsqueda en vivo + contador para grids de cards. |

Diferencia de cabeceras: `x-table-dynamic` usa la clave `label`; `x-datatable` usa `title`/`name`.

## 2. Selectores generados por `<x-modal id="modalX">` (obligatorios)

| Elemento | ID |
|---|---|
| Header | `#modalXHeader` |
| Título | `#modalXTitulo` |
| Subtítulo (solo si hay `subtitle`) | `#modalXSubtitulo` |
| Icono | `#modalXIcono` |
| Botón guardar | `#modalXBtnGuardar` |
| Texto del botón guardar | `#modalXTextoGuardar` |

Nunca inventes IDs como `#modalXTituloTexto` o `#btnGuardarX`.

## 3. Trampas de nombres (esto confunde)

1. **`<x-datatable>` ≠ `@include('Sistema.components.datatable')`.**
   - `<x-datatable>` (`components/datatable.blade.php`) dibuja la tabla HTML.
   - `@include('Sistema.components.datatable')` (`Sistema/components/datatable.blade.php`) carga los CSS/JS de DataTables y el tema. Va en `@section('scripts')` de toda vista con DataTables.
   - `crearDataTable` (JS) inicializa la tabla. Los tres se usan juntos.
2. **Archivos huérfanos — NO usar:** `Sistema/components/logoSistema.blade.php` y `Sistema/impresiones/ticket.blade.php` (0 usos; el ticket activo es `Sistema/pages/empresa/ticket-venta.blade.php`). Para KPIs usa el patrón de tarjeta de `ui-estandar.md`.
3. `<x-btn-action>` (gradiente, cabecera) vs `<x-button>` (genérico). No uses `<x-btn-action>` dentro del contenido.
4. `<x-input-documento>`: `defaultType` por defecto es `'V-'`; si pasas `:types="['V' => 'V-']"` (clave sin guion), `defaultType` debe ser la clave (`"V"`). Revisa el módulo hermano (`vendedor.blade.php` vs `cliente.blade.php`).
5. Las vistas de reportes/PDF (`Sistema/pdf/*`), impresiones por tenant (`Sistema/impresiones/*`) y tickets (`*-ticket`, `*-imprimir`) son documentos independientes con su propio CSS inline; no usan estos componentes.
6. **Bug conocido en `<x-table-dynamic>` (`components/table-dynamic.blade.php:10,15,17`):** cuando una cabecera pasa `width`, emite dos atributos `style="..."` duplicados en el mismo `<th>`, y `thead` usa fondo gris `#f1f5f9`. Tenlo en cuenta si lo editas o reemplazas.
