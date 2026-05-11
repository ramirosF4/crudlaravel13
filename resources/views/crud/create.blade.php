@extends("layouts.main")

@section('contenido')


    <div class="container">
        <div class="row">
            <div class="col">
                <h2>Crear nuevo producto</h2>
                <form action="{{route("producto.store")}}" method="post">
                    @csrf
                    @method("post")
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="precio">Precio</label>
                        <input type="number" class="form-control" id="precio" name="precio" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" required>
                    </div>
                    <button class="btn btn-primary mt-3">Guardar</button>
                    <a href="{{ route("producto.index") }}" class="btn btn-warning mt-3">Regresar</a>
                    
                </form>
            </div>
        </div>
    </div>

@endsection