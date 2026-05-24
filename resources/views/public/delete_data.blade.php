<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حذف البيانات الشخصية</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: sans-serif; line-height: 1.8; padding: 20px; background: #f7f7f7; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        h1, h2 { color: #333; }
        .box { background: #fafafa; border-radius: 6px; padding: 15px; margin-top: 15px; border: 1px solid #e0e0e0; }
    </style>
</head>
<body>
<div class="container">
    <h1>طلب حذف البيانات</h1>
    <p>
        يمكنك من خلال هذه الصفحة طلب حذف بياناتك الشخصية أو بيانات نشاطك التجاري المخزنة لدينا
        في تطبيق [اسم التطبيق]، مع العلم أننا قد نحتاج للاحتفاظ ببعض البيانات إذا كان ذلك مطلوبًا
        قانونيًا أو لأغراض محاسبية.
    </p>

    <div class="box">
        <h2>طريقة طلب حذف البيانات</h2>
        <ol>
            <li>أرسل رسالة إلى البريد الإلكتروني: <strong>hossamostafa1000000@gmail.com</strong>.</li>
            <li>اكتب في عنوان الرسالة: <strong>طلب حذف بيانات</strong>.</li>
            <li>اذكر بوضوح البيانات التي ترغب في حذفها، مثل:
                <ul>
                    <li>بيانات الحساب (الاسم، رقم الهاتف، البريد الإلكتروني).</li>
                    <li>بيانات الطلبات القديمة.</li>
                    <li>أي بيانات أخرى ترغب في حذفها.</li>
                </ul>
            </li>
        </ol>
        <p>
            سنقوم بمراجعة طلبك والرد عليك في أقرب وقت ممكن، وفي حال تعذر حذف بعض البيانات بالكامل
            (لأسباب نظامية أو قانونية) سيتم توضيح ذلك لك.
        </p>
    </div>

    <p>
        للاطلاع على مزيد من التفاصيل عن كيفية استخدام بياناتك، يرجى مراجعة
        <a href="{{ route('privacy_policy') }}">سياسة الخصوصية</a>.
    </p>
</div>
</body>
</html>
