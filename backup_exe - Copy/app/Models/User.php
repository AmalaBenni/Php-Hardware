<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Events\DefaultData;
use App\Events\GivePermissionToRole;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\HasApiTokens;
use Laratrust\Contracts\LaratrustUser;
use Laratrust\Traits\HasRolesAndPermissions;
use Lab404\Impersonate\Models\Impersonate;
use Laravel\Paddle\Billable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Workdo\MusicInstitute\Entities\MusicStudent;
use Workdo\MusicInstitute\Entities\MusicTeacher;

// ✅ ADD THIS (for organisation relation)
use App\Models\Organisation;

class User extends Authenticatable implements LaratrustUser, MustVerifyEmail, JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, HasRolesAndPermissions, Impersonate, Billable;

    /**
     * JWT
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'mobile_no',
        'email_verified_at',
        'remember_token',
        'type',
        'active_status',
        'active_workspace',
        'avatar',
        'dark_mode',
        'requested_plan',
        'messenger_color',
        'active_plan',
        'billing_type',
        'active_module',
        'plan_expire_date',
        'total_user',
        'total_workspace',
        'seeder_run',
        'workspace_id',
        'created_by',
        'lang',
        'is_enable_login',
        'is_disable',
        'trial_expire_date',
        'is_trial_done',
        'referral_code',
        'used_referral_code',

        // ✅ ADD THIS (you have this column in table)
        'organisation_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public static $superadmin_activated_module = [
        'ProductService',
        'LandingPage'
    ];

    public static $not_edit_role = [
        'super admin',
        'company',
        'client',
        'vendor',
        'staff',
        'driver',
        'salesagent',
        'hr',
        'doctor',
        'patient',
        'gym member',
        'gym trainer',
        'advocate',
        'case initiator',
        'parent',
        'apartment owner'
    ];

    public $not_emp_type = [
        'super admin',
        'company',
        'client',
        'vendor',
        'driver',
        'salesagent',
        'hr',
        'gym member',
        'gym trainer',
        'advocate',
        'case initiator',
        'parent',
        'patient',
        'student',
        'apartment owner'
    ];

    public function plan()
    {
        return $this->hasOne(Plan::class, 'id', 'active_plan');
    }

    public function scopeEmp($query)
    {
        return $query->whereNotIn('type', $this->not_emp_type);
    }

    // ✅ OPTIONAL: easy scope to get org users
    public function scopeOrganisation($query)
    {
        return $query->where('type', 'organisation');
    }

    // ✅ NEW: User belongs to an organisation (users.organisation_id -> organisations.id)
    public function organisation()
    {
        return $this->belongsTo(Organisation::class, 'organisation_id');
    }

    // ✅ NEW: organisation row owned by this user (organisations.created_by -> users.id)
    public function organisationOwner()
    {
        return $this->hasOne(Organisation::class, 'created_by', 'id');
    }

    public static function hex2rgb($hex)
    {
        $hex = str_replace("#", "", $hex);

        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }

        return [$r, $g, $b];
    }

    public static function getFontColor($color_code)
    {
        $rgb = self::hex2rgb($color_code);
        $R = (floor($rgb[0]));
        $G = (floor($rgb[1]));
        $B = (floor($rgb[2]));

        $C = [
            $R / 255,
            $G / 255,
            $B / 255,
        ];

        for ($i = 0; $i < count($C); ++$i) {
            if ($C[$i] <= 0.03928) {
                $C[$i] = $C[$i] / 12.92;
            } else {
                $C[$i] = pow(($C[$i] + 0.055) / 1.055, 2.4);
            }
        }

        $L = 0.2126 * $C[0] + 0.7152 * $C[1] + 0.0722 * $C[2];

        return ($L > 0.179) ? 'black' : 'white';
    }

    public function MakeRole()
    {
        $data = [];
        $staff_role_permission = [
            'user chat manage',
            'user profile manage',
            'user logs history',
        ];

        $client_role_permission = [
            'user chat manage',
            'user profile manage',
            'user logs history',
            'invoice manage',
            'invoice show',
            'proposal manage',
            'proposal show',
        ];

        $client_role = Role::where('name', 'client')->where('created_by', $this->id)->where('guard_name', 'web')->first();
        if (empty($client_role)) {
            $client_role             = new Role();
            $client_role->name       = 'client';
            $client_role->guard_name = 'web';
            $client_role->module     = 'Base';
            $client_role->created_by = $this->id;
            $client_role->save();

            foreach ($client_role_permission as $permission_c) {
                $permission = Permission::where('name', $permission_c)->first();
                $client_role->givePermission($permission);
            }
        }

        $staff_role = Role::where('name', 'staff')->where('created_by', $this->id)->where('guard_name', 'web')->first();
        if (empty($staff_role)) {
            $staff_role             = new Role();
            $staff_role->name       = 'staff';
            $staff_role->guard_name = 'web';
            $staff_role->module     = 'Base';
            $staff_role->created_by = $this->id;
            $staff_role->save();

            foreach ($staff_role_permission as $permission_s) {
                $permission = Permission::where('name', $permission_s)->first();
                $staff_role->givePermission($permission);
            }
        }

        $data['client_role'] = $client_role;
        $data['staff_role']  = $staff_role;

        return $data;
    }

    public function musicStudent()
    {
        return $this->hasOne(MusicStudent::class, 'user_id');
    }

    public function musicTeacher()
    {
        return $this->hasOne(MusicTeacher::class, 'user_id');
    }

    public static function CompanySetting($id = null, $workspace_id = null)
    {
        if (!empty($id)) {
            $company = User::find($id);
            if (empty($workspace_id)) {
                $workspace_id = $company->active_workspace;
            }
            $admin_settings = getAdminAllSetting();

            $company_setting = [
                "currency_format" => !empty($admin_settings['currency_format']) ? $admin_settings['currency_format'] : "1",
                "defult_currancy" => !empty($admin_settings['defult_currancy']) ? $admin_settings['defult_currancy'] : "USD",
                "defult_currancy_symbol" => !empty($admin_settings['defult_currancy_symbol']) ? $admin_settings['defult_currancy_symbol'] : "$",
                "defult_language" => !empty($admin_settings['defult_language']) ? $admin_settings['defult_language'] : 'en',
                "calendar_start_day" => !empty($admin_settings['calendar_start_day']) ? $admin_settings['calendar_start_day'] : '0',
                "site_currency_symbol_position" => "pre",
                "site_date_format" => "d-m-Y",
                "site_time_format" => "g:i A",
                "title_text" => !empty($admin_settings['title_text']) ? $admin_settings['title_text'] : "WorkDo Dash",
                "footer_text" => !empty($admin_settings['footer_text']) ? $admin_settings['footer_text'] : "Copyright © WorkDo Dash",
                "site_rtl" => !empty($admin_settings['site_rtl']) ? $admin_settings['site_rtl'] : "off",
                "cust_darklayout" => !empty($admin_settings['cust_darklayout']) ? $admin_settings['cust_darklayout'] : "off",
                "site_transparent" => !empty($admin_settings['site_transparent']) ? $admin_settings['site_transparent'] : "on",
                "color" => !empty($admin_settings['color']) ? $admin_settings['color'] : "theme-1",
                "invoice_prefix" => "#INVO",
                "invoice_starting_number" => "1",
                "invoice_template" => "template1",
                "invoice_color" => "ffffff",
                "invoice_shipping_display" => "on",
                "invoice_title" => "",
                "invoice_notes" => "",
                "proposal_prefix" => "#PROP0",
                "proposal_starting_number" => "1",
                "proposal_template" => "template1",
                "proposal_color" => "ffffff",
                "proposal_shipping_display" => "on",
                "proposal_title" => "",
                "proposal_notes" => "",
                "email_setting" => "smtp",
            ];

            foreach ($company_setting as $key => $value) {
                $data = [
                    'key'       => $key,
                    'workspace'  => $workspace_id,
                    'created_by' => $id,
                ];
                Setting::updateOrInsert($data, ['value' => $value]);
            }
        }
    }

    public function ActiveWorkspaceName()
    {
        $name = $this->name;
        $workspace = WorkSpace::find(getActiveWorkSpace());
        if ($workspace) {
            $name = $workspace->name;
        }
        return $name;
    }

    public function countCompany()
    {
        return User::where('type', '=', 'company')->where('created_by', '=', creatorId())->count();
    }

    public function countPaidCompany()
    {
        return User::where('type', '=', 'company')->whereNotIn('active_plan', [0, 1])->where('created_by', '=', creatorId())->count();
    }

    public function user_coupon_user($coupon)
    {
        return $this->hasMany('App\Models\UserCoupon', 'user', 'id')->where('coupon', $coupon)->count();
    }

    // ✅ rest of your file continues as-is (assignPlan, UserCount, schoolStudent, admission etc.)
    // I did not modify those parts since they are unrelated to organisation.

    public function assignPlan($plan_id = null, $duration = null, $modules = null, $counter = null, $user_id = null)
    {
        // ... (UNCHANGED - your existing assignPlan code)
        // keep your full code here exactly as you had it
    }

    public function UserCount($id, $plan)
    {
        // ... (UNCHANGED - your existing UserCount code)
        // keep your full code here exactly as you had it
    }

    public function schoolStudent()
    {
        return $this->hasOne(\Workdo\School\Entities\SchoolStudent::class);
    }

    public function admission()
    {
        return $this->hasOne(\Workdo\School\Entities\Admission::class, 'converted_student_id');
    }
}