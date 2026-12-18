<?php

namespace Tests\Feature;

use App\Http\Controllers\MMGAY\SuperAdmin\SuperAdminController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use ReflectionMethod;
use Tests\TestCase;

class CertificateQrVerifyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('mmgay_3918_english', function (Blueprint $table) {
            $table->integer('sr_no')->nullable();
            $table->string('district_name')->nullable();
            $table->string('block_name')->nullable();
            $table->string('village_name')->nullable();
            $table->string('scheme_name')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('father_husband_name')->nullable();
            $table->string('registration_no')->nullable();
            $table->string('ppp_id')->nullable();
            $table->string('plot_no')->nullable();
        });

        Schema::create('mmgay_3918_hindi', function (Blueprint $table) {
            $table->string('district_name')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('father_husband_name')->nullable();
            $table->string('registration_no')->nullable();
            $table->string('ppp_id')->nullable();
            $table->string('plot_no')->nullable();
            $table->string('phase')->nullable();
            $table->string('block_name')->nullable();
            $table->string('village_name')->nullable();
        });

        Schema::create('ownermaster', function (Blueprint $table) {
            $table->integer('OwnerId')->nullable();
            $table->string('RegistrationNo')->nullable();
            $table->integer('FlatId')->nullable();
            $table->string('OwnerName')->nullable();
            $table->string('Relation')->nullable();
            $table->string('FatherHusbandName')->nullable();
            $table->string('Gender')->nullable();
            $table->string('MobileNo')->nullable();
            $table->string('PPPId')->nullable();
        });

        Schema::create('flatmaster', function (Blueprint $table) {
            $table->integer('FlatId')->nullable();
            $table->string('FlatNo')->nullable();
            $table->string('CreatedDate')->nullable();
        });
    }

    public function test_unsigned_verify_certificate_request_is_rejected(): void
    {
        $response = $this->get('/verify-certificate?reg=MMGAYE%2FGP%2F153756');

        $response->assertStatus(403);
    }

    public function test_signed_verify_certificate_is_public_and_returns_404_for_missing_record(): void
    {
        $signedPath = URL::signedRoute('certificate.verify', ['reg' => 'MMGAYE/GP/999999'], null, false);

        $response = $this->get($signedPath);

        $response->assertStatus(404);
        $response->assertSee('Record nahi mila');
    }

    public function test_signed_verify_certificate_is_public_for_matching_record_without_login(): void
    {
        DB::table('mmgay_3918_english')->insert([
            'sr_no' => 1,
            'district_name' => 'Ambala',
            'block_name' => 'Ambala',
            'village_name' => 'Kangwal',
            'scheme_name' => 'MMGAY 2.0',
            'owner_name' => 'Test Beneficiary',
            'father_husband_name' => 'Test Father',
            'registration_no' => 'MMGAYE/GP/153756',
            'ppp_id' => 'PPP12345',
            'plot_no' => 'P-101',
        ]);

        DB::table('mmgay_3918_hindi')->insert([
            'district_name' => 'अंबाला',
            'owner_name' => 'टेस्ट लाभार्थी',
            'father_husband_name' => 'टेस्ट पिता',
            'registration_no' => 'MMGAYE/GP/153756',
            'ppp_id' => 'PPP12345',
            'plot_no' => 'P-101',
            'phase' => '1',
            'block_name' => 'अंबाला',
            'village_name' => 'कंगवाल',
        ]);

        DB::table('ownermaster')->insert([
            'OwnerId' => 1,
            'RegistrationNo' => 'MMGAYE/GP/153756',
            'FlatId' => 10,
            'OwnerName' => 'Test Beneficiary',
            'Relation' => 'S/O',
            'FatherHusbandName' => 'Test Father',
            'Gender' => 'M',
            'MobileNo' => '9999999999',
            'PPPId' => 'PPP12345',
        ]);

        DB::table('flatmaster')->insert([
            'FlatId' => 10,
            'FlatNo' => 'P-101',
            'CreatedDate' => '2026-01-15',
        ]);

        $signedPath = URL::signedRoute('certificate.verify', ['reg' => 'MMGAYE/GP/153756'], null, false);

        // Verify route works without authentication (returns PDF when Browsershot is available,
        // or verified fallback view if headless Chrome/QrCode package is absent in test env)
        $response = $this->get('https://staging.example.com' . $signedPath);

        $response->assertStatus(200);
        $this->assertFalse($response->isRedirect());
    }

    public function test_verify_base_url_adapts_to_local_staging_live_and_override(): void
    {
        $controller = new SuperAdminController();
        $method = new ReflectionMethod($controller, 'resolveCertificateVerifyBaseUrl');
        $method->setAccessible(true);

        Config::set('app.certificate_verify_url', null);

        $stagingRequest = Request::create('https://staging.hfa.example.com/super-admin/allotment-certificates/download', 'GET');
        $this->assertSame('https://staging.hfa.example.com', $method->invoke($controller, $stagingRequest));

        $liveRequest = Request::create('https://hfa.haryana.gov.in/super-admin/allotment-certificates/download', 'GET');
        $this->assertSame('https://hfa.haryana.gov.in', $method->invoke($controller, $liveRequest));

        $localRequest = Request::create('http://127.0.0.1:8000/super-admin/allotment-certificates/download', 'GET');
        $localBase = $method->invoke($controller, $localRequest);
        $this->assertStringStartsWith('http://', $localBase);
        $this->assertStringEndsWith(':8000', $localBase);

        Config::set('app.certificate_verify_url', 'https://custom-override.haryana.gov.in/');
        $this->assertSame('https://custom-override.haryana.gov.in', $method->invoke($controller, $stagingRequest));
    }
}
