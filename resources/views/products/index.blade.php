@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')
    <h1 class="h3 mb-3">قائمة المنتجات</h1>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('products.index') }}" @class(['btn', 'btn-primary' => request()->routeIs('products.index'), 'btn-outline-primary' => !request()->routeIs('products.index')])>جميع المنتجات</a>
        <a href="{{ route('products.category', 'audio') }}" @class(['btn', 'btn-primary' => request()->route('name') === 'audio', 'btn-outline-primary' => request()->route('name') !== 'audio'])>السماعات</a>
        <a href="{{ route('products.category', 'chargers') }}" @class(['btn', 'btn-primary' => request()->route('name') === 'chargers', 'btn-outline-primary' => request()->route('name') !== 'chargers'])>الشواحن</a>
        <a href="{{ route('products.category', 'cases') }}" @class(['btn', 'btn-primary' => request()->route('name') === 'cases', 'btn-outline-primary' => request()->route('name') !== 'cases'])>أغطية الحماية</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>الرقم</th>
                    <th>اسم المنتج</th>
                    <th>التصنيف</th>
                    <th>السعر</th>
                    <th>العرض</th>
                    <th>التفاصيل</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr @class(['table-info' => $loop->first, 'table-light' => $loop->last && !$loop->first])>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product['name'] }}</td>
                        <td>{{ $product['category_name'] }}</td>
                        <td>{{ $product['price'] }} شيكل</td>
                        <td>
                            @if($product['price'] < 50)
                                <span class="badge bg-success">عرض خاص</span>
                            @else
                                <span class="text-secondary">السعر العادي</span>
                            @endif
                        </td>
                        <td><a href="{{ route('products.show', $product['id']) }}" class="btn btn-sm btn-primary">التفاصيل</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">لا يوجد عناصر حالياً</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
