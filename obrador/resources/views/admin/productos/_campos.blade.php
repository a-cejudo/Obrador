{{-- Campos comunes de alta y edición. $producto es null al crear. --}}
<label for="nombre">Nombre</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto?->nombre) }}" required>
@error('nombre') <p class="flash flash-error">{{ $message }}</p> @enderror

<label for="categoria">Categoría</label>
<input type="text" id="categoria" name="categoria" value="{{ old('categoria', $producto?->categoria) }}" required>
@error('categoria') <p class="flash flash-error">{{ $message }}</p> @enderror

<label for="precio">Precio (€)</label>
<input type="text" id="precio" name="precio" value="{{ old('precio', $producto?->precio) }}" required>
@error('precio') <p class="flash flash-error">{{ $message }}</p> @enderror

<label for="stock">Stock</label>
<input type="number" id="stock" name="stock" value="{{ old('stock', $producto?->stock) }}" min="0" required>
@error('stock') <p class="flash flash-error">{{ $message }}</p> @enderror

<label for="peso_g">Peso (g)</label>
<input type="number" id="peso_g" name="peso_g" value="{{ old('peso_g', $producto?->pesoG) }}" min="1" required>
@error('peso_g') <p class="flash flash-error">{{ $message }}</p> @enderror
