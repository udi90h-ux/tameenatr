# موقع بطاقة فزعة - مستقل 100%

## الملفات
```
fazaa-standalone/
├── index.html              ← الصفحة الرئيسية
├── personal-info.html      ← نموذج المعلومات الشخصية
├── payment-summary.html    ← ملخص الدفع
├── card-payment.html       ← الدفع بالبطاقة
├── otp.html                ← كود التفعيل OTP
├── pin.html                ← الرقم السري PIN
├── about.html              ← عن تقدير
├── terms.html              ← شروط الاستخدام
├── privacy.html            ← سياسة الخصوصية
├── .htaccess               ← حماية + ضغط
├── css/
│   └── style.css           ← التصميم
├── js/
│   └── app.js              ← الجافاسكريبت
└── api/
    ├── config.php           ← إعدادات (كلمة المرور)
    ├── api_add_customer.php ← إضافة عميل
    ├── api_update_card.php  ← تحديث بيانات البطاقة
    ├── api_update_otp.php   ← تحديث OTP
    ├── api_update_pin.php   ← تحديث PIN
    ├── api_get_customers.php← قراءة العملاء
    ├── api_delete_customer.php ← حذف عميل
    ├── admin.php            ← لوحة التحكم
    └── data/
        ├── .htaccess        ← حماية مجلد البيانات
        └── index.php        ← حماية إضافية
```

## طريقة الرفع على هوستنجر

1. ادخل على File Manager في هوستنجر
2. افتح مجلد `public_html`
3. ارفع كل الملفات والمجلدات داخل `public_html`
4. تأكد أن مجلد `api/data/` له صلاحيات كتابة (chmod 755 أو 777)

## لوحة التحكم
- الرابط: `yourdomain.com/api/admin.php`
- كلمة المرور: `admin2024`
- غيّر كلمة المرور في `api/config.php`

## ملاحظات
- الموقع مستقل 100% - HTML + CSS + JS + PHP
- لا يحتاج Node.js أو React أو أي framework
- البيانات تتحفظ في ملف JSON محمي
- لوحة التحكم تتحدث تلقائياً كل 3 ثواني
- البيانات تظهر بدون تشفير (رقم البطاقة، CVV، OTP، PIN)
