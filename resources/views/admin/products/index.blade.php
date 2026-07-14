@extends('layouts.admin')

@section('title', 'Manage Products')
@section('header_title', 'Product Catalog Manager')

@section('content')
<div class="bg-white border border-gray-150 rounded-lg shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-lg font-normal text-[#1B1B18]">Product List</h2>
        <a href="{{ route('admin.products.create') }}" class="inline-block px-4 py-2 bg-[#1B1B18] text-[#FAF9F6] hover:bg-[#1B1B18]/90 text-xs font-semibold uppercase tracking-wider transition rounded shadow">
            Upload Dress
        </a>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-20 text-gray-400">
            <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <p class="text-sm">Your catalog is currently empty.</p>
            <a href="{{ route('admin.products.create') }}" class="mt-4 inline-block text-xs font-bold text-[#C5A880] hover:underline">
                Upload your first dress now &rarr;
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase tracking-widest text-[10px] font-bold">
                    <tr>
                        <th class="py-4 px-6">Image</th>
                        <th class="py-4 px-6">Dress Name</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Price</th>
                        <th class="py-4 px-6">Featured</th>
                        <th class="py-4 px-6">Stock Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[#1B1B18]">
                    @foreach($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 w-24">
                                <div class="w-12 h-15 bg-gray-50 border border-gray-100 rounded overflow-hidden">
                                    @if(!empty($product->images))
                                        <img src="{{ asset($product->images[0]) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[10px] text-gray-300">No Image</div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-[#1B1B18]">{{ $product->name }}</div>
                                <div class="text-xs text-gray-400 font-mono">{{ $product->slug }}</div>
                            </td>
                            <td class="py-4 px-6 uppercase tracking-wider text-xs text-gray-400 font-semibold">
                                {{ str_replace('-', ' ', $product->category) }}
                            </td>
                            <td class="py-4 px-6 font-semibold">
                                @if($product->has_discount)
                                    <span class="text-red-500">₦{{ number_format($product->sale_price, 2) }}</span>
                                    <span class="text-gray-400 line-through text-xs ml-1">₦{{ number_format($product->price, 2) }}</span>
                                @else
                                    <span>₦{{ number_format($product->price, 2) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($product->is_featured)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        Yes
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">No</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($product->in_stock)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-green-50 text-green-800 border border-green-200">
                                        In Stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-50 text-red-800 border border-red-200">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="px-2.5 py-1.5 border border-gray-200 hover:border-[#1B1B18] text-gray-600 hover:text-[#1B1B18] text-xs font-medium rounded transition">
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 border border-transparent hover:bg-red-50 text-red-600 text-xs font-medium rounded transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-6 border-t border-gray-100">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
