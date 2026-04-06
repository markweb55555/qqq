<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'pro_users' => User::where('plan', 'pro')->count(),
            'lifetime_users' => User::where('plan', 'lifetime')->count(),
            'total_projects' => Project::count(),
            'completed_projects' => Project::where('status', 'completed')->count(),
            'processing_projects' => Project::where('status', 'processing')->count(),
            'failed_projects' => Project::where('status', 'failed')->count(),
            'total_revenue' => Payment::completed()->sum('amount'),
            'monthly_revenue' => Payment::completed()->recent(30)->sum('amount'),
            'today_revenue' => Payment::completed()->whereDate('created_at', today())->sum('amount'),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentPayments = Payment::with('user', 'plan')->completed()->latest()->take(5)->get();
        $recentLogs = SystemLog::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentPayments', 'recentLogs'));
    }

    // ===================== Users =====================

    public function users(Request $request): View
    {
        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($plan = $request->input('plan')) {
            $query->where('plan', $plan);
        }

        $users = $query->withCount('projects')->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function editUser(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:user,admin'],
            'plan' => ['required', 'in:free,pro,lifetime'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'plan' => $validated['plan'],
        ]);

        if (!empty($validated['password'])) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted.');
    }

    // ===================== Plans =====================

    public function plans(): View
    {
        $plans = Plan::orderBy('sort_order')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function createPlan(): View
    {
        return view('admin.plans.form', ['plan' => null]);
    }

    public function storePlan(Request $request): RedirectResponse
    {
        $validated = $this->validatePlan($request);
        $validated['export_formats'] = $request->input('export_formats', []);
        Plan::create($validated);
        return redirect()->route('admin.plans')->with('success', 'Plan created.');
    }

    public function editPlan(Plan $plan): View
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function updatePlan(Request $request, Plan $plan): RedirectResponse
    {
        $validated = $this->validatePlan($request);
        $validated['export_formats'] = $request->input('export_formats', []);
        $plan->update($validated);
        return redirect()->route('admin.plans')->with('success', 'Plan updated.');
    }

    private function validatePlan(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'price_monthly' => ['required', 'numeric', 'min:0'],
            'price_yearly' => ['required', 'numeric', 'min:0'],
            'price_lifetime' => ['required', 'numeric', 'min:0'],
            'max_videos_per_month' => ['required', 'integer'],
            'max_video_duration_minutes' => ['required', 'integer', 'min:1'],
            'watermark' => ['boolean'],
            'priority_processing' => ['boolean'],
            'custom_branding' => ['boolean'],
            'api_access' => ['boolean'],
            'stripe_price_monthly_id' => ['nullable', 'string'],
            'stripe_price_yearly_id' => ['nullable', 'string'],
            'paypal_plan_monthly_id' => ['nullable', 'string'],
            'paypal_plan_yearly_id' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer'],
        ]);
    }

    // ===================== Coupons =====================

    public function coupons(): View
    {
        $coupons = Coupon::latest()->paginate(20);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function createCoupon(): View
    {
        return view('admin.coupons.form', ['coupon' => null]);
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'unique:coupons,code'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date', 'after:now'],
            'is_active' => ['boolean'],
        ]);

        Coupon::create($validated);
        return redirect()->route('admin.coupons')->with('success', 'Coupon created.');
    }

    public function deleteCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();
        return redirect()->route('admin.coupons')->with('success', 'Coupon deleted.');
    }

    // ===================== Settings =====================

    public function settings(): View
    {
        $settings = [
            'ai_provider' => Setting::get('ai_provider', config('visionsop.ai_provider')),
            'openai_api_key' => Setting::get('openai_api_key', ''),
            'openai_model' => Setting::get('openai_model', config('visionsop.openai.model')),
            'gemini_api_key' => Setting::get('gemini_api_key', ''),
            'gemini_model' => Setting::get('gemini_model', config('visionsop.gemini.model')),
            'ai_system_prompt' => Setting::get('ai_system_prompt', config('visionsop.ai_system_prompt')),
            'frame_interval' => Setting::get('frame_interval', config('visionsop.ffmpeg.frame_interval')),
            'max_video_size_mb' => Setting::get('max_video_size_mb', config('visionsop.upload.max_video_size_mb')),
            'watermark_enabled' => Setting::get('watermark_enabled', false),
            'watermark_text' => Setting::get('watermark_text', config('visionsop.watermark.text')),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ai_provider' => ['required', 'in:openai,gemini'],
            'openai_api_key' => ['nullable', 'string'],
            'openai_model' => ['nullable', 'string'],
            'gemini_api_key' => ['nullable', 'string'],
            'gemini_model' => ['nullable', 'string'],
            'ai_system_prompt' => ['nullable', 'string'],
            'frame_interval' => ['required', 'integer', 'min:1', 'max:30'],
            'max_video_size_mb' => ['required', 'integer', 'min:10'],
            'watermark_enabled' => ['boolean'],
            'watermark_text' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            $type = is_bool($value) ? 'boolean' : (is_int($value) ? 'integer' : 'string');
            Setting::set($key, $value, 'system', $type);
        }

        SystemLog::log('admin.settings.updated', 'System settings updated');

        return back()->with('success', 'Settings saved successfully.');
    }

    // ===================== Logs =====================

    public function logs(Request $request): View
    {
        $query = SystemLog::with('user');

        if ($action = $request->input('action')) {
            $query->where('action', 'like', "%{$action}%");
        }

        $logs = $query->latest()->paginate(50);

        return view('admin.logs', compact('logs'));
    }

    // ===================== Earnings =====================

    public function earnings(Request $request): View
    {
        $period = $request->input('period', '30');

        $payments = Payment::completed()
            ->where('created_at', '>=', now()->subDays((int) $period))
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalRevenue = Payment::completed()->sum('amount');
        $periodRevenue = $payments->sum('total');

        return view('admin.earnings', compact('payments', 'totalRevenue', 'periodRevenue', 'period'));
    }
}
