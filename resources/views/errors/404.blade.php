@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center card p-5">
        <h1 class="display-3 text-primary fw-bold">404</h1>
        <h2 class="h3">الصفحة غير موجودة</h2>
        <p class="text-secondary mb-4">عذراً، لم نتمكن من العثور على الصفحة التي تبحث عنها.</p>
        <a href="{{ route('home') }}" class="btn btn-primary align-self-center">العودة إلى الرئيسية</a>
    </div>
@endsection
