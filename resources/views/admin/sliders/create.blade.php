@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Add New Slider</h1>
    <a href="{{ route('admin.sliders.index') }}" class="btn" style="background: #f8fafc; border: 1px solid var(--admin-border);"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Slider Background Image *</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
            <small style="color: #64748b;">Recommended size: 1920x1080px (High quality image for hero section).</small>
            @error('image')<span style="color: red; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Main Title *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Trusted Manufacturer of Heat Exchangers">
            @error('title')<span style="color: red; font-size: 12px;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Sub Title / Paragraph</label>
            <textarea name="subtitle" class="form-control" rows="3" placeholder="Write a short description here...">{{ old('subtitle') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <div class="form-group" style="flex: 1;">
                <label class="form-label">Button Text</label>
                <input type="text" name="btn_text" class="form-control" value="{{ old('btn_text') }}" placeholder="e.g. Discover More">
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label class="form-label">Button Link</label>
                <input type="text" name="btn_link" class="form-control" value="{{ old('btn_link') }}" placeholder="e.g. /products">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
            <input type="checkbox" name="is_active" id="is_active" checked style="width: 18px; height: 18px;">
            <label for="is_active" class="form-label" style="margin: 0;">Active (Show on website)</label>
        </div>

        <button type="submit" class="btn btn-primary">Save Slider</button>
    </form>
</div>
@endsection
