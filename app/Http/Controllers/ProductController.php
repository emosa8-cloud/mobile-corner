<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private function getProducts()
    {
        return [
            ['id' => 1, 'name' => 'سماعة سلكية', 'category' => 'audio', 'category_name' => 'سماعات', 'price' => 30, 'description' => 'سماعة سلكية خفيفة مناسبة للمكالمات والاستماع اليومي.'],
            ['id' => 2, 'name' => 'شاحن سريع', 'category' => 'chargers', 'category_name' => 'شواحن', 'price' => 65, 'description' => 'شاحن جداري بمنفذ USB-C بقوة 20 واط.'],
            ['id' => 3, 'name' => 'غطاء حماية شفاف', 'category' => 'cases', 'category_name' => 'أغطية حماية', 'price' => 25, 'description' => 'غطاء مرن وشفاف يساعد على حماية الهاتف من الخدوش.'],
            ['id' => 4, 'name' => 'سماعة بلوتوث', 'category' => 'audio', 'category_name' => 'سماعات', 'price' => 90, 'description' => 'سماعة لاسلكية للاستخدام اليومي مع علبة شحن.'],
            ['id' => 5, 'name' => 'كابل شحن USB-C', 'category' => 'chargers', 'category_name' => 'شواحن', 'price' => 20, 'description' => 'كابل شحن بطول متر واحد للأجهزة المتوافقة.'],
            ['id' => 6, 'name' => 'غطاء حماية أسود', 'category' => 'cases', 'category_name' => 'أغطية حماية', 'price' => 45, 'description' => 'غطاء أسود بتصميم بسيط وحواف مرنة.'],
        ];
    }

    public function index()
    {
        $products = $this->getProducts();

        return view('products.index', compact('products'));
    }

    public function show($product)
    {
        foreach ($this->getProducts() as $item) {
            if ((string) $item['id'] === (string) $product) {
                return view('products.show', ['product' => $item]);
            }
        }

        abort(404);
    }

    public function category($name)
    {
        $products = [];

        foreach ($this->getProducts() as $product) {
            if ($product['category'] === $name) {
                $products[] = $product;
            }
        }

        return view('products.index', compact('products'));
    }
}
