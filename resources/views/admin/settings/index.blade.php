@extends('admin.layouts.app')

@section('title', 'Site Settings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Site Settings & About Page Content</h2>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <h4 class="mb-3 text-primary">General Settings</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" value="{{ $settings['address'] ?? '' }}">
                </div>
            </div>

            <hr class="my-4">
            
            <h4 class="mb-3 text-primary">About Us Page Content</h4>
            <div class="mb-3">
                <label>About Page Title</label>
                <input type="text" name="about_title" class="form-control" value="{{ $settings['about_title'] ?? '17+ Years of Manufacturing Excellence' }}">
            </div>
            
            <div class="mb-3">
                <label>About Main Content (HTML allowed)</label>
                <textarea name="about_content" class="form-control" rows="6">{{ $settings['about_content'] ?? '' }}</textarea>
                <small class="text-muted">You can use basic HTML tags like &lt;p&gt; and &lt;strong&gt; here.</small>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Our Vision Section</label>
                    <textarea name="about_vision" class="form-control" rows="4">{{ $settings['about_vision'] ?? '' }}</textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Engineering Section</label>
                    <textarea name="about_engineering" class="form-control" rows="4">{{ $settings['about_engineering'] ?? '' }}</textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Quality Section</label>
                    <textarea name="about_quality" class="form-control" rows="4">{{ $settings['about_quality'] ?? '' }}</textarea>
                </div>
            </div>

            <hr class="my-4">
            
            <h4 class="mb-3 text-primary">Social Links</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Facebook</label>
                    <input type="url" name="facebook" class="form-control" value="{{ $settings['facebook'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Twitter</label>
                    <input type="url" name="twitter" class="form-control" value="{{ $settings['twitter'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Instagram</label>
                    <input type="url" name="instagram" class="form-control" value="{{ $settings['instagram'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label>LinkedIn</label>
                    <input type="url" name="linkedin" class="form-control" value="{{ $settings['linkedin'] ?? '' }}">
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-5">Save All Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
