@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manage Hero Sliders</h1>
    <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Slider</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Sub Title</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sliders as $slider)
            <tr>
                <td>
                    <img src="{{ asset('storage/'.$slider->image) }}" alt="Slider" style="height: 60px; border-radius: 4px; object-fit: cover;">
                </td>
                <td><strong>{{ $slider->title }}</strong></td>
                <td>{{ Str::limit($slider->subtitle, 30) }}</td>
                <td>{{ $slider->order }}</td>
                <td>
                    @if($slider->is_active)
                        <span style="color: #10b981;"><i class="fas fa-check-circle"></i> Active</span>
                    @else
                        <span style="color: #ef4444;"><i class="fas fa-times-circle"></i> Inactive</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn" style="background: #f8fafc; border: 1px solid var(--admin-border); padding: 5px 10px; color: var(--admin-text);"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this slider?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px;"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-gray py-4">No sliders found. Click "Add New Slider" to create one.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
