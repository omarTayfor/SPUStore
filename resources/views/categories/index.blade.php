@extends('layouts.app')

@section('title', __('Categories'))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ __('Product Categories') }}</h1>
        <p class="text-gray-600">{{ __('Browse our wide range of auto parts by category') }}</p>
    </div>

    @if($categories->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($categories as $category)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="p-6">
                        <div class="flex items-center justify-center w-16 h-16 bg-blue-100 rounded-lg mb-4 mx-auto">
                            <i class="fas fa-cogs text-2xl text-blue-600"></i>
                        </div>
                        
                        <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">
                            {{ $category->name }}
                        </h3>
                        
                        @if($category->description)
                            <p class="text-gray-600 text-sm mb-4 text-center">
                                {{ Str::limit($category->description, 100) }}
                            </p>
                        @endif
                        
                        <div class="text-center">
                            <span class="text-sm text-gray-500 mb-4 block">
                                {{ $category->products_count ?? 0 }} {{ __('Products') }}
                            </span>
                            
                            <a href="{{ route('products.category', $category) }}" 
                               class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300">
                                {{ __('View Products') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div class="mt-8">
                {{ $categories->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-12">
            <div class="max-w-md mx-auto">
                <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('No Categories Found') }}</h3>
                <p class="text-gray-600">{{ __('There are no categories available at the moment.') }}</p>
            </div>
        </div>
    @endif
</div>
@endsection