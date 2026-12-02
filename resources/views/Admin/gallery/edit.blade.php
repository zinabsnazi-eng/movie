@extends('Admin.layouts.master')

@section('content')
<div class="container-xxl">

    <div class="card">
        <div class="card-header">
            <h4>ویرایش تصویر گالری</h4>
        </div>

        <div class="card-body">

            <form
                action="{{ route('gallery.update', $gallery->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">عنوان تصویر</label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $gallery->title) }}"
                    >

                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">انتخاب فیلم</label>

                    <select name="movie_id" class="form-select">
                        <option value="">انتخاب کنید</option>

                        @foreach($movies as $movie)
                            <option
                                value="{{ $movie->id }}"
                                {{ old('movie_id', $gallery->movie_id) == $movie->id ? 'selected' : '' }}
                            >
                                {{ $movie->title }}
                            </option>
                        @endforeach
                    </select>

                    @error('movie_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">تصویر فعلی</label>

                    @if($gallery->image)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . $gallery->image) }}"
                                width="150"
                                height="100"
                                style="object-fit: cover;"
                            >
                        </div>
                    @else
                        <p>تصویری ثبت نشده است.</p>
                    @endif

                    <label class="form-label">انتخاب تصویر جدید</label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept="image/jpeg,image/png"
                    >

                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input
                        type="checkbox"
                        name="status"
                        value="1"
                        class="form-check-input"
                        id="status"
                        {{ old('status', $gallery->status) ? 'checked' : '' }}
                    >

                    <label class="form-check-label" for="status">
                        فعال باشد
                    </label>
                </div>

                <button type="submit" class="btn btn-success">
                    ذخیره تغییرات
                </button>

                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">
                    بازگشت
                </a>

            </form>

        </div>
    </div>

</div>
@endsection