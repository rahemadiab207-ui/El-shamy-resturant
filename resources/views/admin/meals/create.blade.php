@extends('layout.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-custom-yellow m-0">إضافة وجبة جديدة 🍔</h3>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                العودة للوحة التحكم
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('admin.meals.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- اسم الوجبة -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">اسم الوجبة</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="أدخل اسم الوجبة">
                    </div>

                    <!-- تصنيف الوجبة -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-bold">تصنيف الوجبة</label>
                        <select name="category_id" id="category_id" class="form-select" required>
                            <option value="" disabled selected>اختر قسم الوجبة...</option>
                           @foreach ($categories as $category)
    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
        {{ $category->name }}
    </option>
@endforeach
                        </select>
                    </div>

                    <!-- الوصف -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">وصف الوجبة</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="وصف مكونات الوجبة">{{ old('description') }}</textarea>
                    </div>

                    <!-- السعر الأساسي -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">السعر الأساسي (لو الوجبة ملهاش أحجام)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" placeholder="اتركه فارغاً إذا كان لها أحجام">
                    </div>

                    <hr>

                    <!-- قسم الأحجام والأسعار المتعددة -->
                     
                    <h5 class="text-primary fw-bold">الأحجام والأسعار (اختياري)</h5>
                    <p class="text-muted small">لو الوجبة لها أحجام (صغير، وسط، كبير)، ضيفها هنا:</p>

                    <div id="sizes-container">
                        <div class="row mb-2 size-row">
                            <div class="col-md-6">
                                <input type="text" name="sizes[0][name]" class="form-control" placeholder="اسم الحجم (مثلاً: صغير / وسط / كبير)">
                            </div>
                            <div class="col-md-5">
                                <input type="number" step="0.01" name="sizes[0][price]" class="form-control" placeholder="السعر">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.size-row').remove()">X</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-secondary btn-sm mb-3" id="add-size-btn">+ إضافة حجم آخر</button>

                    <!-- صورة الوجبة -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold">صورة الوجبة</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    </div>

                    <!-- زر الحفظ -->
                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 fs-5">
                        حفظ الوجبة ✨
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- كود الجافاسكريبت -->
<script>
    let sizeIndex = 1;
    document.getElementById('add-size-btn').addEventListener('click', function() {
        let container = document.getElementById('sizes-container');
        let row = document.createElement('div');
        row.className = 'row mb-2 size-row';
        row.innerHTML = `
            <div class="col-md-6">
                <input type="text" name="sizes[${sizeIndex}][name]" class="form-control" placeholder="اسم الحجم (مثلاً: وسط)">
            </div>
            <div class="col-md-5">
                <input type="number" step="0.01" name="sizes[${sizeIndex}][price]" class="form-control" placeholder="السعر">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.size-row').remove()">X</button>
            </div>
        `;
        container.appendChild(row);
        sizeIndex++;
    });
</script>
@endsection