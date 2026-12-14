<?php

namespace Tests\Feature;

use App\Models\Otp;
use App\Models\Role;
use App\Models\RoleType;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MobileApiParityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $migrations = [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_05_29_121301_add_role_to_users_table.php',
            'database/migrations/2026_06_02_100001_create_role_types_table.php',
            'database/migrations/2026_06_02_100002_create_otps_table.php',
            'database/migrations/2026_06_02_100003_add_mobile_and_soft_deletes_to_users_table.php',
            'database/migrations/2026_06_02_100004_make_users_email_password_nullable.php',
            'database/migrations/2026_06_02_100005_update_otps_table_columns.php',
            'database/migrations/2026_06_10_140000_add_district_fields_to_users_and_fix_approved_by.php',
            'database/migrations/2026_06_10_150000_create_roles_table.php',
            'database/migrations/2026_06_10_150001_add_role_id_to_role_types_table.php',
            'database/migrations/2026_06_15_200000_add_purpose_and_user_id_to_otps_table.php',
            'database/migrations/2026_06_25_100000_add_scheme_to_users_table.php',
            'database/migrations/2026_06_27_212712_create_personal_access_tokens_table.php',
            'database/migrations/2026_07_20_122421_add_secure_id_to_users_table.php',
            'database/migrations/2026_09_18_120000_create_ews_stp_districts_table.php',
            'database/migrations/2026_09_18_130000_add_zone_columns_to_ews_builder_flats_and_users.php',
        ];

        // Also run minimal SQL tables needed for STP / PP / Role queries cleanly
        foreach ($migrations as $path) {
            if (file_exists(base_path($path))) {
                try {
                    Artisan::call('migrate', ['--path' => $path]);
                } catch (\Throwable $e) {
                    // Ignore partial column-specific ALTERs if prerequisite table isn't created
                }
            }
        }
    }

    private function createUserWithRole(string $roleSlug, array $attrs = []): User
    {
        $role = Role::firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug), 'description' => $roleSlug]);

        $user = User::create(array_merge([
            'name' => 'Test ' . $roleSlug,
            'email' => $roleSlug . '_' . uniqid() . '@example.com',
            'mobile' => '98' . str_pad((string) rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
            'password' => Hash::make('Secret@123'),
            'role' => $roleSlug,
            'role_id' => $role->id,
            'scheme' => 'EWS',
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ], $attrs));

        RoleType::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role_type' => $roleSlug,
            'role_id' => $role->id,
        ]);

        return $user->fresh('roleType');
    }

    public function test_stp_api_blocks_ews_developer_and_uses_ews_stp_login_purpose(): void
    {
        $dev = $this->createUserWithRole('ews_developer', ['mobile' => '9876543210', 'scheme' => 'EWS']);
        $stp = $this->createUserWithRole('ews_stp', ['mobile' => '9876543211', 'scheme' => 'EWS']);

        // 1. Developer blocked from STP send-otp and protected routes
        $this->postJson('/api/stp/send-otp', ['mobile' => '9876543210'])
            ->assertStatus(403);

        $this->actingAs($dev, 'sanctum')
            ->getJson('/api/stp/zones')
            ->assertStatus(403);

        // 2. Inactive STP blocked on password login
        $inactiveStp = $this->createUserWithRole('ews_stp', ['mobile' => '9876543212', 'scheme' => 'EWS', 'Is_Active' => '0']);
        $this->postJson('/api/stp/login', ['mobile' => '9876543212', 'password' => 'Secret@123'])
            ->assertStatus(403);

        // 3. Valid STP gets OTP with ews_stp_login purpose matching Web
        $this->postJson('/api/stp/send-otp', ['mobile' => '9876543211'])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('otps', [
            'mobile_number' => '9876543211',
            'purpose' => Otp::PURPOSE_EWS_STP_LOGIN,
        ]);
    }

    public function test_mmgay_bdo_and_pp_officer_auth_work_without_captcha_and_mmgay_middleware_returns_json(): void
    {
        // 1. BDO login succeeds without captcha
        $this->createUserWithRole('mmgav_bdeo', ['email' => 'bdo@example.com', 'scheme' => 'MMGAY']);
        $this->postJson('/api/mmgay/bdo/login', [
            'email' => 'bdo@example.com',
            'password' => 'Secret@123',
        ])->assertStatus(200)->assertJson(['success' => true]);

        // 2. PP Officer send-otp validates 10-digit Indian mobile and succeeds without captcha
        $this->createUserWithRole('district_officer', ['mobile' => '9811111111', 'scheme' => 'MMSAY']);
        $this->postJson('/api/possession/department/login/send-otp', [
            'mobile' => '12345',
        ])->assertStatus(422);

        $this->postJson('/api/possession/department/login/send-otp', [
            'mobile' => '9811111111',
        ])->assertStatus(200)->assertJson(['success' => true]);

        // 3. MMGAYMiddleware returns JSON 403 for non-MMGAY user on API route
        $villagerWrongScheme = $this->createUserWithRole('villager', ['mobile' => '9822222222', 'scheme' => 'MMSAY']);
        $this->actingAs($villagerWrongScheme, 'sanctum')
            ->getJson('/api/mmgay/villager/dashboard')
            ->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    public function test_inactive_pp_officer_is_blocked_from_otp_login(): void
    {
        $this->createUserWithRole('district_officer', [
            'mobile' => '9833333333',
            'scheme' => 'MMSAY',
            'Is_Active' => '0',
        ]);

        $this->postJson('/api/possession/department/login/send-otp', [
            'mobile' => '9833333333',
        ])->assertStatus(403)->assertJson(['success' => false]);
    }
}
