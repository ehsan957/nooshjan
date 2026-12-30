<?php

namespace Tests\Feature;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_with_otp_then_login_with_password(): void
    {
        $this->post(route('register.send'), ['mobile' => '۰۹۱۲۱۲۳۴۵۶۷'])
            ->assertRedirect(route('register.verify'));
        $code = OtpCode::query()->where('purpose', 'register')->latest('id')->first()->code;

        $this->post(route('register.store'), ['mobile' => '09121234567', 'code' => $code, 'name' => 'سارا', 'password' => 'secret1', 'password_confirmation' => 'secret1'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['mobile' => '09121234567', 'name' => 'سارا']);
        $this->assertDatabaseHas('role_user', ['user_id' => auth()->id(), 'role_id' => 1]); // customer role is the first row
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.attempt'), ['mobile' => '09121234567', 'password' => 'wrong'])->assertSessionHasErrors('mobile');
        $this->post(route('login.attempt'), ['mobile' => '+98 912 123 4567', 'password' => 'secret1'])->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_login_with_one_time_code(): void
    {
        User::factory()->create(['mobile' => '09120000001']);
        $this->post(route('login.otp.send'), ['mobile' => '09120000001'])->assertRedirect(route('login.otp.verify'));
        $code = OtpCode::query()->latest('id')->first()->code;

        $this->post(route('login.otp.check'), ['mobile' => '09120000001', 'code' => '00000'])->assertSessionHasErrors('code');
        $this->post(route('login.otp.check'), ['mobile' => '09120000001', 'code' => fa_digits($code)])->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_register_rejects_existing_mobile_and_resend_throttle(): void
    {
        User::factory()->create(['mobile' => '09120000001']);
        $this->from(route('register'))->post(route('register.send'), ['mobile' => '09120000001'])->assertSessionHasErrors('mobile');
        $this->post(route('register.send'), ['mobile' => '09120000002'])->assertRedirect();
        $this->post(route('register.send'), ['mobile' => '09120000002'])->assertSessionHasErrors('mobile');
    }

    public function test_suspended_user_is_logged_out(): void
    {
        $user = User::factory()->create(['status' => 'suspended']);
        $this->actingAs($user)->get(route('home'))->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
