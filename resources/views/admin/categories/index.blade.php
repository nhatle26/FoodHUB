@extends('layouts.admin')

@section('title', 'Quản lý Danh mục')
@section('page-title', 'Quản lý Danh mục')
@section('page-subtitle', 'Quản lý danh mục lớn: Trà sữa, Đồ ăn vặt, ...')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Danh sách danh mục</h4>
            <p class="text-small mb-0">Thêm, sửa, xoá và điều chỉnh hiển thị icon trên trang chủ.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Thêm danh mục mới</a>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Danh mục</th>
                        <th>Icon</th>
                        <th>Slug</th>
                        <th>Thứ tự</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $iconMap = [
                            'icons/trasua.png' => 'fas fa-mug-hot',
                            'icons/doanvat.png' => 'fas fa-cookie-bite',
                            'icons/fastfood.png' => 'fas fa-hamburger',
                            'icons/com.png' => 'fas fa-box',
                            'icons/banhmi.png' => 'fas fa-hotdog',
                            'icons/trangmieng.png' => 'fas fa-ice-cream',
                            'icons/bunpho.png' => 'fas fa-bowl-rice',
                            'icons/pizza.png' => 'fas fa-pizza-slice',
                            'icons/cafe.png' => 'fas fa-coffee',
                            'icons/haisan.png' => 'fas fa-fish',
                            'icons/comtam.png' => 'fas fa-utensils',
                            'icons/chay.png' => 'fas fa-leaf',
                            'icons/nuocep.png' => 'fas fa-glass-martini-alt',
                            'icons/mi.png' => 'fas fa-bacon',
                            'icons/banhngot.png' => 'fas fa-birthday-cake',
                            'icons/nuong.png' => 'fas fa-fire',
                            'icons/garan.png' => 'fas fa-drumstick-bite',
                            'icons/salad.png' => 'fas fa-carrot',
                        ];
                    @endphp
                    @forelse($categories as $index => $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $index }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                @if($category->icon && file_exists(storage_path('app/public/' . $category->icon)))
                                    <img src="{{ asset('storage/' . $category->icon) }}" alt="icon" width="42" height="42" style="border-radius:12px; object-fit:cover;">
                                @elseif($category->icon && isset($iconMap[$category->icon]))
                                    <span class="d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;border-radius:12px;background:#fff4f1;color:#ff5a36;font-size:1.15rem;">
                                        <i class="{{ $iconMap[$category->icon] }}"></i>
                                    </span>
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;border-radius:12px;background:#f3f4f6;color:#6b7280;font-size:1.05rem;">
                                        <i class="fas fa-utensils"></i>
                                    </span>
                                @endif
                            </td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <span class="status-chip {{ $category->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $category->is_active ? 'Hiện' : 'Ẩn' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill me-1" title="Chỉnh sửa" aria-label="Chỉnh sửa"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Xóa" aria-label="Xóa" onclick="return confirm('Bạn có chắc muốn xoá danh mục này?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Chưa có danh mục nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            {{ $categories->links() }}
        </div>
    </div>
@endsection
