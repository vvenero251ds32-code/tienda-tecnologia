<label>Nombre de la categoría
    <input type="text" name="nombre"
           value="{{ old('nombre', $categoria->nombre) }}"
           placeholder="Ej. Laptop y Cómputo"
           @error('nombre') aria-invalid="true" @enderror>
    @error('nombre') <small>{{ $message }}</small> @enderror
</label>

<label>
    <input type="checkbox" name="activo" value="1"
           @checked(old('activo', $categoria->activo))>
    Categoría activa en la tienda
</label>