<div class="form-group">
    <label for="name">Product Name</label>
    <input type="text" name="name" id="name" 
           class="form-control @error('name') is-invalid @enderror" 
           value="{{ old('name', $product->name ?? '') }}" required>
    @error('name')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description" 
              class="form-control @error('description') is-invalid @enderror" 
              rows="3" required>{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="form-group">
    <label for="price">Price</label>
    <input type="number" name="price" id="price" 
           class="form-control @error('price') is-invalid @enderror" 
           step="0.01" min="0" 
           value="{{ old('price', $product->price ?? '') }}" required>
    @error('price')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="form-group">
    <label for="category_id">Category</label>
    <select name="category_id" id="category_id" 
            class="form-control @error('category_id') is-invalid @enderror" required>
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="form-group">
    <label for="image">Product Image</label>
    <input type="file" name="image" id="image" 
           class="form-control-file @error('image') is-invalid @enderror">
    @error('image')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

@isset($product->image_url)
    <div class="form-group">
        <label>Current Image</label>
        <div>
            <img src="{{ asset('storage/'.$product->image_url) }}" 
                 width="100" class="img-thumbnail">
        </div>
    </div>
@endisset