@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Slider</h1>
    <a href="{{ route('admin.sliders.index') }}" class="btn" style="background: #f8fafc; border: 1px solid var(--admin-border);"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group" style="margin-bottom: 30px;">
            <label class="form-label">Current Image</label>
            <img src="{{ asset('storage/'.$slider->image) }}" alt="Slider" style="height: 150px; border-radius: 4px; display: block; margin-bottom: 10px;">
            <label class="form-label">Upload New Background Image (Optional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @error('image')<span style="color: red; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Main Title *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $slider->title) }}" required>
            @error('title')<span style="color: red; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Sub Title / Paragraph</label>
            <textarea name="subtitle" class="form-control" rows="3">{{ old('subtitle', $slider->subtitle) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <div class="form-group" style="flex: 1;">
                <label class="form-label">Button Text</label>
                <input type="text" name="btn_text" class="form-control" value="{{ old('btn_text', $slider->btn_text) }}">
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label class="form-label">Button Link</label>
                <input type="text" name="btn_link" class="form-control" value="{{ old('btn_link', $slider->btn_link) }}">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
            <input type="checkbox" name="is_active" id="is_active" {{ $slider->is_active ? 'checked' : '' }} style="width: 18px; height: 18px;">
            <label for="is_active" class="form-label" style="margin: 0;">Active (Show on website)</label>
        </div>

        <button type="submit" class="btn btn-primary">Update Slider</button>
    </form>
</div>
@endsection
