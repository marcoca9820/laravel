<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $product->name ?? '') }}">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
              rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
           value="{{ old('price', $product->price ?? '') }}">
    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Stock</label>
    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
           value="{{ old('stock', $product->stock ?? 0) }}">
    @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
