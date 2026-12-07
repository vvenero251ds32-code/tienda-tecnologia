<label>Nombre de la marca
    <input name="nombre" value="{{ old('nombre', $marca->nombre) }}"
           placeholder="Ej. Logitech, ASUS, Corsair"
           @error('nombre') aria-invalid="true" @enderror>
    @error('nombre') <small>{{ $message }}</small> @enderror
</label>