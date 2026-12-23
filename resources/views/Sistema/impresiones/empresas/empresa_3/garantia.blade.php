@extends('Sistema.impresiones.layouts.documento_base')

@section('titulo', 'Póliza de Garantía ' . ($venta->codigo ?? '#' . $venta->id))

@section('tamano_papel_css', 'letter portrait')
@section('margen_pagina_css', '8mm 10mm 10mm 10mm')

@section('estilos_adicionales')
    .g-hero {
        background-color: #0f3d7a;
        color: #ffffff;
        padding: 12px 15px;
        border-bottom: 4px solid #f97316;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .g-hero-table {
        width: 100%;
        border-collapse: collapse;
    }

    .g-hero-table td {
        vertical-align: middle;
    }

    .g-logo-wrap {
        background-color: #ffffff;
        border-radius: 8px;
        padding: 4px;
        width: 64px;
        height: 64px;
        text-align: center;
    }

    .g-logo-wrap img {
        width: 56px;
        height: 56px;
        display: block;
        margin: 0 auto;
    }

    .g-brand-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 20px;
        font-weight: bold;
        color: #ffffff;
        line-height: 1.05;
    }

    .g-brand-sub {
        font-size: 8px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #fdba74;
        font-weight: bold;
        margin-top: 2px;
    }

    .g-brand-meta {
        font-size: 8px;
        color: #dbeafe;
        margin-top: 3px;
        line-height: 1.35;
    }

    .g-doc-label {
        font-size: 8px;
        text-transform: uppercase;
        letter-spacing: 1.4px;
        color: #93c5fd;
        font-weight: bold;
    }

    .g-doc-code {
        font-size: 17px;
        font-weight: bold;
        color: #ffffff;
        margin-top: 2px;
    }

    .g-doc-sub {
        font-size: 8px;
        color: #dbeafe;
        margin-top: 2px;
    }

    .g-banner-garantia {
        background-color: #fff7ed;
        border: 1.5px solid #f97316;
        color: #0f3d7a;
        text-align: center;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 9px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
        line-height: 1.35;
    }

    .g-info-grid {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    .g-info-card {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 7px 10px;
        vertical-align: top;
        background-color: #ffffff;
    }

    .g-card-head {
        font-size: 8px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1.1px;
        color: #0f3d7a;
        border-bottom: 1px solid #fed7aa;
        padding-bottom: 3px;
        margin-bottom: 4px;
    }

    .g-meta-row {
        font-size: 8.5px;
        line-height: 1.4;
        color: #1c1917;
    }

    .g-meta-label {
        color: #64748b;
    }

    .g-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
        border: 1px solid #e5e7eb;
    }

    .g-items-table thead {
        display: table-header-group;
    }

    .g-items-table tr {
        page-break-inside: avoid;
    }

    .g-items-table th {
        background-color: #0f3d7a;
        color: #ffffff;
        border-bottom: 2px solid #f97316;
        font-size: 7.8px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        padding: 5.5px 7px;
        text-align: left;
    }

    .g-items-table td {
        font-size: 8.5px;
        padding: 5.5px 7px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .g-items-table tbody tr.g-row-alt {
        background-color: #f8fafc;
    }

    .g-item-name {
        font-weight: bold;
        color: #1c1917;
        font-size: 8.8px;
    }

    .g-tag {
        display: inline-block;
        font-size: 7.2px;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 3px;
        padding: 1px 5px;
        margin-top: 2px;
        margin-right: 3px;
    }

    .g-tag-brand {
        background-color: #fff7ed;
        color: #c2410c;
        border-color: #fed7aa;
    }

    .g-coverage-badge {
        display: inline-block;
        background-color: #eff6ff;
        color: #0f3d7a;
        border: 1px solid #bfdbfe;
        border-radius: 4px;
        padding: 2px 7px;
        font-size: 8px;
        font-weight: bold;
    }

    .g-clauses-box {
        border: 1px solid #e5e7eb;
        border-left: 3px solid #f97316;
        border-radius: 6px;
        padding: 8px 11px;
        background-color: #ffffff;
        font-size: 7.6px;
        line-height: 1.38;
        color: #1e293b;
        margin-bottom: 8px;
        text-align: justify;
    }

    .g-clauses-title {
        font-size: 8.5px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #0f3d7a;
        border-bottom: 1px solid #fed7aa;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }

    .g-clauses-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .g-clauses-list li {
        margin-bottom: 2.5px;
    }

    .g-clauses-list li:last-child {
        margin-bottom: 0;
    }

    .g-reception-box {
        border: 1.5px solid #0f3d7a;
        border-radius: 6px;
        padding: 8px 11px;
        background-color: #ffffff;
        margin-top: 8px;
        margin-bottom: 8px;
        page-break-inside: avoid;
    }

    .g-reception-table {
        width: 100%;
        border-collapse: collapse;
    }

    .g-reception-table td {
        padding: 4px 4px;
        font-size: 8.2px;
        color: #0f3d7a;
        font-weight: bold;
        vertical-align: bottom;
    }

    .g-fill-line {
        display: inline-block;
        border-bottom: 1px solid #475569;
        height: 11px;
        vertical-align: bottom;
    }

    .g-signatures {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
        page-break-inside: avoid;
    }

    .g-signatures td {
        width: 45%;
        vertical-align: bottom;
        text-align: center;
        font-size: 8px;
    }

    .g-sig-line {
        border-top: 1px solid #94a3b8;
        padding-top: 5px;
        margin-top: 26px;
    }
@endsection

@section('botones_barra')
    <a href="{{ route('pos.descargar_garantia_pdf', $venta->id) }}" class="btn-action btn-pdf">
        Descargar PDF Garantía
    </a>
    <a href="{{ route('pos.imprimir_carta', $venta->id) }}" class="btn-action btn-print">
        Ver Factura
    </a>
@endsection

@section('contenido_documento')
    @php
        $logoBase64 = null;
        if (! empty($empresa->logo) && file_exists(storage_path('app/public/' . $empresa->logo))) {
            $rutaLogoEmpresa = storage_path('app/public/' . $empresa->logo);
            $ext = strtolower(pathinfo($rutaLogoEmpresa, PATHINFO_EXTENSION));
            $mime = $ext === 'png' ? 'image/png' : ($ext === 'webp' ? 'image/webp' : 'image/jpeg');
            $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($rutaLogoEmpresa));
        } elseif (file_exists(public_path('estilos/imgPropio/empresas/empresa_3_logo.jpg'))) {
            $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents(public_path('estilos/imgPropio/empresas/empresa_3_logo.jpg')));
        }

        $diasGarantia = (int) ($config->garantia_dias_defecto ?: 30);
        $fechaEmisionCarbon = $venta->fecha_emision ? \Carbon\Carbon::parse($venta->fecha_emision) : now();
        $fechaEmision = $fechaEmisionCarbon->format('d/m/Y');
        $fechaVencimiento = $fechaEmisionCarbon->copy()->addDays($diasGarantia)->format('d/m/Y');
        $nombreCliente = trim(($venta->cliente->nombre ?? 'CLIENTE GENERAL') . ' ' . ($venta->cliente->apellido ?? ''));
    @endphp

    <div class="g-hero">
        <table class="g-hero-table">
            <tr>
                @if ($logoBase64)
                    <td style="width: 78px;">
                        <div class="g-logo-wrap">
                            <img src="{{ $logoBase64 }}" alt="{{ $empresa->nombre ?? 'Goouch\'s' }}">
                        </div>
                    </td>
                @endif
                <td style="padding-left: {{ $logoBase64 ? '12px' : '0' }};">
                    <div class="g-brand-title">{{ $empresa->nombre ?? "goouch's" }}</div>
                    <div class="g-brand-sub">{{ $empresa->razon_social && strcasecmp($empresa->razon_social, $empresa->nombre ?? '') !== 0 ? $empresa->razon_social : 'Fragrance & Electronics' }}</div>
                    <div class="g-brand-meta">
                        @if (! empty($empresa->rif))
                            RIF: <span class="font-mono">{{ $empresa->rif }}</span>
                        @endif
                        @if (! empty($empresa->direccion))
                            @if (! empty($empresa->rif)) &nbsp;|&nbsp; @endif
                            {{ $empresa->direccion }}
                        @endif
                        <br>
                        @if (! empty($empresa->telefono))
                            WhatsApp / Telf: <span class="font-mono">{{ $empresa->telefono }}</span>
                        @endif
                        @if (! empty($empresa->correo))
                            @if (! empty($empresa->telefono)) &nbsp;|&nbsp; @endif
                            {{ $empresa->correo }}
                        @endif
                    </div>
                </td>
                <td style="width: 34%; text-align: right;">
                    <div class="g-doc-label">Certificado de Garantía</div>
                    <div class="g-doc-code font-mono">{{ $venta->codigo }}</div>
                    <div class="g-doc-sub font-mono">
                        Vigente hasta: {{ $fechaVencimiento }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="g-banner-garantia">
        EL CLIENTE ACEPTA LAS CONDICIONES DE LA GARANTÍA UNA VEZ RECIBIDA LA FACTURA DE COMPRA Y EL CERTIFICADO DE GARANTÍA
    </div>

    <table class="g-info-grid">
        <tr>
            <td class="g-info-card" style="width: 54%;">
                <div class="g-card-head">Beneficiario</div>
                <div class="g-meta-row"><strong>{{ mb_strtoupper($nombreCliente) }}</strong></div>
                <div class="g-meta-row">
                    <span class="g-meta-label">C.I. / RIF:</span>
                    <strong class="font-mono">{{ $venta->cliente->cedula ?? 'V-00000000' }}</strong>
                </div>
                <div class="g-meta-row">
                    <span class="g-meta-label">Teléfono:</span>
                    <span class="font-mono">{{ $venta->cliente->telefono ?? 'N/A' }}</span>
                </div>
            </td>
            <td style="width: 2%;"></td>
            <td class="g-info-card" style="width: 44%;">
                <div class="g-card-head">Vigencia &amp; Comprobante</div>
                <div class="g-meta-row">
                    <span class="g-meta-label">Factura N°:</span>
                    <strong class="font-mono" style="color: #0f3d7a;">{{ $venta->codigo }}</strong>
                </div>
                <div class="g-meta-row">
                    <span class="g-meta-label">Fecha Emisión:</span>
                    <span class="font-mono">{{ $fechaEmision }}</span>
                </div>
                <div class="g-meta-row">
                    <span class="g-meta-label">Vigencia Hasta:</span>
                    <strong class="font-mono">{{ $fechaVencimiento }} ({{ $diasGarantia }} días)</strong>
                </div>
            </td>
        </tr>
    </table>

    <table class="g-items-table">
        <thead>
            <tr>
                <th style="width: 14%;">Código</th>
                <th style="width: 54%;">Descripción del Producto / Equipo</th>
                <th style="width: 10%;" class="text-center">Cant.</th>
                <th style="width: 22%;" class="text-center">Cobertura</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->detalles as $idx => $detalle)
                @php
                    $nombre = $detalle->nombre_item
                        ?? ($detalle->producto->nombre ?? ($detalle->moto->modelo ?? ($detalle->servicio->nombre ?? 'Ítem general')));
                    $codigo = $detalle->producto?->codigo_interno
                        ?? $detalle->moto?->referencia
                        ?? $detalle->servicio?->codigo
                        ?? $detalle->serial_identificador
                        ?? ('#' . $detalle->id);
                    $mostrarSerial = ! empty($detalle->serial_identificador) && $detalle->serial_identificador !== $codigo;
                    $cantFormat = fmod((float) $detalle->cantidad, 1) == 0.0
                        ? number_format((float) $detalle->cantidad, 0, ',', '.')
                        : number_format((float) $detalle->cantidad, 2, ',', '.');
                @endphp
                <tr class="{{ $idx % 2 === 1 ? 'g-row-alt' : '' }}">
                    <td class="font-mono text-muted">{{ $codigo }}</td>
                    <td>
                        <div class="g-item-name">{{ $nombre }}</div>
                        @if ($mostrarSerial)
                            <span class="g-tag font-mono">SERIAL / IMEI: {{ $detalle->serial_identificador }}</span>
                        @endif
                        @if (! empty($detalle->variante_texto))
                            <span class="g-tag g-tag-brand">{{ $detalle->variante_texto }}</span>
                        @endif
                    </td>
                    <td class="text-center font-mono fw-bold">{{ $cantFormat }}</td>
                    <td class="text-center">
                        <span class="g-coverage-badge font-mono">{{ $diasGarantia }} DÍAS CONTINUOS</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="g-clauses-box">
        <div class="g-clauses-title">CONDICIONES GENERALES DE GARANTÍA.</div>
        <ul class="g-clauses-list">
            <li><strong>1.-</strong> El cliente está en la obligación de revisar los productos, sus partes y piezas al momento de la compra, ya que la empresa no se hace responsable por faltantes.</li>
            <li><strong>2.-</strong> La duración de la garantía será reflejada en la factura al momento de la compra.</li>
            <li><strong>3.-</strong> El cliente debe presentar original de la factura de compra, donde indique los datos del cliente y del equipo.</li>
            <li><strong>4.-</strong> La empresa acepta reparar durante el período de garantía, aquellos daños por uso normal, de acuerdo a las instrucciones del manual de usuario y el propósito para la cual fue diseñado el equipo.</li>
            <li><strong>5.-</strong> Si el equipo presenta algún defecto de fábrica en los primeros 7 días, el cliente deberá reportar dichos desperfectos vía WhatsApp anexando foto, video corto de lo sucedido, foto de la factura y certificado de garantía para poder coordinar una visita de nuestro servicio técnico y poder determinar el cambio de un equipo por otro. <strong>NOTA:</strong> si el cliente decide traer el equipo a tienda sin previa autorización deberá esperar 48 horas para verificación y diagnóstico de la falla y poder activar el cambio del producto si lo amerita. <strong>IMPORTANTE: ESTA CLÁUSULA QUEDA ANULADA SI EL EQUIPO PRESENTA ALGÚN DETALLE DE ESTÉTICA O LE FALTA ALGÚN ACCESORIO.</strong></li>
            <li><strong>6.-</strong> Si el equipo presentara algún desperfecto en cualquier etapa de su garantía deberá ser reportado por el número de WhatsApp mencionado para coordinar una pronta visita técnica que deberá ser atendida entre las veinticuatro (24) y setenta y dos (72) horas hábiles.</li>
            <li><strong>7.-</strong> Si el equipo es un A/A tipo Split, no debe ser desinstalado hasta que sea revisado por nuestro servicio técnico (<strong>ES DE CARÁCTER OBLIGATORIO</strong>).</li>
            <li><strong>8.- IMPORTANTE:</strong> LA EMPRESA CUENTA CON 30 DÍAS PARA SOLUCIONAR DICHA GARANTÍA.</li>
            <li><strong>9.- IMPORTANTE:</strong> Si el cliente solicita asistencia técnica y al verificar el técnico determina que no hay falla por defecto de fábrica, será responsabilidad del cliente la cancelación de dicha visita por un valor de diez dólares (10$).</li>
            <li><strong>10.-</strong> Los gastos de instalación, limpieza y mantenimiento no están cubiertos por ninguna garantía, por lo tanto, son entera responsabilidad del cliente.</li>
            <li><strong>11.-</strong> Nuestro servicio técnico cubre nuestras garantías en Maracaibo y San Francisco sin costo alguno. Si usted se encuentra fuera de dicha zona mencionada debe traer el equipo hasta nuestra sede principal.</li>
        </ul>
    </div>

    <div class="g-clauses-box">
        <div class="g-clauses-title">SITUACIONES QUE ANULAN LA COBERTURA DE ESTA GARANTÍA</div>
        <ul class="g-clauses-list">
            <li><strong>1.-</strong> El cliente no presenta la factura o esta se encuentra con información incompleta, alterada, ilegible o incorrecta.</li>
            <li><strong>2.-</strong> El período de garantía ha expirado.</li>
            <li><strong>3.-</strong> El equipo presenta el número de serial alterado, removido y/o ilegible, parcial o totalmente.</li>
            <li><strong>4.-</strong> El equipo presenta daños causados por instalaciones, operaciones o usos inadecuados o incorrectos, abusos por parte del usuario, negligencia, falta de uso u otros diferentes a las especificaciones para el cual fue diseñado y/o de acuerdo a su manual de usuario, y/o daños causados por fuentes externas, golpes, rayado, fisura, pintura, daños cosméticos en general en piezas tales como gabinetes, botones, partes plásticas, o de porcelana, vidrio, espejos, pantallas, evidencias de residuos de humedad, sudor o comida dentro de la unidad.</li>
            <li><strong>5.-</strong> No están cubiertas por la garantía las partes plásticas o cosméticas, baterías, discos, altavoces o bocinas, controles remotos u otro accesorio que no forme parte integral de la unidad principal del equipo.</li>
            <li><strong>6.-</strong> El equipo presenta intervención o fue desarmado por personal no autorizado.</li>
            <li><strong>7.-</strong> Ausencia o rotura de los sellos de garantía, cuando estos existan en los equipos.</li>
            <li><strong>8.-</strong> El equipo presenta daños por embarque o transporte inadecuado.</li>
            <li><strong>9.-</strong> El equipo presenta daños por pérdida o accidente, tales como fuego, vandalismo, agua, arena, insectos o similares, desórdenes públicos o como consecuencia de estos y/o por factores externos imputables o no al cliente.</li>
            <li><strong>10.-</strong> Daños ocasionados por sulfatación de baterías, exposición a calor o frío excesivo, humedad, sudor, brisa marina, salitre u oxidación.</li>
            <li><strong>11.- AIRES ACONDICIONADO:</strong> Debe verificar que el voltaje empleado sea adecuado. El equipo deberá ser instalado por <strong>PERSONAL TÉCNICO CALIFICADO</strong>, ya que la Garantía NO cubre daños por mala instalación, que incluye: pérdida del gas, daños estructurales, botes de agua, falta de mantenimiento general, etc.</li>
            <li><strong>12.- COCINAS O TOPES A GAS:</strong> Estas deberán ser instaladas única y exclusivamente con <strong>TUBERÍA DE COBRE</strong> y por un técnico especializado, para evitar cualquier tipo de accidente.</li>
            <li><strong>13.-</strong> No están cubiertas por la garantía la <strong>FLUCTUACIONES DE VOLTAJES</strong> de la red AC distinto al indicado en el aparato, descargas eléctricas, conexiones a redes defectuosas, incluyendo su enchufado en el voltaje no adecuado.</li>
            <li><strong>14.- IMPORTANTE:</strong> EL CLIENTE, al firmar está aceptando que sus productos están completos y en condiciones de producto nuevo.</li>
        </ul>
    </div>

    <div class="g-reception-box">
        <table class="g-reception-table">
            <tr>
                <td colspan="2">
                    MODELO DEL EQUIPO: <span class="g-fill-line" style="width: 72%;"></span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    SERIAL DEL EQUIPO: <span class="g-fill-line" style="width: 73%;"></span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    TIEMPO DE GARANTÍA: <span class="g-fill-line" style="width: 71%;"></span>
                </td>
            </tr>
            <tr>
                <td style="width: 48%;">
                    CANTIDAD DE PRODUCTOS RECIBIDOS: <span class="g-fill-line" style="width: 30%;"></span>
                </td>
                <td style="width: 52%;">
                    PRODUCTO RECIBIDO CONFORME: <span class="g-fill-line" style="width: 40%;"></span>
                </td>
            </tr>
        </table>
    </div>

    @if ($config->garantia_requiere_firma)
        <table class="g-signatures">
            <tr>
                <td>
                    <div class="g-sig-line">
                        <strong>POR LA EMPRESA / SERVICIO TÉCNICO</strong><br>
                        <span class="text-muted">{{ $empresa->nombre ?? "Goouch's" }}</span><br>
                        <span class="text-muted" style="font-size: 7.5px;">Firma Autorizada y Sello</span>
                    </div>
                </td>
                <td style="width: 10%;"></td>
                <td>
                    <div class="g-sig-line">
                        <strong>RECIBIDO EN CONFORMIDAD (CLIENTE)</strong><br>
                        <span class="text-muted">{{ $nombreCliente }}</span><br>
                        <span class="font-mono text-muted" style="font-size: 7.5px;">C.I. / RIF: {{ $venta->cliente->cedula ?? 'V-00000000' }}</span>
                    </div>
                </td>
            </tr>
        </table>
    @endif
@endsection
