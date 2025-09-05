
<div class="container">
    <h1>Detalle del Contrato</h1>

    <p><strong>Cliente:</strong> {{ $contrato->nombre_cliente }}</p>
    <p><strong>Monto:</strong> ${{ number_format($contrato->monto, 2) }}</p>
    <p><strong>Fecha Inicio:</strong> {{ $contrato->fecha_inicio }}</p>
    <p><strong>Fecha Fin:</strong> {{ $contrato->fecha_fin }}</p>
    <p><strong>Alcance:</strong> {{ $contrato->alcance_contrato }}</p>
    <p><strong>Estado:</strong> {{ $contrato->estado }}</p>

    <a href="{{ route('contratos.index') }}" class="btn btn-secondary">Volver</a>
</div>

