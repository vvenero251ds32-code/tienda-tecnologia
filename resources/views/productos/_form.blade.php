<div class="grid">
    <label>Categoría
        <select name="categoria_id" @error('categoria_id') aria-invalid="true" @enderror>
            <option value="">Seleccione categoría…</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
        @error('categoria_id') <small>{{ $message }}</small> @enderror
    </label>

    <label>Marca
        <select name="marca_id" @error('marca_id') aria-invalid="true" @enderror>
            <option value="">Seleccione marca…</option>
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id }}"
                    @selected(old('marca_id', $producto->marca_id) == $marca->id)>
                    {{ $marca->nombre }}
                </option>
            @endforeach
        </select>
        @error('marca_id') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>SKU (Código único)
        <input name="sku" value="{{ old('sku', $producto->sku) }}" maxlength="50"
               placeholder="Ej. LOG-G502"
               @error('sku') aria-invalid="true" @enderror>
        @error('sku') <small>{{ $message }}</small> @enderror
    </label>

    <label>Modelo
        <input name="modelo" value="{{ old('modelo', $producto->modelo) }}" maxlength="100"
               placeholder="Ej. G502 Hero"
               @error('modelo') aria-invalid="true" @enderror>
        @error('modelo') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Nombre del producto
    <input name="nombre" value="{{ old('nombre', $producto->nombre) }}" maxlength="200"
           @error('nombre') aria-invalid="true" @enderror>
    @error('nombre') <small>{{ $message }}</small> @enderror
</label>

<label>Descripción
    <textarea name="descripcion" rows="3"
              @error('descripcion') aria-invalid="true" @enderror>{{ old('descripcion', $producto->descripcion) }}</textarea>
    @error('descripcion') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>Precio regular (S/)
        <input type="number" step="0.01" name="precio_regular"
               value="{{ old('precio_regular', $producto->precio_regular) }}"
               @error('precio_regular') aria-invalid="true" @enderror>
        @error('precio_regular') <small>{{ $message }}</small> @enderror
    </label>

    <label>Precio de oferta (S/ - opcional)
        <input type="number" step="0.01" name="precio_oferta"
               value="{{ old('precio_oferta', $producto->precio_oferta) }}"
               @error('precio_oferta') aria-invalid="true" @enderror>
        @error('precio_oferta') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Inicio de oferta
        <input type="date" name="inicio_oferta"
               value="{{ old('inicio_oferta', $producto->inicio_oferta?->format('Y-m-d')) }}"
               @error('inicio_oferta') aria-invalid="true" @enderror>
        @error('inicio_oferta') <small>{{ $message }}</small> @enderror
    </label>

    <label>Fin de oferta
        <input type="date" name="fin_oferta"
               value="{{ old('fin_oferta', $producto->fin_oferta?->format('Y-m-d')) }}"
               @error('fin_oferta') aria-invalid="true" @enderror>
        @error('fin_oferta') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Stock disponible
        <input type="number" name="stock"
               value="{{ old('stock', $producto->stock) }}"
               @error('stock') aria-invalid="true" @enderror>
        @error('stock') <small>{{ $message }}</small> @enderror
    </label>

    <label>Meses de garantía
        <input type="number" name="meses_garantia"
               value="{{ old('meses_garantia', $producto->meses_garantia) }}"
               @error('meses_garantia') aria-invalid="true" @enderror>
        @error('meses_garantia') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>
    <input type="checkbox" name="activo" value="1"
           @checked(old('activo', $producto->activo))>
    Producto activo en el catálogo
</label>