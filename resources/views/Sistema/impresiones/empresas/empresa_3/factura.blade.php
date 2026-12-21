@extends('Sistema.impresiones.layouts.documento_base')

@section('titulo', 'Nota de Entrega / Factura ' . ($venta->codigo ?? '#' . $venta->id))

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
        font-size: 22px;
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
        color: #a8a29e;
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
        padding: 6.5px 6px;
        text-align: left;
    }

    .g-items-table td {
        font-size: 9px;
        padding: 6.5px 6px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: top;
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

    .g-bottom-grid {
        width: 100%;
        border-collapse: collapse;
        margin-top: 4px;
    }

    .g-bottom-grid > tbody > tr > td {
        vertical-align: top;
    }

    .g-pay-box {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 8px 10px;
        background-color: #ffffff;
    }

    .g-pay-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 8.5px;
        margin-top: 3px;
    }

    .g-pay-table td {
        padding: 3px 0;
        border-bottom: 1px dotted #e5e7eb;
    }

    .g-pay-table tr:last-child td {
        border-bottom: none;
    }

    .g-total-card {
        border: 1.5px solid #c84214;
        border-radius: 6px;
        overflow: hidden;
    }

    .g-total-table {
        width: 100%;
        border-collapse: collapse;
    }

    .g-total-table td {
        padding: 4.5px 9px;
        font-size: 9px;
    }

    .g-total-grand td {
        background-color: #c84214;
        color: #ffffff;
        padding: 7.5px 9px;
        font-size: 12px;
        font-weight: bold;
    }

    .g-total-bs td {
        background-color: #fdf6f3;
        color: #9a300c;
        border-top: 1px solid #f2d2c6;
        padding: 5.5px 9px;
        font-size: 9.5px;
        font-weight: bold;
    }

    .g-footer {
        margin-top: 18px;
        padding-top: 10px;
        border-top: 1px solid #e5e7eb;
    }

    .g-policy {
        font-size: 8px;
        color: #64748b;
        line-height: 1.45;
        margin-bottom: 18px;
    }

    .g-signatures {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
    }

    .g-signatures td {
        width: 33.33%;
        text-align: center;
        vertical-align: bottom;
        padding: 0 10px;
    }

    .g-sig-line {
        border-top: 1px solid #94a3b8;
        padding-top: 4px;
        font-size: 8px;
        color: #64748b;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .g-stamp {
        display: inline-block;
        border: 1.5px dashed #c84214;
        color: #c84214;
        padding: 4px 12px;
        border-radius: 5px;
        font-size: 9.5px;
        font-weight: bold;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }
@endsection

