@include('admin.includes.header')
@include('admin.includes.sidebar')
@include('admin.includes.navbar')

<div class="content">
    <div class="container-fluid">
        <h2>Tours Management</h2>
        <a href="" class="btn btn-primary mb-3">
            <i class="fa-solid fa-plus"></i> Add New Tour
        </a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Tên</th>
                    <th>Ảnh</th>
                    <th>Mô tả</th>
                    <th>Số lượng</th>
                    <th>Giá người lớn</th>
                    <th>Giá trẻ em</th>
                    <th>Điểm đến</th>
                    <th>Trạng thái</th>
                    <th>Ngày bắt đầu</th>
                    <th>Ngày kết thúc</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tours as $tour)
                <tr>
                    <td>{{ $tour->id }}</td>
                    <td>{{ $tour->title }}</td>
                    <td>
                        @if($tour->thumbnail)
                            <img src="{{ asset('uploads/' . $tour->thumbnail) }}" width="80" alt="{{ $tour->title }}">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $tour->description }} VNĐ</td>
                    <td>{{ $tour->price_child ?? '-' }} VNĐ</td>
                    <td>
                        @if($tour->status == 'active')
                            <span class="badge bg-success">Hoạt động</span>
                        @else
                            <span class="badge bg-secondary">Không hoạt động</span>
                        @endif
                    </td>
                    <td>{{ $tour->start_date ? $tour->start_date->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $tour->end_date ? $tour->end_date->format('d/m/Y') : 'N/A' }}</td>
                    <td>
                        <a href="" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this tour?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination nếu cần -->
        {{ $tours->links() }}
    </div>
</div>

@include('admin.includes.footer')
