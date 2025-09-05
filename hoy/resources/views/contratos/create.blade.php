
<div class="container">
    <h1>Crear Contrato</h1>

    <form action="{{ route('contratos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre Cliente</label>
            <input type="text" name="nombre_cliente" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Fecha Fin</label>
            <input type="date" name="fecha_fin" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alcance del Contrato</label>
            <textarea name="alcance_contrato" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control" required>
                <option value="pendiente">Pendiente</option>
                <option value="activo">Activo</option>
                <option value="finalizado">Finalizado</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('contratos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

