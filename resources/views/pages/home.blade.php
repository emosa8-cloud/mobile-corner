@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <div class="welcome-box p-4 p-md-5 rounded-3">
        <h1 class="mb-3">أهلاً بك في ركن الجوال</h1>
        <p class="lead mb-4">متجر بسيط لعرض إكسسوارات الهواتف، من الشواحن والسماعات إلى أغطية الحماية.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">عرض المنتجات</a>
    </div>

    <h2 class="h4 mt-5 mb-3">تصفح حسب التصنيف</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <h3 class="h5">السماعات</h3>
                <p class="text-secondary">سماعات سلكية ولاسلكية.</p>
                <a href="{{ route('products.category', 'audio') }}">عرض السماعات</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <h3 class="h5">الشواحن</h3>
                <p class="text-secondary">شواحن وكابلات للهواتف.</p>
                <a href="{{ route('products.category', 'chargers') }}">عرض الشواحن</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <h3 class="h5">أغطية الحماية</h3>
                <p class="text-secondary">أغطية بألوان وتصاميم بسيطة.</p>
                <a href="{{ route('products.category', 'cases') }}">عرض الأغطية</a>
            </div>
        </div>
    </div>
@endsection
