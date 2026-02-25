<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function __construct()
    {
        // keep existing logic (2FA) but only if installed + module helper exists
        if (file_exists(storage_path() . "/installed")) {
            if (function_exists('module_is_active') && module_is_active('GoogleAuthentication')) {
                $this->middleware('2fa')->only(['Dashboard']);
            }
        }
    }

    public function index()
    {
        if (Auth::check()) {
            return redirect('dashboard');
        }

        if (!file_exists(storage_path() . "/installed")) {
            header('location:install');
            die;
        }

        // Keep existing landing/marketplace logic (no DB tables removed here)
        if (function_exists('admin_setting') && admin_setting('landing_page') == 'on') {
            if (function_exists('module_is_active') && module_is_active('LandingPage')) {
                return view('landingpage::layouts.landingpage');
            }

            return view('marketplace.landing');
        }

        return redirect('login');
    }

    public function Dashboard()
    {
        if (!Auth::check()) {
            // your old code was redirect()->route('start'); keeping it may fail if route not exists
            return redirect()->route('login');
        }

        $authUser = Auth::user();

        /**
         * SUPER ADMIN DASHBOARD
         * Remove ONLY: orders / plans / addons related DB calls
         * Keep: existing dashboard view + existing user count methods if present
         */
        if ($authUser->type == 'super admin' || $authUser->type == 'superadmin') {

            // Keep "update wizard" check ONLY if module system exists.
            // If you removed modules, this will safely skip.
            try {
                if (class_exists(\App\Facades\ModuleFacade::class) && class_exists(\Illuminate\Support\Facades\File::class)) {
                    $ranMigrations = DB::table('migrations')->pluck('migration');

                    $modules = \App\Facades\ModuleFacade::allModules();

                    $migrationFiles = collect(\Illuminate\Support\Facades\File::glob(database_path('migrations/*.php')))
                        ->map(function ($path) {
                            return \Illuminate\Support\Facades\File::name($path);
                        });

                    foreach ($modules as $module) {
                        $directory = "packages/workdo/" . $module->name . "/src/Database/Migrations";

                        $files = collect(\Illuminate\Support\Facades\File::glob("{$directory}/*.php"))
                            ->map(function ($path) {
                                return \Illuminate\Support\Facades\File::name($path);
                            });

                        $migrationFiles = $migrationFiles->merge($files);
                    }

                    $pendingMigrations = $migrationFiles->diff($ranMigrations);

                    if (count($pendingMigrations) > 0 && \Route::has('LaravelUpdater::welcome')) {
                        return redirect()->route('LaravelUpdater::welcome');
                    }
                }
            } catch (\Throwable $e) {
                // ignore updater issues in your minimal DB setup
            }

            // Keep counts that come from User model methods (no orders/plans/addons)
            $user = $authUser;

            $user['total_user'] = method_exists($user, 'countCompany') ? (int) $user->countCompany() : 0;
            $user['total_paid_user'] = method_exists($user, 'countPaidCompany') ? (int) $user->countPaidCompany() : 0;

            // REMOVED: plans/orders/addons stats
            $user['total_plans'] = 0;
            $user['popular_plan'] = null;

            // dashboard view expects chartData variable, so send empty safe data
            $chartData = ['label' => [], 'data' => []];

            return view('dashboard.dashboard', compact('user', 'chartData'));
        }

        /**
         * OTHER USERS (company/organisation/user)
         * Keep your existing menu logic as-is.
         */
        $user = $authUser;

        try {
            $menu = new \App\Classes\Menu($user);
            event(new \App\Events\CompanyMenuEvent($menu));
            $menu_items = $menu->menu;

            $dashboardItem = collect($menu_items)->first(function ($item) {
                return isset($item['parent']) && $item['parent'] === 'dashboard';
            });

            if ($dashboardItem) {
                $route = isset($dashboardItem['route']) ? $dashboardItem['route'] : null;
                if ($route && \Route::has($route)) {
                    return redirect()->route($route);
                }
            }
        } catch (\Throwable $e) {
            // If menu system breaks in the trimmed project, fall back safely.
        }

        // Keep your existing fallback view (this likely exists in your project)
        return view('dashboard');
    }
}
