<div class="field">
    <label for="name">Nama Produk</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
    @error('name') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="category">Kategori</label>
        <input type="text" id="category" name="category" value="{{ old('category', $product->category ?? '') }}"
               placeholder="Contoh: Peralatan Rumah">
        @error('category') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="stock">Stok</label>
        <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required>
        @error('stock') <div class="error-text">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="price">Harga (Rp)</label>
    <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price ?? '') }}" required>
    @error('price') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="image">Gambar Produk</label>

    @if (!empty($product?->image_url))
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="image-preview" id="imagePreview">
    @else
        <img src="" alt="" class="image-preview" id="imagePreview" style="display:none;">
    @endif

    <input type="file" id="image" name="image" accept="image/*">
    <div class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
    @error('image') <div class="error-text">{{ $message }}</div> @enderror
</div>

<script>
    document.getElementById('image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>