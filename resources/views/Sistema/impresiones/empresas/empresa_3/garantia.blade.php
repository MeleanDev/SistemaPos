@extends('Sistema.impresiones.layouts.documento_base')

@section('titulo', 'Póliza de Garantía ' . ($venta->codigo ?? '#' . $venta->id))

@section('tamano_papel_css', 'letter portrait')
@section('margen_pagina_css', '10mm 10mm 12mm 10mm')

@section('estilos_adicionales')
    .g-hero {
        background-color: #1c1917;
        color: #ffffff;
        padding: 14px 16px;
        border-bottom: 4px solid #c84214;
        border-radius: 8px;
        margin-bottom: 12px;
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
        width: 68px;
        height: 68px;
        text-align: center;
    }

    .g-logo-wrap img {
        width: 60px;
        height: 60px;
        display: block;
        margin: 0 auto;
    }

    .g-brand-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 21px;
        font-weight: bold;
        color: #ffffff;
        line-height: 1.05;
    }

    .g-brand-sub {
        font-size: 8.5px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #fdba74;
        font-weight: bold;
        margin-top: 2px;
    }

    .g-brand-meta {
        font-size: 8.5px;
        color: #d6d3d1;
        margin-top: 4px;
        line-height: 1.4;
    }

    .g-doc-label {
        font-size: 8.5px;
        text-transform: uppercase;
        letter-spacing: 1.4px;
        color: #fdba74;
        font-weight: bold;
    }

    .g-doc-code {
        font-size: 18px;
        font-weight: bold;
        color: #ffffff;
        margin-top: 2px;
    }

    .g-doc-sub {
        font-size: 8.5px;
        color: #d6d3d1;
        margin-top: 2px;
    }

    .g-banner-garantia {
        background-color: #fdf6f3;
        border: 1.5px solid #c84214;
        color: #9a300c;
        text-align: center;
        padding: 7px 12px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .g-info-grid {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }

    .g-info-card {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 8px 10px;
        vertical-align: top;
        background-color: #ffffff;
    }

    .g-card-head {
        font-size: 8px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1.1px;
        color: #c84214;
        border-bottom: 1px solid #f2d2c6;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }

    .g-meta-row {
        font-size: 9px;
        line-height: 1.45;
        color: #1c1917;
    }

    .g-meta-label {
        color: #64748b;
    }

    .g-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
        border: 1px solid #e5e7eb;
    }

    .g-items-table thead {
        display: table-header-group;
    }

    .g-items-table tr {
        page-break-inside: avoid;
    }

    .g-items-table th {
        background-color: #c84214;
        color: #ffffff;
        font-size: 8px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        padding: 6.5px 7px;
        text-align: left;
    }

    .g-items-table td {
        font-size: 9px;
        padding: 7px 7px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .g-items-table tbody tr.g-row-alt {
        background-color: #fafaf9;
    }

    .g-item-name {
        font-weight: bold;
        color: #1c1917;
        font-size: 9.5px;
    }

    .g-tag {
        display: inline-block;
        font-size: 7.5px;
        background-color: #f5f5f4;
        color: #44403c;
        border: 1px solid #e7e5e4;
        border-radius: 3px;
        padding: 1px 5px;
        margin-top: 2px;
        margin-right: 3px;
    }

    .g-tag-brand {
        background-color: #fdf6f3;
        color: #9a300c;
        border-color: #f2d2c6;
    }

    .g-coverage-badge {
        display: inline-block;
        background-color: #fdf6f3;
        color: #c84214;
        border: 1px solid #f2d2c6;
        border-radius: 4px;
        padding: 2px 7px;
        font-size: 8.5px;
        font-weight: bold;
    }

    .g-clauses-box {
        border: 1px solid #e5e7eb;
        border-left: 3px solid #c84214;
        border-radius: 6px;
        padding: 10px 12px;
        background-color: #ffffff;
        font-size: 8.8px;
        line-height: 1.5;
        color: #334155;
        margin-bottom: 18px;
        text-align: justify;
    }

    .g-clauses-title {
        font-size: 9px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #1c1917;
        margin-bottom: 6px;
    }

    .g-signatures {
        width: 100%;
        border-collapse: collapse;
        margin-top: 28px;
        page-break-inside: avoid;
    }

    .g-signatures td {
        width: 45%;
        vertical-align: bottom;
        text-align: center;
        font-size: 8.5px;
    }

    .g-sig-line {
        border-top: 1px solid #94a3b8;
        padding-top: 6px;
        margin-top: 38px;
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
        {{ $config->garantia_titulo ?: 'TÉRMINOS Y CONDICIONES GENERALES DE GARANTÍA' }}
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
                    <strong class="font-mono" style="color: #c84214;">{{ $venta->codigo }}</strong>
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
        <div class="g-clauses-title">Cláusulas y Disposiciones de Cobertura</div>
        @if (! empty($config->garantia_clausulas))
            {!! nl2br(e($config->garantia_clausulas)) !!}
        @else
            1. La presente garantía cubre exclusivamente defectos de fabricación en equipos electrónicos bajo condiciones normales de uso durante el plazo indicado.<br>
            2. En fragancias y artículos de uso personal no se aceptan cambios ni devoluciones una vez retirado el celofán o sello original de fábrica.<br>
            3. La garantía queda anulada ante fallas causadas por golpes, humedad, variaciones de voltaje, negligencia, alteraciones de software, rotura de sellos o manipulación por técnicos no autorizados.<br>
            4. Para hacer efectiva la garantía es requisito indispensable presentar este certificado junto a la factura original, caja y accesorios completos en óptimas condiciones.
        @endif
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
