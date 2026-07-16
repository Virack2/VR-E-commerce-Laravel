{{-- 
    Partial នេះជា "recursive" — វានឹងហៅខ្លួនវាផ្ទាល់ម្តងទៀត (@include ខាងក្នុងខ្លួនវា)
    សម្រាប់ category នីមួយៗ រហូតដល់គ្មាន children សល់
--}}

<div class="p-4 hover:bg-gray-50" style="padding-left: {{ 16 + ($level * 24) }}px">
    <div class="flex justify-between items-center">
        <div class="flex items-center gap-2">
            @if($level > 0)
                <span class="text-gray-400">└─</span>
            @endif

            <span class="font-medium">{{ $category->getName() }}</span>

            @if(!$category->status)
                <span class="text-xs bg-gray-200 text-gray-600 px-2 py-0.5 rounded">Inactive</span>
            @endif
        </div>
        <div>{{ $category->getDescription() }}</div>
        <div class="flex gap-3 text-sm">
            <a href="{{ route('categories.edit', ['locale' => app()->getLocale(), 'category' => $category]) }}"
               class="text-blue-600 hover:underline">Edit</a>

            {{-- Delete ត្រូវការ form ព្រោះ HTML មិនស្គាល់ DELETE method ដោយផ្ទាល់ --}}
            <form action="{{ route('categories.destroy', ['locale' => app()->getLocale(), 'category' => $category]) }}"
                  method="POST" onsubmit="return confirm('Delete this category?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">Delete</button>
            </form>
        </div>
    </div>
</div>

@php
    // filter children របស់ category នេះ ពី collection ទាំងមូល (in-memory, គ្មាន SQL ថ្មី)
    $children = $categories->where('parent_id', $category->id);
@endphp

{{-- បើមាន children សល់ ហៅ partial នេះម្តងទៀត (recursive call) សម្រាប់ child នីមួយៗ --}}
@foreach($children as $child)
    @include('Categories.Partials.categoryTreePartial', [
        'category' => $child,
        'categories' => $categories,
        'level' => $level + 1, // បង្កើន level ១ ពេលចូល child
    ])
@endforeach