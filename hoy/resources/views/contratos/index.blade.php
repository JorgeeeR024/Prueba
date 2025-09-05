
<div class="container">
    <h1>Listado de Contratos</h1>
    <a href="{{ route('contratos.create') }}" class="btn btn-primary">Nuevo Contrato</a>
    <br><br>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Monto</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contratos as $contrato)
                <tr>
                    <td>{{ $contrato->id }}</td>
                    <td>{{ $contrato->nombre_cliente }}</td>
                    <td>${{ number_format($contrato->monto, 2) }}</td>
                    <td>{{ $contrato->fecha_inicio }}</td>
                    <td>{{ $contrato->fecha_fin }}</td>
                    <td>{{ $contrato->estado }}</td>
                    <td>
                        <a href="{{ route('contratos.show', $contrato) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('contratos.edit', $contrato) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('contratos.destroy', $contrato) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar este contrato?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

