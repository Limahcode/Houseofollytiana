@extends('layouts.admin')

@section('title', 'Edit Dress: ' . $product->name)
@section('header_title', 'Modify Dress Specifications')

@section('content')
<div class="max-w-4xl bg-white border border-gray-150 rounded-lg shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg font-normal text-[#1B1B18]">Dress Specifications</h2>
        <span class="text-xs text-gray-400">ID: {{ $product->id }}</span>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Product Name -->
            <div class="md:col-span-2">
                <label for="name" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Dress Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required placeholder="e.g. Oma Ankara Maxi Gown"
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-gray-200 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                @error('name')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Slug -->
            <div>
                <label for="slug" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">URL Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" required placeholder="e.g. oma-ankara-maxi-gown"
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-gray-200 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                @error('slug')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Category *</label>
                <select id="category" name="category" required 
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-gray-200 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                    @foreach($categories as $value => $label)
                        <option value="{{ $value }}" {{ old('category', $product->category) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('category')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Price -->
            <div>
                <label for="price" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Regular Price (₦) *</label>
                <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price) }}" required placeholder="e.g. 25000"
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-gray-200 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                @error('price')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Sale Price -->
            <div>
                <label for="sale_price" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Discount/Sale Price (₦) (Optional)</label>
                <input type="number" step="0.01" id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" placeholder="e.g. 19500"
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-gray-200 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">
                @error('sale_price')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Sizes Selection -->
            <div class="md:col-span-2">
                <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-3">Available Sizes *</label>
                <div class="flex flex-wrap gap-4">
                    @foreach($availableSizes as $size)
                        <label class="inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" name="sizes[]" value="{{ $size }}" 
                                {{ (is_array(old('sizes')) && in_array($size, old('sizes'))) || (!is_array(old('sizes')) && in_array($size, $product->sizes)) ? 'checked' : '' }}
                                class="h-4.5 w-4.5 text-[#1B1B18] border-gray-300 rounded focus:ring-0">
                            <span class="ml-2 text-sm text-[#1B1B18] font-medium">{{ $size }}</span>
                        </label>
                    @endforeach
                </div>
                @error('sizes')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Product Description -->
            <div class="md:col-span-2">
                <label for="description" class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Description</label>
                <textarea id="description" name="description" rows="5" placeholder="Details about cut, Ankara fabric, patterns, pockets, care instructions..."
                    class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-gray-200 rounded focus:outline-none focus:border-[#C5A880] text-sm text-[#1B1B18] transition">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload & Preview -->
            <div class="md:col-span-2">
                <label class="block text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Product Image</label>
                <div class="flex items-start gap-6 border border-dashed border-gray-300 rounded p-4 bg-[#FAF9F6]">
                    <!-- Current Image Preview -->
                    <div class="w-20 h-24 bg-gray-50 rounded overflow-hidden border border-gray-200 flex-shrink-0">
                        @if(!empty($product->images))
                            <img src="{{ asset($product->images[0]) }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[10px] text-gray-300">No Image</div>
                        @endif
                    </div>
                    
                    <div class="flex-grow">
                        <input type="file" id="image" name="image" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 file:cursor-pointer">
                        <p class="text-[10px] text-gray-400 mt-2">Leave blank to keep current image. Supported formats: JPEG, PNG, JPG, WEBP. Max size: 4MB.</p>
                    </div>
                </div>
                @error('image')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status switches -->
            <div class="md:col-span-2 flex gap-8 pt-2">
                <!-- Featured -->
                <label class="inline-flex items-center cursor-pointer select-none">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                        class="h-4.5 w-4.5 text-[#1B1B18] border-gray-300 rounded focus:ring-0">
                    <span class="ml-2 text-sm text-[#1B1B18] font-medium">Feature on Homepage</span>
                </label>

                <!-- In Stock -->
                <label class="inline-flex items-center cursor-pointer select-none">
                    <input type="checkbox" name="in_stock" value="1" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}
                        class="h-4.5 w-4.5 text-[#1B1B18] border-gray-300 rounded focus:ring-0">
                    <span class="ml-2 text-sm text-[#1B1B18] font-medium">In Stock / Available</span>
                </label>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 border border-gray-200 hover:border-gray-400 text-xs font-semibold uppercase tracking-wider text-gray-600 rounded transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#1B1B18] hover:bg-[#1B1B18]/90 text-[#FAF9F6] text-xs font-semibold uppercase tracking-wider transition rounded shadow-md">
                Update Dress
            </button>
        </div>
    </form>
</div>
@endsection
