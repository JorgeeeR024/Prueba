
<div class="container">
    <h1>Editar Contrato</h1>

    <form action="{{ route('contratos.update', $contrato) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre Cliente</label>
            <input type="text" name="nombre_cliente" value="{{ $contrato->nombre_cliente }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Monto</label>
            <input type="number" step="0.01" name="monto" value="{{ $contrato->monto }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Fecha Inicio</label>
            <input type="date" name="fecha_inicio" value="{{ $contrato->fecha_inicio }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Fecha Fin</label>
            <input type="date" name="fecha_fin" value="{{ $contrato->fecha_fin }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alcance del Contrato</label>
            <textarea name="alcance_contrato" class="form-control" required>{{ $contrato->alcance_contrato }}</textarea>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control" required>
                <option value="pendiente" {{ $contrato->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="activo" {{ $contrato->estado == 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="finalizado" {{ $contrato->estado == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('contratos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

