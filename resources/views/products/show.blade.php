@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    <div class="card p-4">
        <h1 class="h3 mb-4">{{ $product['name'] }}</h1>
        <p><strong>رقم المنتج:</strong> {{ $product['id'] }}</p>
        <p><strong>التصنيف:</strong> {{ $product['category_name'] }} <span class="text-secondary" dir="ltr">({{ $product['category'] }})</span></p>
        <p><strong>السعر:</strong> {{ $product['price'] }} شيكل</p>
        <p><strong>الوصف:</strong> {{ $product['description'] }}</p>
        @if($product['price'] < 50)
            <p><span class="badge bg-success">عرض خاص</span></p>
        @endif
        <a href="{{ route('products.index') }}" class="btn btn-secondary align-self-start">رجوع إلى قائمة المنتجات</a>
    </div>
@endsection
