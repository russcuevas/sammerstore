<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admins;
use App\Models\Cashiers;
use App\Models\Customers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use App\Mail\AdminResetPasswordEmail;
use App\Mail\CashierResetPasswordEmail;
use App\Mail\CustomerResetPasswordEmail;
use App\Mail\VerifyCustomerEmail;

class AuthController extends Controller
{
    // ADMIN AUTH
    public function AdminLoginPage()
    {
        return view('auth.admin.login');
    }

    public function AdminLoginRequest(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard.page')->with('success', 'Successfully login');
        }
        return redirect()->back()->withInput($request->only('email'))->with('error', 'Invalid credentials');
    }

    public function AdminLogout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login.page')->with('success', 'Successfully logout');
    }

    public function AdminForgotPassword(Request $request)
    {
        $request->validate([
            'forgot_email' => 'required|email',
        ]);

        $admin = Admins::where('email', $request->forgot_email)->first();

        if ($admin && ! $this->sendPasswordResetEmail($admin->email, $admin, 'admin.password.reset.page', AdminResetPasswordEmail::class, 'admins')) {
            return redirect()
                ->route('admin.login.page')
                ->with('error', 'We could not send the reset email. Please check your mail settings and try again.');
        }

        return redirect()
            ->route('admin.login.page')
            ->with('success', 'If that email is registered, we sent a password reset link.');
    }

    public function AdminResetPasswordPage(Request $request)
    {
        if (! $request->hasValidSignature()) {
            return redirect()->route('admin.login.page')->with('error', 'Invalid or expired reset link.');
        }

        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
        ]);

        if (! $this->isPasswordResetTokenValid($request->email, $request->token, 'admins')) {
            return redirect()->route('admin.login.page')->with('error', $this->passwordResetErrorMessage($request->email));
        }

        return view('auth.admin.reset-password', [
            'email' => $request->email,
            'token' => $request->token,
        ]);
    }

    public function AdminResetPasswordRequest(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! $this->isPasswordResetTokenValid($request->email, $request->token, 'admins')) {
            return redirect()->route('admin.login.page')->with('error', $this->passwordResetErrorMessage($request->email));
        }

        $admin = Admins::where('email', $request->email)->first();

        if (! $admin) {
            return redirect()->route('admin.login.page')->with('error', 'Account not found.');
        }

        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        $this->deletePasswordResetToken($request->email);

        return redirect()->route('admin.login.page')->with('success', 'Password updated. You can sign in with your new password.');
    }

    // END ADMIN AUTH

    // CASHIER AUTH
    public function CashierLoginPage()
    {
        return view('auth.cashier.login');
    }

    public function CashierLoginRequest(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('cashier')->attempt($credentials)) {
            return redirect()->route('cashier.pos.page')->with('success', 'Successfully login');
        }
        return redirect()->back()->withInput($request->only('email'))->with('error', 'Invalid credentials');
    }

    public function CashierLogout(Request $request)
    {
        Auth::guard('cashier')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('cashier.login.page')->with('success', 'Successfully logout');
    }

    public function CashierForgotPassword(Request $request)
    {
        $request->validate([
            'forgot_email' => 'required|email',
        ]);

        $cashier = Cashiers::where('email', $request->forgot_email)->first();

        if ($cashier && ! $this->sendPasswordResetEmail($cashier->email, $cashier, 'cashier.password.reset.page', CashierResetPasswordEmail::class, 'cashiers')) {
            return redirect()
                ->route('cashier.login.page')
                ->with('error', 'We could not send the reset email. Please check your mail settings and try again.');
        }

        return redirect()
            ->route('cashier.login.page')
            ->with('success', 'If that email is registered, we sent a password reset link.');
    }

    public function CashierResetPasswordPage(Request $request)
    {
        if (! $request->hasValidSignature()) {
            return redirect()->route('cashier.login.page')->with('error', 'Invalid or expired reset link.');
        }

        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
        ]);

        if (! $this->isPasswordResetTokenValid($request->email, $request->token, 'cashiers')) {
            return redirect()->route('cashier.login.page')->with('error', $this->passwordResetErrorMessage($request->email));
        }

        return view('auth.cashier.reset-password', [
            'email' => $request->email,
            'token' => $request->token,
        ]);
    }

    public function CashierResetPasswordRequest(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! $this->isPasswordResetTokenValid($request->email, $request->token, 'cashiers')) {
            return redirect()->route('cashier.login.page')->with('error', $this->passwordResetErrorMessage($request->email));
        }

        $cashier = Cashiers::where('email', $request->email)->first();

        if (! $cashier) {
            return redirect()->route('cashier.login.page')->with('error', 'Account not found.');
        }

        $cashier->update([
            'password' => Hash::make($request->password),
        ]);

        $this->deletePasswordResetToken($request->email);

        return redirect()->route('cashier.login.page')->with('success', 'Password updated. You can sign in with your new password.');
    }

    // END CASHIER AUTH

    // CUSTOMER AUTH
    public function CustomerLoginPage()
    {
        return view('auth.customers.login');
    }

    public function CustomerForgotPassword(Request $request)
    {
        $request->validate([
            'forgot_email' => 'required|email',
        ]);

        $customer = Customers::where('email', $request->forgot_email)->first();

        if ($customer && ! $this->sendPasswordResetEmail($customer->email, $customer, 'customers.password.reset.page', CustomerResetPasswordEmail::class, 'customers')) {
            return redirect()
                ->route('customers.login.page')
                ->with('error', 'We could not send the reset email. Please check your mail settings and try again.');
        }

        return redirect()
            ->route('customers.login.page')
            ->with('success', 'If that email is registered, we sent a password reset link.');
    }

    public function CustomerResetPasswordPage(Request $request)
    {
        if (! $request->hasValidSignature()) {
            return redirect()->route('customers.login.page')->with('error', 'Invalid or expired reset link.');
        }

        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
        ]);

        if (! $this->isPasswordResetTokenValid($request->email, $request->token, 'customers')) {
            return redirect()->route('customers.login.page')->with('error', $this->passwordResetErrorMessage($request->email));
        }

        return view('auth.customers.reset-password', [
            'email' => $request->email,
            'token' => $request->token,
        ]);
    }

    public function CustomerResetPasswordRequest(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! $this->isPasswordResetTokenValid($request->email, $request->token, 'customers')) {
            return redirect()->route('customers.login.page')->with('error', $this->passwordResetErrorMessage($request->email));
        }

        $customer = Customers::where('email', $request->email)->first();

        if (! $customer) {
            return redirect()->route('customers.login.page')->with('error', 'Account not found.');
        }

        $customer->update([
            'password' => Hash::make($request->password),
        ]);

        $this->deletePasswordResetToken($request->email);

        return redirect()->route('customers.login.page')->with('success', 'Password updated. You can sign in with your new password.');
    }

    public function CustomerLoginRequest(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $customer = Auth::guard('web')->user();

            if ($customer->is_verified != 1) {
                Auth::guard('web')->logout();
                return redirect()->back()->withInput($request->only('email'))->with('error', 'Your account is not verified yet. Please check your email.');
            }

            return redirect()->route('customers.home.page')->with('success', 'Welcome back!');
        }
        return redirect()->back()->withInput($request->only('email'))->with('error', 'Invalid credentials');
    }

    public function CustomerRegisterPage()
    {
        return view('auth.customers.register');
    }

    public function CustomerRegisterRequest(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $customer = Customers::create([
            'fullname' => $request->fullname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'is_verified' => 0,
        ]);

        // Generate a signed URL for verification
        $verificationUrl = URL::temporarySignedRoute(
            'customers.verify',
            now()->addMinutes(60),
            ['id' => $customer->id]
        );

        // Send Email
        Mail::to($customer->email)->send(new VerifyCustomerEmail($customer, $verificationUrl));

        return redirect()->route('customers.login.page')->with('success', 'Account created! Please check your email to verify your account.');
    }

    public function VerifyCustomer(Request $request, $id)
    {
        if (!$request->hasValidSignature()) {
            return redirect()->route('customers.login.page')->with('error', 'Invalid or expired verification link.');
        }

        $customer = Customers::findOrFail($id);

        if ($customer->is_verified == 1) {
            return redirect()->route('customers.login.page')->with('success', 'Email already verified.');
        }

        $customer->update(['is_verified' => 1]);

        return redirect()->route('customers.login.page')->with('success', 'Email successfully verified!');
    }

    public function CustomerLogout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('customers.login.page')->with('success', 'Successfully logged out');
    }

    // END CUSTOMERS AUTH

    private function sendPasswordResetEmail(
        string $email,
        object $user,
        string $resetRoute,
        string $mailableClass,
        string $broker
    ): bool {
        $token = Str::random(64);
        $this->storePasswordResetToken($email, $token);

        $expireMinutes = config("auth.passwords.{$broker}.expire", 60);

        $resetUrl = URL::temporarySignedRoute(
            $resetRoute,
            now()->addMinutes($expireMinutes),
            ['email' => $email, 'token' => $token]
        );

        try {
            Mail::to($email)->send(new $mailableClass($user, $resetUrl));

            return true;
        } catch (\Throwable $e) {
            report($e);
            $this->deletePasswordResetToken($email);

            return false;
        }
    }

    private function storePasswordResetToken(string $email, string $token): void
    {
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );
    }

    private function isPasswordResetTokenValid(string $email, string $token, string $broker): bool
    {
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record || ! Hash::check($token, $record->token)) {
            return false;
        }

        $expireMinutes = config("auth.passwords.{$broker}.expire", 60);

        if (now()->diffInMinutes($record->created_at) > $expireMinutes) {
            $this->deletePasswordResetToken($email);

            return false;
        }

        return true;
    }

    private function deletePasswordResetToken(string $email): void
    {
        DB::table('password_reset_tokens')->where('email', $email)->delete();
    }

    private function passwordResetErrorMessage(string $email): string
    {
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record) {
            return 'This reset link has expired. Please request a new one.';
        }

        return 'Invalid or expired reset link.';
    }
}
