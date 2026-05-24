<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ComparePair;
use App\Models\Device;
use App\Models\File;
use App\Models\Image;
use App\Models\Item;
use App\Models\NewsArticle;
use App\Models\PatientCase;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class AdminHomeController extends Controller
{


public function index()
{
    // ===== Helper لعدد تقريبي من جدول =====
    $approxCount = function (string $table) {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        return Cache::remember("admin.approx_count.$table", 600, function () use ($table) {
            $driver = DB::getDriverName();

            if ($driver === 'mysql') {
                $row = DB::selectOne(
                    'SELECT TABLE_ROWS FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? LIMIT 1',
                    [$table]
                );

                return (int) ($row->TABLE_ROWS ?? 0);
            }

            return (int) DB::table($table)->count();
        });
    };

    // ===== Totals أساسية (counts) =====
    $totals = Cache::remember('admin.dashboard.totals.octopus', 600, function () use ($approxCount) {
        return [
            // تمويل / استثمار
            'investors'    => $approxCount('investors'),
            'investments'  => $approxCount('investments'),
            'deals'        => $approxCount('deals'),
            'returns'      => $approxCount('return_payments'),
            'transactions' => $approxCount('transactions'),

            // شغل التوريدات
            'suppliers'     => $approxCount('suppliers'),
            'customers'     => $approxCount('customers'),
            'items'         => $approxCount('items'),
            'accounts'      => $approxCount('accounts'),
            'daily_entries' => $approxCount('daily_entries'),
        ];
    });

    // ===== أرقام مالية أساسية (تمويل / استثمار) =====
    $money = Cache::remember('admin.dashboard.money.octopus', 600, function () {
        $totalInvested = Schema::hasTable('investments')
            ? (float) DB::table('investments')->sum('amount_paid')
            : 0.0;

        $activeInvestments = Schema::hasTable('investments')
            ? (int) DB::table('investments')
                ->whereIn('status', ['active', 'partially_returned'])
                ->count()
            : 0;

        $totalCapitalReturned = Schema::hasTable('return_payments')
            ? (float) DB::table('return_payments')
                ->where('status', 'approved')
                ->sum('capital_amount')
            : 0.0;

        $totalProfitPaid = Schema::hasTable('return_payments')
            ? (float) DB::table('return_payments')
                ->where('status', 'approved')
                ->sum('profit_amount')
            : 0.0;

        $openDeals = Schema::hasTable('deals')
            ? (int) DB::table('deals')
                ->whereIn('status', ['open', 'active'])
                ->count()
            : 0;

        // رأس مال المستثمرين الحالي (استثمارات - رأس مال مسترد)
        $currentInvestorsCapital = $totalInvested - $totalCapitalReturned;

        return compact(
            'totalInvested',
            'activeInvestments',
            'totalCapitalReturned',
            'totalProfitPaid',
            'openDeals',
            'currentInvestorsCapital'
        );
    });

    // ===== أرقام شغل التوريدات (مبيعات / مشتريات / ضرائب / مخزون / أرصدة حسابات) =====
    // ===== أرقام شغل التوريدات (مبيعات / مشتريات / ضرائب / مخزون / أرصدة حسابات) =====
$tradeStats = Cache::remember('admin.dashboard.trade.octopus', 600, function () {
    if (!Schema::hasTable('daily_entries')) {
        return [
            'totalSales'         => 0.0,
            'totalSalesReturns'  => 0.0,
            'netSales'           => 0.0,
            'totalPurchases'     => 0.0,
            'totalExpenses'      => 0.0,
            'totalSalesTax'      => 0.0,
            'totalPurchaseTax'   => 0.0,
            'accountsBalance'    => 0.0,
            'inventoryValue'     => 0.0,
        ];
    }

    // نختار عمود المبلغ اللي هنشتغل عليه
    // الأول: لو عندك total_amount نستخدمه
    // لو لأ: نجرب amount
    $amountColumn = null;
    if (Schema::hasColumn('daily_entries', 'total_amount')) {
        $amountColumn = 'total_amount';
    } elseif (Schema::hasColumn('daily_entries', 'amount')) {
        $amountColumn = 'amount';
    }

    // هل في عمود ضريبة ولا لأ؟
    $hasTaxColumn = Schema::hasColumn('daily_entries', 'tax_amount');

    // لو مفيش ولا عمود مبلغ → هنرجع أصفار بس من غير Errors
    if (!$amountColumn) {
        return [
            'totalSales'         => 0.0,
            'totalSalesReturns'  => 0.0,
            'netSales'           => 0.0,
            'totalPurchases'     => 0.0,
            'totalExpenses'      => 0.0,
            'totalSalesTax'      => 0.0,
            'totalPurchaseTax'   => 0.0,
            'accountsBalance'    => 0.0,
            'inventoryValue'     => 0.0,
        ];
    }

    // إجمالي مبيعات
    $totalSales = (float) DB::table('daily_entries')
        ->where('kind', 'sale')
        ->sum($amountColumn);

    // إجمالي مرتجعات بيع
    $totalSalesReturns = (float) DB::table('daily_entries')
        ->where('kind', 'sale_return')
        ->sum($amountColumn);

    $netSales = $totalSales - $totalSalesReturns;

    // إجمالي مشتريات
    $totalPurchases = (float) DB::table('daily_entries')
        ->where('kind', 'purchase')
        ->sum($amountColumn);

    // إجمالي مصروفات
    $totalExpenses = (float) DB::table('daily_entries')
        ->where('kind', 'expense')
        ->sum($amountColumn);

    // ضريبة مبيعات (لو العمود موجود)
    $totalSalesTax = $hasTaxColumn
        ? (float) DB::table('daily_entries')
            ->where('kind', 'sale')
            ->sum('tax_amount')
        : 0.0;

    // ضريبة مشتريات (لو العمود موجود)
    $totalPurchaseTax = $hasTaxColumn
        ? (float) DB::table('daily_entries')
            ->where('kind', 'purchase')
            ->sum('tax_amount')
        : 0.0;

    // رصيد الحسابات (بنك / خزنة / عهد)
    $accountsBalance = 0.0;
    if (Schema::hasTable('accounts') && Schema::hasColumn('accounts', 'current_balance')) {
        $accountsBalance = (float) DB::table('accounts')->sum('current_balance');
    }

    // قيمة تقريبية للمخزون (لو جدول الأصناف اليومية موجود)
   // قيمة تقريبية للمخزون (لو جدول الأصناف اليومية موجود وبالـ columns اللي محتاجينها)
$inventoryValue = 0.0;

if (
    Schema::hasTable('daily_entry_items')
    && Schema::hasColumn('daily_entry_items', 'quantity')
    && Schema::hasColumn('daily_entry_items', 'line_total')
) {
    $row = DB::table('daily_entry_items')
        ->join('daily_entries', 'daily_entries.id', '=', 'daily_entry_items.daily_entry_id')
        ->selectRaw("
            SUM(CASE WHEN daily_entries.kind = 'purchase' THEN daily_entry_items.quantity ELSE 0 END) AS purchased_qty,
            SUM(CASE WHEN daily_entries.kind = 'sale' THEN daily_entry_items.quantity ELSE 0 END)      AS sold_qty,
            SUM(CASE WHEN daily_entries.kind = 'purchase' THEN daily_entry_items.line_total ELSE 0 END) AS purchase_value
        ")
        ->first();

    if ($row && $row->purchased_qty > 0 && $row->purchase_value > 0) {
        $avgCost    = $row->purchase_value / $row->purchased_qty;
        $qtyBalance = $row->purchased_qty - $row->sold_qty;
        if ($qtyBalance > 0) {
            $inventoryValue = $qtyBalance * $avgCost;
        }
    }
}


    return [
        'totalSales'         => $totalSales,
        'totalSalesReturns'  => $totalSalesReturns,
        'netSales'           => $netSales,
        'totalPurchases'     => $totalPurchases,
        'totalExpenses'      => $totalExpenses,
        'totalSalesTax'      => $totalSalesTax,
        'totalPurchaseTax'   => $totalPurchaseTax,
        'accountsBalance'    => $accountsBalance,
        'inventoryValue'     => $inventoryValue,
    ];
});


    // ===== أحدث الاستثمارات + الاستردادات =====
    $latest = Cache::remember('admin.dashboard.latest.octopus', 300, function () {
        $out = [
            'investments'      => collect(),
            'returns_pending'  => collect(),
            'returns_approved' => collect(),
        ];

        // أحدث الاستثمارات
        if (Schema::hasTable('investments') && Schema::hasTable('investors')) {
            $out['investments'] = DB::table('investments')
                ->join('investors', 'investors.id', '=', 'investments.investor_id')
                ->select(
                    'investments.id',
                    'investments.amount_paid',
                    'investments.status',
                    'investments.created_at',
                    'investors.name as investor_name'
                )
                ->orderByDesc('investments.created_at')
                ->limit(5)
                ->get();
        }

        // أحدث الاستردادات (معلقة ومعتمدة)
        if (Schema::hasTable('return_payments') && Schema::hasTable('investors')) {
            $cols = [
                'return_payments.id',
                'return_payments.investment_id',
                'return_payments.capital_amount',
                'return_payments.profit_amount',
                'return_payments.status',
                'return_payments.return_date',
                'return_payments.created_at',
                'investors.name as investor_name',
            ];

            $out['returns_pending'] = DB::table('return_payments')
                ->leftJoin('investors', 'investors.id', '=', 'return_payments.investor_id')
                ->select($cols)
                ->where('return_payments.status', 'pending')
                ->orderByDesc('return_payments.created_at')
                ->limit(5)
                ->get();

            $out['returns_approved'] = DB::table('return_payments')
                ->leftJoin('investors', 'investors.id', '=', 'return_payments.investor_id')
                ->select($cols)
                ->where('return_payments.status', 'approved')
                ->orderByDesc('return_payments.return_date')
                ->limit(5)
                ->get();
        }

        return $out;
    });

    // ===== Time-series (30 يوم): تمويل داخلي/خارجي =====
    [$labels, $series] = Cache::remember('admin.dashboard.series.30d.octopus', 600, function () {
        $days  = 30;
        $today = now('UTC')->startOfDay();
        $start = $today->copy()->subDays($days - 1);

        $labels = [];
        for ($i = 0; $i < $days; $i++) {
            $labels[] = $start->copy()->addDays($i)->format('Y-m-d');
        }

        $series = [
            'invested' => array_fill(0, $days, 0),
            'paid_out' => array_fill(0, $days, 0),
        ];

        // مبالغ داخلة (استثمارات)
        if (Schema::hasTable('investments')) {
            $rows = DB::table('investments')
                ->selectRaw('DATE(created_at) as d, SUM(amount_paid) as s')
                ->whereNotNull('created_at')
                ->where('created_at', '>=', $start)
                ->groupBy('d')
                ->pluck('s', 'd');

            foreach ($rows as $date => $sum) {
                $diff  = Carbon::parse($date)->startOfDay()->diffInDays($start, false);
                $index = (int) abs($diff);
                if ($index >= 0 && $index < $days) {
                    $series['invested'][$index] = (float) $sum;
                }
            }
        }

        // مبالغ خارجة (رأس مال + أرباح معتمدة)
        if (Schema::hasTable('return_payments')) {
            $rows = DB::table('return_payments')
                ->selectRaw('DATE(return_date) as d, SUM(capital_amount + profit_amount) as s')
                ->where('status', 'approved')
                ->whereNotNull('return_date')
                ->where('return_date', '>=', $start)
                ->groupBy('d')
                ->pluck('s', 'd');

            foreach ($rows as $date => $sum) {
                $diff  = Carbon::parse($date)->startOfDay()->diffInDays($start, false);
                $index = (int) abs($diff);
                if ($index >= 0 && $index < $days) {
                    $series['paid_out'][$index] = (float) $sum;
                }
            }
        }

        return [$labels, $series];
    });

    // ===== Time-series (30 يوم): مبيعات / مشتريات / مصروفات =====
    [$tradeLabels, $tradeSeries] = Cache::remember('admin.dashboard.tradeSeries.30d.octopus', 600, function () {
        $days  = 30;
        $today = now('UTC')->startOfDay();
        $start = $today->copy()->subDays($days - 1);

        $labels = [];
        for ($i = 0; $i < $days; $i++) {
            $labels[] = $start->copy()->addDays($i)->format('Y-m-d');
        }

        $series = [
            'sales'     => array_fill(0, $days, 0),
            'purchases' => array_fill(0, $days, 0),
            'expenses'  => array_fill(0, $days, 0),
        ];

        if (Schema::hasTable('daily_entries')) {
            $rows = DB::table('daily_entries')
                ->selectRaw('DATE(entry_date) as d, kind, SUM(total_amount) as s')
                ->whereNotNull('entry_date')
                ->where('entry_date', '>=', $start)
                ->whereIn('kind', ['sale', 'purchase', 'expense'])
                ->groupBy('d', 'kind')
                ->get();

            foreach ($rows as $row) {
                $index = (int) $start->diffInDays(Carbon::parse($row->d)->startOfDay(), false);
                if ($index < 0 || $index >= $days) {
                    continue;
                }

                if ($row->kind === 'sale') {
                    $series['sales'][$index] = (float) $row->s;
                } elseif ($row->kind === 'purchase') {
                    $series['purchases'][$index] = (float) $row->s;
                } elseif ($row->kind === 'expense') {
                    $series['expenses'][$index] = (float) $row->s;
                }
            }
        }

        return [$labels, $series];
    });

    // ===== أعلى المستثمرين (حسب مجموع الاستثمارات آخر 30 يوم) =====
    $topInvestors = Cache::remember('admin.dashboard.topInvestors.30d', 600, function () {
        if (!Schema::hasTable('investments') || !Schema::hasTable('investors')) {
            return collect();
        }

        $from = now('UTC')->subDays(30);

        return DB::table('investments')
            ->join('investors', 'investors.id', '=', 'investments.investor_id')
            ->select(
                'investments.investor_id',
                'investors.name',
                DB::raw('COUNT(*) as investments_count'),
                DB::raw('SUM(amount_paid) as total_invested')
            )
            ->where('investments.created_at', '>=', $from)
            ->groupBy('investments.investor_id', 'investors.name')
            ->orderByDesc('total_invested')
            ->limit(5)
            ->get();
    });

    $lowStockItems = Item::all()->filter(function ($item) {
    return $item->current_stock <= $item->minimum_qty;
});

    return view('admin.dashboard', compact(
        'totals',
        'money',
        'tradeStats',
        'latest',
        'labels',
        'series',
        'tradeLabels',
        'tradeSeries',
        'topInvestors',
        'lowStockItems',
    ));
}


    /**
     * Build 30-day series for Reviews / News / Articles (published only).
     * Returns: [labels[], series: ['reviews'=>[], 'news'=>[], 'articles'=>[]]]
     */
    private function contentSeries(int $days = 30): array
    {
        $start = Carbon::now('UTC')->subDays($days - 1)->startOfDay();
        $dates = collect(range(0, $days - 1))
                 ->map(fn($i)=>$start->copy()->addDays($i)->toDateString());

        $labels = $dates->map(fn($d)=>Carbon::parse($d)->format('m-d'))->values();

        $build = function(string $table) use ($start) {
            if (!Schema::hasTable($table)) return collect();
            return DB::table($table)
                ->selectRaw('DATE(published_at) as d, COUNT(*) as c')
                ->whereNotNull('published_at')
                ->where('published_at','<=', now('UTC'))
                ->when(Schema::hasColumn($table,'status'), function($q){
                    $q->whereRaw("TRIM(LOWER(status))='published'");
                })
                ->where('published_at','>=', $start)
                ->groupBy('d')
                ->pluck('c','d');
        };

        $mapToSeries = fn($counts)=>$dates->map(fn($d)=> (int) ($counts[$d] ?? 0))->values();

        $rev = $build('reviews');
        $nws = $build('news_articles');
        $art = $build('articles');

        $series = [
            'reviews'  => $mapToSeries($rev),
            'news'     => $mapToSeries($nws),
            'articles' => $mapToSeries($art),
        ];

        return [$labels->all(), $series];
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }


        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // public function allUsers()
    // {
    //     $users = User::select()->get();
    //     return view('admin.sections.users.users', compact('users'));
    // }

    // public function deleteUser($id)
    // {
    //     $user = User::where('id', $id)->firstOrFail();
    //     $user->delete();

    //     return redirect()->route('admin.user.index');
    //     return response()->json(['message' => 'User deleted successfully']);
    // }

    // public function storeUser(Request $request)
    // {
    //     $rules = [
    //         'name' => 'required|max:255',
    //         'email' => 'required|email|unique:users,email',
    //         'password' => 'required|min:8',
    //     ];
    //       $user = User::create([
    //         'name' => $request->name,
    //         'username' => $request->username,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //         'phone' => $request->phone,
    //         'type'=> 1
    //     ]);
        
    //     return redirect()->route('admin.user.index');
    // }

    public function sendNotificationByTopic()
    {
        $topic = 'all_users';
        $title = 'Test Notification';
        $body = 'This is a test notification sent to all users.';

        $message = [
            'title' => $title,
            'body' => $body,
        ];

        // Send the notification
        // $response = FCM::sendToTopic($topic, null, null, $message);
        return view('admin.sections.settings.push_notify');
        return response()->json([
            'status_code' => 200,
            'message' => 'Notification sent successfully',
            'response' => $response,
        ]);
    }
    public function sendNotificationToTopicPost(Request $request)
    {
        $projectId = 'wheely-ce695';

        $accessToken = $this->getAccessToken();

        if (!$accessToken) {
            return response()->json(["error" => "Failed to retrieve access token"], 500);
        }

        // if($request->type == 'new_branch'){
        //     Message::create([
        //         'title' => $request->head,
        //         'body' => $request->desc,
        //         'type' => $request->type,
        //         'table_id' => 1,
        //     ]);
        // }


        $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";

        $data = [
            "message" => [
                // "topic" => $request->topic,
                "topic" => 'wheely',
                "data" => [
                    'head' => $request->head,
                    'desc' => $request->desc,
                    'mtopic' => $request->mtopic,
                    // 'action' => $request->action,
                    'action' => 'open',
                    // 'url' => $request->url,
                    'url' => '',
                ],
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json'
        ])->post($url, $data);

        return redirect()->route('admin.send_notification_by_topic_get');
        return print_r($accessToken);
        return view('admin.sections.settings.push_notify');
        return $response->json();
    }
    public function getAccessToken(): ?string
    {
        $keyFilePath = storage_path('app/firebase/wheely-ce695-firebase-adminsdk-fbsvc-6c344f58e3.json');

        if (!file_exists($keyFilePath)) {
            return null;
        }

        $googleAuthUrl = "https://oauth2.googleapis.com/token";

        $serviceAccount = json_decode(file_get_contents($keyFilePath), true);

        $jwtHeader = base64_encode(json_encode(["alg" => "RS256", "typ" => "JWT"]));

        $iat = time();
        $exp = $iat + 3600;

        $jwtPayload = base64_encode(json_encode([
            "iss" => $serviceAccount["client_email"],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud" => $googleAuthUrl,
            "exp" => $exp,
            "iat" => $iat
        ]));

        $signature = "";
        openssl_sign("$jwtHeader.$jwtPayload", $signature, openssl_pkey_get_private($serviceAccount["private_key"]), OPENSSL_ALGO_SHA256);
        $jwtAssertion = "$jwtHeader.$jwtPayload." . base64_encode($signature);

        $response = Http::post($googleAuthUrl, [
            "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
            "assertion" => $jwtAssertion
        ]);

        return $response->json()["access_token"] ?? null;
    }
    

    public function allUsers()
{
    $users = User::query()
        ->with('roles:id,name')
        ->latest('id')
        ->paginate(20);

    return view('admin.sections.users.users', compact('users'));
}

public function createUser()
{
    $roles = Role::orderBy('name')->pluck('name','id'); // لعرض القائمة
    return view('admin.sections.users.create', compact('roles'));
}

public function storeUser(Request $request)
{
    $data = $request->validate([
        'name'     => ['required','string','max:255'],
        'username' => ['nullable','string','max:255', 'unique:users,username'],
        'email'    => ['required','email', 'unique:users,email'],
        'password' => ['required','string','min:8'],
        'phone'    => ['nullable','string','max:30'],
        'roles'    => ['array'], // ids
    ]);

    $user = User::create([
        'name'     => $data['name'],
        'username' => $data['username'] ?? null,
        'email'    => $data['email'],
        'password' => Hash::make($data['password']),
        'phone'    => $data['phone'] ?? null,
        'type'     => 1,
        'is_admin' => 1,
    ]);

    // إسناد الأدوار المختارة
    if (!empty($data['roles'])) {
        $roleNames = Role::whereIn('id',$data['roles'])->pluck('name')->all();
        $user->syncRoles($roleNames);
    }

    return redirect()->route('admin.user.index')->with('ok','تم إنشاء المستخدم وإسناد الأدوار');
}

public function editUser( $id)
{
        // dd('editUser OK', $user?->id, request()->route()->parameters());

     $user = User::findOrFail($id);
    $roles = Role::orderBy('name')->pluck('name','id');
    $userRoleIds = $user->roles()->pluck('id')->all();
    return view('admin.sections.users.edit', compact('user','roles','userRoleIds'));
}

public function updateUser(Request $request, $id)
{
        // dd('updateUser OK', $user?->id, request()->route()->parameters());

     $user = User::findOrFail($id);
    $data = $request->validate([
        'name'     => ['required','string','max:255'],
        'username' => ['nullable','string','max:255', Rule::unique('users','username')->ignore($user->id)],
        'email'    => ['required','email', Rule::unique('users','email')->ignore($user->id)],
        'password' => ['nullable','string','min:8'], // اختياري
        'phone'    => ['nullable','string','max:30'],
        'roles'    => ['array'],
    ]);

    $update = [
        'name'     => $data['name'],
        'username' => $data['username'] ?? null,
        'email'    => $data['email'],
        'phone'    => $data['phone'] ?? null,
    ];
    if (!empty($data['password'])) $update['password'] = Hash::make($data['password']);

    $user->update($update);

    // مزامنة الأدوار
    $roleNames = !empty($data['roles'])
        ? Role::whereIn('id',$data['roles'])->pluck('name')->all()
        : [];
    $user->syncRoles($roleNames);

    return redirect()->route('admin.user.index')->with('ok','تم تحديث المستخدم');
}

public function deleteUser(User $user)
{
    if (auth()->id() === $user->id) {
        return back()->with('err','لا يمكنك حذف نفسك.');
    }
    $user->delete();
    return redirect()->route('admin.user.index')->with('ok','تم حذف المستخدم');
}
}
