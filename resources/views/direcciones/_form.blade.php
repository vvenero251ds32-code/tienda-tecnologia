<div class="grid">
    <label>Calle y número
        <input name="calle" value="{{ old('calle', $direccion->calle) }}"
               placeholder="Ej. Av. El Sol 450, Dpto. 302"
               @error('calle') aria-invalid="true" @enderror>
        @error('calle') <small>{{ $message }}</small> @enderror
    </label>

    <label>Ciudad / Distrito
        <input name="ciudad" value="{{ old('ciudad', $direccion->ciudad) }}"
               placeholder="Ej. Cusco / Wanchaq"
               @error('ciudad') aria-invalid="true" @enderror>
        @error('ciudad') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Referencia (opcional)
        <input name="referencia" value="{{ old('referencia', $direccion->referencia) }}"
               placeholder="Ej. Frente al parque principal, portón negro"
               @error('referencia') aria-invalid="true" @enderror>
        @error('referencia') <small>{{ $message }}</small> @enderror
    </label>

    <label>Código postal (opcional)
        <input name="codigo_postal" value="{{ old('codigo_postal', $direccion->codigo_postal) }}"
               placeholder="Ej. 08002"
               @error('codigo_postal') aria-invalid="true" @enderror>
        @error('codigo_postal') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>
    <input type="checkbox" name="es_principal" value="1"
           @checked(old('es_principal', $direccion->es_principal))>
    Establecer como dirección principal de envío
</label>