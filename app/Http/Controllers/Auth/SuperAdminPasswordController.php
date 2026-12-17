<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\SuperAdmin;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SuperAdminPasswordController extends Controller
{
    public function requestForm(): View
    {
        return view('superadmin.forgot-password');
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'string', 'email', 'max:255']]);

        try {
            DB::transaction(function () use ($credentials) {
                // Keep token issuance and consumption serialized per platform account.
                SuperAdmin::where('email', $credentials['email'])->lockForUpdate()->first();

                Password::broker('super_admins')->sendResetLink($credentials + ['is_active' => true]);
            });
        } catch (TransportExceptionInterface $exception) {
            Log::warning('Super-admin password reset email could not be sent.', ['exception' => $exception::class]);
        }

        return redirect()->route('superadmin.password.request')
            ->with('success', 'If an active platform account matches that email, a reset link will be sent.');
    }

    public function resetForm(Request $request, string $token): Response
    {
        $email = $request->query('email');

        return response()->view('superadmin.reset-password', [
            'token' => $token,
            'email' => is_string($email) ? $email : '',
        ], 200, ['Cache-Control' => 'no-store', 'Referrer-Policy' => 'no-referrer']);
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'size:64'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $admin = DB::transaction(function () use ($request, $data) {
            $admin = SuperAdmin::where('email', $data['email'])->lockForUpdate()->first();
            $status = Password::broker('super_admins')->reset(
                $data + ['is_active' => true],
                function (SuperAdmin $account, string $password) use ($request) {
                    $account->update(['password' => $password]);
                    AdminAuditLog::create([
                        'super_admin_id' => $account->id,
                        'action' => 'password.reset',
                        'ip_address' => $request->ip(),
                    ]);
                },
            );

            return $status === Password::PASSWORD_RESET ? $admin : null;
        });

        if ($admin === null) {
            return back()->withErrors(['email' => 'This reset link is invalid or has expired.'])->onlyInput('email');
        }

        event(new PasswordReset($admin));

        return redirect()->route('superadmin.login')->with('success', 'Password updated. Sign in with your new password.');
    }
}
