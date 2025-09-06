@include('admin.includes.header')
@include('admin.includes.sidebar')
@include('admin.includes.navbar')

<div class="content">
    <div class="container-fluid">
        <h2>Add New Tour</h2>
        <a href="{{ route('admin.tours.list') }}" class="btn btn-secondary mb-3"><i class="fa-solid fa-arrow-left"></i> Back to list</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.tours.createTour') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label for="thumbnail" class="form-label">Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail" class="form-control">
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" value="0" min="0">
            </div>

            <div class="mb-3">
                <label for="price_adult" class="form-label">Price Adult</label>
                <input type="number" name="price_adult" id="price_adult" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="price_child" class="form-label">Price Child</label>
                <input type="number" name="price_child" id="price_child" class="form-control" step="0.01">
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Duration</label>
                <input type="text" name="duration" id="duration" class="form-control">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="itinerary" class="form-label">Itinerary</label>
                <textarea name="itinerary" id="itinerary" rows="4" class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> Save Tour</button>
        </form>
    </div>
</div>

@include('admin.includes.footer')
