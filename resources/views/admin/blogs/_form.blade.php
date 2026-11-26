@php $blog = $blog ?? null; @endphp

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required
               value="{{ old('title', $blog->title ?? '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Category</label>
        <select name="category" class="form-select" required>
            @foreach(['Jewelry Guide', 'Trends', 'Care Tips', 'Behind The Scenes'] as $cat)
                <option value="{{ $cat }}" {{ old('category', $blog->category ?? '') === $cat ? 'selected' : '' }}>
                    {{ $cat }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Read Time (minutes)</label>
        <input type="number" name="read_time" min="1" class="form-control"
               value="{{ old('read_time', $blog->read_time ?? 3) }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="draft" {{ old('status', $blog->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $blog->status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
        </select>
    </div>

    <div class="col-12">
        <label class="form-label">Excerpt (short summary shown on listing page)</label>
        <textarea name="excerpt" rows="2" class="form-control" maxlength="500">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Content</label>
        <textarea name="content" rows="10" class="form-control" required>{{ old('content', $blog->content ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Featured Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if($blog && $blog->image)
            <img src="{{ $blog->image_url }}" class="mt-2 rounded" width="140">
        @endif
    </div>
</div>