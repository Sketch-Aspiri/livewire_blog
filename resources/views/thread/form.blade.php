@php
    use App\Models\Category;
    $categories = Category::get();
@endphp

@if (isset($thread))
    @php($category_id = $thread->category_id)
@else
    @php($category_id = '')
@endif

<div class="mb-4">
    <label class="block text-xs text-white/60 mb-2">Titulo</label>
    <input 
        type="text" 
        name="title" 
        value="{{ $thread->title ?? '' }}"
        class="bg-slate-800 border-0 rounded-md w-full p-3 text-white/60 text-xs"
        placeholder="Titulo de tu pregunta"
    >
</div>

<div class="mb-4">
    <label class="block text-xs text-white/60 mb-2">Descripcion</label>
    <textarea 
        name="body" 
        rows="4"
        class="bg-slate-800 border-0 rounded-md w-full p-3 text-white/60 text-xs"
        placeholder="Descripcion de tu pregunta"
    >{{ $thread->body ?? '' }}</textarea>
</div>

<div class="mb-4">
    <label class="block text-xs text-white/60 mb-2">Categoria</label>
    <select name="category_id" class="bg-slate-800 border-0 rounded-md w-full p-3 text-white/60 text-xs">
        @foreach($categories as $category)
        <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
        @endforeach
    </select>
</div>