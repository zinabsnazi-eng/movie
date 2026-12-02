@extends('Admin.layouts.master')

@section('content')
<div class="container-xxl">

    <div class="card">
        <div class="card-header">
            <h4>افزودن تصویر به گالری</h4>
        </div>

        <div class="card-body">

            <form
                action="{{ route('gallery.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="mb-3">
                    <label class="form-label">عنوان تصویر</label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title') }}"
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
                                {{ old('movie_id') == $movie->id ? 'selected' : '' }}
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
                    <label class="form-label">انتخاب تصویر</label>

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
                        checked
                    >

                    <label class="form-check-label" for="status">
                        فعال باشد
                    </label>
                </div>

                <button type="submit" class="btn btn-success">
                    ثبت تصویر
                </button>

                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">
                    بازگشت
                </a>

            </form>

        </div>
    </div>

</div>
@endsection