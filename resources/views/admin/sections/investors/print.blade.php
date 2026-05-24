<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>تقرير المستثمرين</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            direction: rtl;
            text-align: right;
            background: #fff;
            color: #000;
        }
        h3 {
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #444;
            padding: 4px 6px;
        }
        th {
            background-color: #f0f0f0;
        }
        .text-center { text-align: center; }

        @media print {
            @page {
                size: A4 landscape; /* أفقي */
                margin: 10mm;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <h3>تقرير المستثمرين</h3>
    <table>
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th>الاسم</th>
                <th>الهاتف</th>
                <th>البريد</th>
                <th>الحالة</th>
                <th>تاريخ الإنشاء</th>
            </tr>
        </thead>
        <tbody>
            @forelse($investors as $investor)
                <tr>
                    <td class="text-center">{{ $investor->id }}</td>
                    <td>{{ $investor->name }}</td>
                    <td>{{ $investor->phone }}</td>
                    <td>{{ $investor->email }}</td>
                    <td>
                        @if($investor->status === 'active')
                            نشط
                        @elseif($investor->status === 'inactive')
                            متوقف
                        @else
                            مغلق
                        @endif
                    </td>
                    <td>{{ optional($investor->created_at)->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد بيانات</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
