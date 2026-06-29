@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Overview</h1>
</div>

<div class="d-flex justify-between gap-2" style="margin-bottom: 30px;">
    <!-- Stat Box -->
    <div class="card" style="flex:1; display: flex; align-items: center; gap: 20px; border-left: 4px solid var(--admin-accent);">
        <div style="width: 60px; height: 60px; background: rgba(59,130,246,0.1); color: var(--admin-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-box"></i>
        </div>
        <div>
            <h3 style="font-size: 1.8rem; margin: 0; color: var(--admin-secondary);">{{ $stats['products'] }}</h3>
            <span style="color: #64748b; font-size: 0.9rem; font-weight: 500;">Total Products</span>
        </div>
    </div>
    
    <!-- Stat Box -->
    <div class="card" style="flex:1; display: flex; align-items: center; gap: 20px; border-left: 4px solid #10b981;">
        <div style="width: 60px; height: 60px; background: rgba(16,185,129,0.1); color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-newspaper"></i>
        </div>
        <div>
            <h3 style="font-size: 1.8rem; margin: 0; color: var(--admin-secondary);">{{ $stats['blogs'] }}</h3>
            <span style="color: #64748b; font-size: 0.9rem; font-weight: 500;">Blog Posts</span>
        </div>
    </div>
    
    <!-- Stat Box -->
    <div class="card" style="flex:1; display: flex; align-items: center; gap: 20px; border-left: 4px solid #f59e0b;">
        <div style="width: 60px; height: 60px; background: rgba(245,158,11,0.1); color: #f59e0b; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-envelope"></i>
        </div>
        <div>
            <h3 style="font-size: 1.8rem; margin: 0; color: var(--admin-secondary);">{{ $stats['unreadEnquiries'] }}</h3>
            <span style="color: #64748b; font-size: 0.9rem; font-weight: 500;">Unread Enquiries</span>
        </div>
    </div>
    
    <!-- Stat Box -->
    <div class="card" style="flex:1; display: flex; align-items: center; gap: 20px; border-left: 4px solid #8b5cf6;">
        <div style="width: 60px; height: 60px; background: rgba(139,92,246,0.1); color: #8b5cf6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="fas fa-handshake"></i>
        </div>
        <div>
            <h3 style="font-size: 1.8rem; margin: 0; color: var(--admin-secondary);">{{ $stats['clients'] }}</h3>
            <span style="color: #64748b; font-size: 0.9rem; font-weight: 500;">Total Clients</span>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <!-- Recent Enquiries -->
    <div class="card" style="flex: 2;">
        <div class="d-flex justify-between items-center mb-3" style="border-bottom: 1px solid var(--admin-border); padding-bottom: 15px;">
            <h2 style="font-size: 1.1rem; color: var(--admin-secondary);">Recent Enquiries</h2>
            <a href="{{ route('admin.contacts.index') }}" class="btn" style="padding: 4px 10px; font-size: 0.8rem; border: 1px solid var(--admin-border);">View All</a>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentEnquiries as $enq)
                <tr>
                    <td><strong>{{ $enq->name }}</strong></td>
                    <td>{{ $enq->email }}</td>
                    <td>{{ Str::limit($enq->subject ?? 'No Subject', 30) }}</td>
                    <td>{{ $enq->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($enq->is_read)
                            <span style="background: #e2e8f0; color: #475569; padding: 2px 8px; border-radius: 20px; font-size: 0.75rem; font-weight:600;">Read</span>
                        @else
                            <span style="background: #fef3c7; color: #d97706; padding: 2px 8px; border-radius: 20px; font-size: 0.75rem; font-weight:600;">New</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-gray py-4">No recent enquiries found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Quick Actions -->
    <div class="card" style="flex: 1;">
        <h2 style="font-size: 1.1rem; color: var(--admin-secondary); margin-bottom: 15px; border-bottom: 1px solid var(--admin-border); padding-bottom: 15px;">Quick Actions</h2>
        <div class="d-flex" style="flex-direction: column; gap: 10px;">
            <a href="{{ route('admin.products.create') }}" class="btn" style="text-align: left; background: #f8fafc; border: 1px solid var(--admin-border); color: var(--admin-secondary); padding: 12px;"><i class="fas fa-plus-circle text-accent" style="margin-right: 10px; color:var(--admin-accent);"></i> Add New Product</a>
            <a href="{{ route('admin.blogs.create') }}" class="btn" style="text-align: left; background: #f8fafc; border: 1px solid var(--admin-border); color: var(--admin-secondary); padding: 12px;"><i class="fas fa-pen text-accent" style="margin-right: 10px; color:#10b981;"></i> Write Blog Post</a>
            <a href="{{ route('admin.brands.create') }}" class="btn" style="text-align: left; background: #f8fafc; border: 1px solid var(--admin-border); color: var(--admin-secondary); padding: 12px;"><i class="fas fa-industry text-accent" style="margin-right: 10px; color:#f59e0b;"></i> Add Replacement Brand</a>
            <a href="{{ route('admin.settings.index') }}" class="btn" style="text-align: left; background: #f8fafc; border: 1px solid var(--admin-border); color: var(--admin-secondary); padding: 12px;"><i class="fas fa-cog text-accent" style="margin-right: 10px; color:#8b5cf6;"></i> Update Site Settings</a>
        </div>
    </div>
</div>
@endsection
