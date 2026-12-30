# ركن الجوال - Mobile Corner

الواجب العملي الأول في Laravel - متجر إكسسوارات الهواتف. البيانات محفوظة داخل مصفوفة في ProductController ولا توجد قاعدة بيانات.

## التشغيل بعد فك الضغط أو تنزيل المشروع من GitHub

المتطلبات: PHP 8.2 أو أحدث ضمن سلسلة 8، Composer، والاتصال بالإنترنت لتثبيت الحزم وتحميل Bootstrap من CDN.

افتح مجلد mobile-corner في Visual Studio Code ثم افتح Terminal واكتب الأوامر بالترتيب:

```bash
composer install
copy env.example.txt .env
php artisan key:generate
php artisan serve
```

الأمر copy لنظام Windows (Command Prompt)، وفي PowerShell يعمل أيضاً. في Linux وmacOS استخدم cp env.example.txt .env بدل copy.

افتح http://127.0.0.1:8000 في المتصفح. لا حاجة إلى npm أو php artisan migrate أو تشغيل MySQL.

## الصفحات والمسارات

- الرئيسية: /
- من نحن: /about
- تواصل معنا: /contact
- خدماتنا: /services
- القائمة: /products
- التفاصيل: /products/1
- تصنيف السماعات: /products/category/audio
- تصنيف الشواحن: /products/category/chargers
- تصنيف الأغطية: /products/category/cases
- اختبار صفحة الخطأ: /products/999 أو /missing-page

الأمر المطلوب لتصوير المسارات:

```bash
php artisan route:list --except-vendor
```

## التسليم

- ارفع محتويات مجلد المشروع (وليس الملف المضغوط نفسه) إلى مستودع GitHub عام. لا ترفع .env ولا vendor.
- تأكد من رفع env.example.txt وcomposer.json وcomposer.lock وartisan ومجلدات app وbootstrap وconfig وroutes وpublic وstorage وresources.
- أرفق رابط المستودع ولقطات شاشة للرئيسية والقائمة والتفاصيل والخطأ ونتيجة أمر المسارات على Classroom.
- المتطلب الإضافي المنفّذ: فلترة المنتجات بالتصنيف مع القيد whereIn.

### الرفع باستخدام Git (بعد تثبيت Git)

أنشئ مستودعاً عاماً فارغاً في GitHub باسم mobile-corner. افتح Terminal داخل مجلد المشروع ثم نفذ:

```bash
git init
git add .
git commit -m "First Laravel assignment"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/mobile-corner.git
git push -u origin main
```

استبدل YOUR-USERNAME باسم حسابك الحقيقي. تأكد أن المستودع عام وأن .env وvendor غير موجودين فيه؛ ملف .gitignore يستبعدهما تلقائياً.