@section('botones_barra')
    <a href="{{ route('pos.descargar_pdf', $venta->id) }}" class="btn-action btn-pdf">
        Descargar PDF
    </a>
    <a href="{{ route('pos.imprimir_ticket', $venta->id) }}" class="btn-action btn-ticket">
        Ver Ticket
    </a>
    @if ($config->garantia_activa)
        <a href="{{ route('pos.imprimir_garantia', $venta->id) }}" class="btn-action btn-garantia">
            Hoja de Garantía
        </a>
    @endif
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

        $fmt = static fn ($valor, int $dec = 2): string => number_format((float) ($valor ?? 0), $dec, ',', '.');
        $fechaEmision = $venta->fecha_emision ? \Carbon\Carbon::parse($venta->fecha_emision)->format('d/m/Y') : '--';
        $horaEmision = $venta->hora_emision ? \Carbon\Carbon::parse($venta->hora_emision)->format('h:i A') : '';
        $nombreVendedor = $venta->vendedor
            ? $venta->vendedor->nombre
            : ($venta->usuario ? (trim(($venta->usuario->nombre ?? '') . ' ' . ($venta->usuario->apellido ?? '')) ?: $venta->usuario->name) : 'SISTEMA');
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
                    <div class="g-doc-label">Nota de Entrega / Factura</div>
                    <div class="g-doc-code font-mono">{{ $venta->codigo }}</div>
                    <div class="g-doc-sub font-mono">
                        @if (! empty($venta->numero_control))
                            Control: {{ $venta->numero_control }} &nbsp;|&nbsp;
                        @endif
                        {{ $fechaEmision }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="g-info-grid">
        <tr>
            <td class="g-info-card" style="width: 54%;">
                <div class="g-card-head">Cliente</div>
                <div class="g-meta-row"><strong>{{ mb_strtoupper($nombreCliente) }}</strong></div>
                <div class="g-meta-row">
                    <span class="g-meta-label">C.I. / RIF:</span>
                    <strong class="font-mono">{{ $venta->cliente->cedula ?? 'V-00000000' }}</strong>
                    @if (! empty($venta->cliente->telefono))
                        &nbsp;|&nbsp; <span class="g-meta-label">Telf:</span>
                        <span class="font-mono">{{ $venta->cliente->telefono }}</span>
                    @endif
                </div>
                @if (! empty($venta->cliente->direccion))
                    <div class="g-meta-row">
                        <span class="g-meta-label">Dirección:</span> {{ $venta->cliente->direccion }}
                    </div>
                @endif
                @if (! empty($venta->cliente->correo))
                    <div class="g-meta-row">
                        <span class="g-meta-label">Correo:</span> {{ $venta->cliente->correo }}
                    </div>
                @endif
            </td>
            <td style="width: 2%;"></td>
            <td class="g-info-card" style="width: 44%;">
                <div class="g-card-head">Venta &amp; Referencia</div>
                <div class="g-meta-row">
                    <span class="g-meta-label">Condición:</span>
                    <strong>{{ strtoupper($venta->condicion_pago ?? 'CONTADO') }}</strong>
                    &nbsp;|&nbsp;
                    <span class="g-meta-label">Tasa:</span>
                    <strong class="font-mono">{{ $fmt($venta->tasa_cambio, 2) }} Bs.</strong>
                </div>
                <div class="g-meta-row">
                    <span class="g-meta-label">Vendedor:</span>
                    <strong>{{ mb_strtoupper($nombreVendedor) }}</strong>
                </div>
                <div class="g-meta-row">
                    <span class="g-meta-label">Emisión:</span>
                    <span class="font-mono">{{ $fechaEmision }}{{ $horaEmision ? ' ' . $horaEmision : '' }}</span>
                </div>
            </td>
        </tr>
    </table>

    <table class="g-items-table">
        <thead>
            <tr>
                <th style="width: 12%;">Código</th>
                <th style="width: 42%;">Artículo / Serial</th>
                <th style="width: 8%;" class="text-center">Cant.</th>
                <th style="width: 13%;" class="text-end">Unit. ($)</th>
                <th style="width: 11%;" class="text-end">Desc. ($)</th>
                <th style="width: 14%;" class="text-end">Total ($)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->detalles as $idx => $det)
                @php
                    $codigoItem = $det->producto?->codigo_interno
                        ?? $det->servicio?->codigo
                        ?? $det->moto?->referencia
                        ?? $det->serial_identificador
                        ?? ('#' . $det->id);
                    $mostrarSerial = ! empty($det->serial_identificador) && $det->serial_identificador !== $codigoItem;
                    $totalRenglonUsd = round((float) $det->subtotal_usd + (float) $det->iva_monto_usd, 2);
                    $cantFormat = fmod((float) $det->cantidad, 1) == 0.0
                        ? number_format((float) $det->cantidad, 0, ',', '.')
                        : number_format((float) $det->cantidad, 2, ',', '.');
                @endphp
                <tr class="{{ $idx % 2 === 1 ? 'g-row-alt' : '' }}">
                    <td class="font-mono text-muted">{{ $codigoItem }}</td>
                    <td>
                        <div class="g-item-name">{{ $det->nombre_item }}</div>
                        @if ($mostrarSerial)
                            <span class="g-tag font-mono">SN: {{ $det->serial_identificador }}</span>
                        @endif
                        @if (! empty($det->variante_texto))
                            <span class="g-tag g-tag-brand">{{ $det->variante_texto }}</span>
                        @endif
                        @if (! $det->aplica_iva)
                            <span class="g-tag">Exento</span>
                        @endif
                    </td>
                    <td class="text-center font-mono">{{ $cantFormat }}</td>
                    <td class="text-end font-mono">$ {{ $fmt($det->precio_unitario_usd, 2) }}</td>
                    <td class="text-end font-mono" style="color: {{ (float) $det->descuento_usd > 0 ? '#dc2626' : '#64748b' }};">
                        {{ (float) $det->descuento_usd > 0 ? '-$ ' . $fmt($det->descuento_usd, 2) : '$ 0,00' }}
                    </td>
                    <td class="text-end font-mono"><strong>$ {{ $fmt($totalRenglonUsd, 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="g-bottom-grid">
        <tr>
            <td style="width: 53%; padding-right: 12px;">
                <div class="g-pay-box">
                    <div class="g-card-head" style="margin-bottom: 4px;">Desglose de Pagos</div>
                    @if ($venta->pagos && $venta->pagos->count() > 0)
                        <table class="g-pay-table">
                            @foreach ($venta->pagos as $pago)
                                <tr>
                                    <td>
                                        <strong>{{ $pago->metodoPago->nombre ?? 'Método #' . $pago->metodo_pago_id }}</strong>
                                        @if (! empty($pago->referencia))
                                            <span class="text-muted">(Ref: {{ $pago->referencia }})</span>
                                        @endif
                                    </td>
                                    <td class="text-end font-mono">
                                        <strong>$ {{ $fmt($pago->monto_usd, 2) }}</strong>
                                    </td>
                                    <td class="text-end font-mono text-muted">
                                        Bs. {{ $fmt($pago->monto_bs, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    @else
                        <div class="g-meta-row text-muted" style="padding: 4px 0;">
                            Venta registrada a crédito sin abono inicial.
                        </div>
                    @endif

                    <div style="margin-top: 6px; padding-top: 5px; border-top: 1px solid #e5e7eb; font-size: 8.5px; color: #475569;">
                        <strong>Pagado:</strong>
                        <span class="font-mono">$ {{ $fmt($venta->monto_pagado_usd, 2) }} (Bs. {{ $fmt($venta->monto_pagado_bs, 2) }})</span>
                        @if ((float) $venta->vuelto_usd > 0 || (float) $venta->vuelto_bs > 0)
                            <br><strong>Vuelto:</strong>
                            <span class="font-mono">$ {{ $fmt($venta->vuelto_usd, 2) }} (Bs. {{ $fmt($venta->vuelto_bs, 2) }})</span>
                        @endif
                        @if ((float) $venta->saldo_pendiente_usd > 0)
                            <br><strong style="color: #dc2626;">Saldo Pendiente:</strong>
                            <span class="font-mono" style="color: #dc2626;">$ {{ $fmt($venta->saldo_pendiente_usd, 2) }} (Bs. {{ $fmt($venta->saldo_pendiente_bs, 2) }})</span>
                        @endif
                    </div>
                </div>

                @if (! empty($venta->observaciones))
                    <div class="g-meta-row" style="margin-top: 8px; font-size: 8.5px;">
                        <span class="g-meta-label"><strong>Observaciones:</strong></span> {{ $venta->observaciones }}
                    </div>
                @endif
            </td>

            <td style="width: 47%;">
                <div class="g-total-card">
                    <table class="g-total-table">
                        <tr>
                            <td class="text-muted">Subtotal Bruto</td>
                            <td class="text-end font-mono">$ {{ $fmt($venta->monto_bruto_usd, 2) }}</td>
                        </tr>
                        @if ((float) $venta->descuento_usd > 0)
                            <tr>
                                <td class="text-muted">Descuentos</td>
                                <td class="text-end font-mono" style="color: #dc2626;">-$ {{ $fmt($venta->descuento_usd, 2) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td class="text-muted">Base Imponible</td>
                            <td class="text-end font-mono">$ {{ $fmt($venta->subtotal_neto_usd, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">IVA</td>
                            <td class="text-end font-mono">$ {{ $fmt($venta->iva_monto_usd, 2) }}</td>
                        </tr>
                        <tr class="g-total-grand">
                            <td>TOTAL USD</td>
                            <td class="text-end font-mono">$ {{ $fmt($venta->total_usd, 2) }}</td>
                        </tr>
                        <tr class="g-total-bs">
                            <td>TOTAL BOLÍVARES</td>
                            <td class="text-end font-mono">Bs. {{ $fmt($venta->total_bs, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <div class="g-footer">
        <div class="g-policy">
            <strong>Política de Garantía y Entrega:</strong>
            Conserve este comprobante para cualquier trámite o reclamo. En fragancias no se aceptan cambios ni devoluciones una vez retirado el celofán o sello de fábrica. En equipos electrónicos la garantía cubre defectos de fábrica presentando comprobante, caja original y accesorios completos según serial verificado.
        </div>

        <table class="g-signatures">
            <tr>
                <td>
                    <div class="g-sig-line">Entregado por {{ $empresa->nombre ?? "Goouch's" }}</div>
                </td>
                <td>
                    <div class="g-stamp">{{ $venta->estado === 'anulada' ? 'Anulada' : 'Entregado' }}</div>
                </td>
                <td>
                    <div class="g-sig-line">Recibido Conforme</div>
                </td>
            </tr>
        </table>
    </div>
@endsection
