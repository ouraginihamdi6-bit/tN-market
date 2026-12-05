# Tounsi Market

سوق تونسي عربي RTL بـ PHP 8 وMySQL: حسابات الحرفاء والتجار، منتجات، سلة وطلبات بدفع نقدي عند الاستلام، ولوحتا تاجر وإدارة.

## إعداد MySQL
1. من phpMyAdmin اختر قاعدة بيانات المشروع واستورد `database/schema.sql` مرة واحدة.
2. انسخ `config/database.example.php` إلى `config/database.php` وأدخل بيانات الاستضافة. لا ترفع الملف الخاص أو كلمة السر إلى GitHub.
3. اجعل `public/` هو مجلد الويب العام وفعّل PHP 8 وPDO MySQL.

## إعداد حساب إدارة المنصة
لا يوجد تسجيل عام للإدارة. أنشئ كلمة المرور المشفرة محليًا باستخدام PHP:

```bash
php -r "echo password_hash('ضع-كلمة-مرور-قوية-هنا', PASSWORD_DEFAULT), PHP_EOL;"
```

في phpMyAdmin، أضف المستخدم الأول مع التجزئة الناتجة (استبدل القيم):

```sql
INSERT INTO users (name,email,password_hash,role)
VALUES ('مدير المنصة','admin@example.tn','ضع_التجزئة_هنا','admin');
```

بعدها سجّل الدخول من صفحة `login.php` واستخدم `admin.php` للوحة الإدارة. لا تستخدم كلمة مرور حقيقية مشتركة أو تضعها في GitHub.
