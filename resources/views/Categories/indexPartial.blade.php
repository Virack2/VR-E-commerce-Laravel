@extends('Layout.layout')

@section('title', __('strings.str_categories'))

@section('content')
    <div class="max-w-4xl mx-auto py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">{{ __('strings.str_categories') }}</h1>

            {{-- Link ទៅ create form --}}
            <a href="{{ route('categories.create', app()->getLocale()) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"> + {{ __('category.str_add_category') }} </a>
        </div>

        <div class="bg-white rounded-lg shadow divide-y color-blue-100">
            @php
                $rootCategories = $categories->where('parent_id', null);
            @endphp
            <script>
                console.log('Root Categories:', @json($rootCategories));
                console.log('All Categories:', @json($categories));
            </script>
            @foreach($rootCategories as $category)
                @include('Categories.Partials.categoryTreePartial', [
                    'category' => $category,
                    'categories' => $categories,
                    'level' => 0, // level ចាប់ផ្តើមពី 0 សម្រាប់ root
                ])
            @endforeach
        </div>
    </div>
@endsection