@extends('layouts.app')

@section('title', 'من نحن')

@section('content')
    <div class="card p-4">
        <h1 class="h3 mb-3">من نحن</h1>
        <p>ركن الجوال هو مشروع متجر إلكتروني لعرض مجموعة من إكسسوارات الهواتف المحمولة.</p>
        <p>يهدف الموقع إلى تسهيل تصفح المنتجات ومعرفة أسعارها وتفاصيلها بطريقة بسيطة.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary align-self-start">تصفح المنتجات</a>
    </div>
@endsection
