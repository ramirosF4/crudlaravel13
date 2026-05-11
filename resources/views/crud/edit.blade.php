@extends("layouts.main")

@section("contenido")
    <div class="container">
        <div class="row">
            <div class="col">
                <h2>Actualizar producto</h2>
                <form action="{{route("producto.update", $producto->id)}}" method="post">
                    @csrf
                    @method("put")
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $producto->nombre }}" required>
                    </div>
                    <div class="form-group">
                        <label for="precio">Precio</label>
                        <input type="number" class="form-control" id="precio" name="precio" step="0.01" value="{{ $producto->precio }}" required>
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" value="{{ $producto->stock }}" required>
                    </div>
                    <button class="btn btn-warning mt-3">Actualizar</button>
                    <a href="{{ route("producto.index") }}" class="btn btn-info mt-3">Regresar</a>
                    
                </form>
            </div>
        </div>
    </div>
@endsection