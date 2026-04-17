@extends('base.base')
 
@section('content')
    <h1>Edit Product</h1>
    <form action="{{ route('update_product', $product->id) }}" class="row g-3" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="col-md-6">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                   id="name" name="name" value="{{ $product->name }}">
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    
        <div class="col-md-6">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control @error('price') is-invalid @enderror"
                   id="price" name="price" value="{{ $product->price }}">
            @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    
        <div class="col-12">
            <label for="details" class="form-label">Product Details</label>
            <input type="text" class="form-control @error('details') is-invalid @enderror"
                   id="details" name="details" placeholder="Input product details here..."
                   value="{{ $product->details }}">
            @error('details')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    
        <div class="col-md-6">
            <label for="product_category" class="form-label">Product Category</label>
            <select id="product_category" class="form-select @error('product_category') is-invalid @enderror"
                    name="product_category">
                <option value="" disabled>Select a Product Category</option>
                @foreach ($product_categories as $pc)
                    <option value="{{ $pc->id }}" {{ $pc->id == $product->category_id ? 'selected' : '' }}>
                        {{ $pc->name }}
                    </option>
                @endforeach
            </select>
            @error('product_category')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    
        <div class="col-md-6">
            <label for="stock" class="form-label">Initial Stock</label>
            <input type="number" class="form-control @error('stock') is-invalid @enderror"
                   id="stock" name="stock" value="{{ $product->stock }}">
            @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
 
        <div class="col-12">
            <label class="form-label">Current Image</label>
            <div class="mb-2">
                <img src="{{ $product->image_path ? asset('product_image/' . $product->image_path) : 'https://placehold.co/200x200?text=No+Image' }}" alt="{{ $product->name }}" style="object-fit: cover; height: 200px; width: 200px;" class="img-thumbnail">
            </div>
            <label for="image" class="form-label">Update Product Image (jpg, jpeg, png)</label>
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept=".jpg,.jpeg,.png">
            @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    
        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Edit Product</button>
            <a href="{{ route('store') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
    
@endsection

    public function update_product(Request $request, $product_id){
        // Validate the incoming request data
        $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'product_category' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB
        ], [
            'name.required' => 'Product name is required.',
            'price.required' => 'Product price is required.',
            'price.min' => 'Product price must be at least 1.',
            'stock.required' => 'Product stock is required.',
            'stock.min' => 'Product stock must be at least 0.',
            'product_category.required' => 'Product category is required.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpg, jpeg, png.',
            'image.max' => 'The image may not be greater than 2MB.',
         ]
        );
 
        $product = Product::findOrFail($product_id);
 
        // Handle file upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image_path) {
                unlink(public_path('product_image/' . $product->image_path));
            }
            $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('product_image'), $imageName);
            $product->image_path = $imageName;
        }
 
        $product->name = $request->name;
        $product->details = $request->details;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->product_category;
 
        $product->save();
 
        return redirect()->route('store')->with('success', 'Product updated successfully!');
    }