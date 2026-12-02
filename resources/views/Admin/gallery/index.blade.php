
@extends("Admin.layouts.master")

@section("content")
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">مدیریت گالری</h5>

            <button type="button" class="btn btn-primary me-3" data-bs-toggle="modal" data-bs-target="#createGalleryModal">
                <i class="ti ti-plus me-1"></i> افزودن تصویر جدید
            </button>
        </div>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>عنوان</th>
                    <th>فیلم</th>
                    <th>تصویر</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                @forelse($galleries as $gallery)
                    <tr>
                        <td>
                            <span class="fw-medium">{{ $gallery->title }}</span>
                        </td>

                        <td>
                            {{ $gallery->movie?->title ?? '-' }}
                        </td>

                        <td>
                            @if($gallery->image)
                                <img
                                    src="{{ asset('storage/' . $gallery->image) }}"
                                    width="60"
                                    height="60"
                                    style="object-fit: cover; border-radius: 50%;"
                                >
                            @else
                                بدون تصویر
                            @endif
                        </td>

                        <td>
                            @if($gallery->status)
                                <span class="badge bg-label-success me-1">فعال</span>
                            @else
                                <span class="badge bg-label-danger me-1">غیرفعال</span>
                            @endif
                        </td>

                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>

                                <div class="dropdown-menu">
                                    <a
                                        class="dropdown-item"
                                        href="#"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editGalleryModal"
                                        data-id="{{ $gallery->id }}"
                                        data-title="{{ $gallery->title }}"
                                        data-movie="{{ $gallery->movie_id }}"
                                        data-image="{{ $gallery->image }}"
                                        data-status="{{ $gallery->status ? 1 : 0 }}"
                                    >
                                        <i class="ti ti-pencil me-1"></i> ویرایش
                                    </a>

                                    <form
                                        action="{{ route('gallery.destroy', $gallery->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('آیا از حذف تصویر مطمئن هستید؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="ti ti-trash me-1"></i> حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">
                            هیچ تصویری در گالری ثبت نشده است.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="createGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">افزودن تصویر به گالری</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">عنوان</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                            @error('title')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">فیلم</label>

                            <select name="movie_id" class="form-select">
                                <option value="">انتخاب فیلم</option>

                                @foreach($movies as $movie)
                                    <option value="{{ $movie->id }}" {{ old('movie_id') == $movie->id ? 'selected' : '' }}>
                                        {{ $movie->title }}
                                    </option>
                                @endforeach
                            </select>

                            @error('movie_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">تصویر</label>
                            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png">
                            @error('image')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">وضعیت</label>

                            <select name="status" class="form-select">
                                <option value="1" selected>فعال</option>
                                <option value="0">غیرفعال</option>
                            </select>

                            @error('status')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">بستن</button>
                        <button type="submit" class="btn btn-primary">ذخیره</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <div class="modal fade" id="editGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form id="editGalleryForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">ویرایش تصویر گالری</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">عنوان</label>
                            <input type="text" name="title" id="edit_gallery_title" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">فیلم</label>

                            <select name="movie_id" id="edit_gallery_movie" class="form-select">
                                <option value="">انتخاب فیلم</option>

                                @foreach($movies as $movie)
                                    <option value="{{ $movie->id }}">
                                        {{ $movie->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">تصویر فعلی</label>

                            <div class="mb-2">
                                <img id="edit_gallery_image" src="" width="100" height="100" style="object-fit: cover; border-radius: 8px; display: none;">
                            </div>

                            <label class="form-label">تصویر جدید</label>
                            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">وضعیت</label>

                            <select name="status" id="edit_gallery_status" class="form-select">
                                <option value="1">فعال</option>
                                <option value="0">غیرفعال</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">بستن</button>
                        <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var editModal = document.getElementById('editGalleryModal');

            editModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;

                if (!button) return;

                var id = button.getAttribute('data-id');
                var title = button.getAttribute('data-title');
                var movie = button.getAttribute('data-movie');
                var image = button.getAttribute('data-image');
                var status = button.getAttribute('data-status');

                var form = document.getElementById('editGalleryForm');

                form.action = "{{ url('Admin/gallery') }}/" + id;

                document.getElementById('edit_gallery_title').value = title || '';
                document.getElementById('edit_gallery_movie').value = movie || '';
                document.getElementById('edit_gallery_status').value = status;

                var imageElement = document.getElementById('edit_gallery_image');

                if (image) {
                    imageElement.src = "{{ asset('storage') }}/" + image;
                    imageElement.style.display = 'block';
                } else {
                    imageElement.src = '';
                    imageElement.style.display = 'none';
                }
            });
        });
    </script>

    <hr class="my-5" />
@endsection
