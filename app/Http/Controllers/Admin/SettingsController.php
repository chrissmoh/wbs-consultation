<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActionLog;
use App\Models\NotificationLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Illuminate\View\View;
use Throwable;

class SettingsController extends Controller
{
    /** Fields stored in .env that can be updated via the UI. */
    private const EDITABLE = [
        'APP_NAME',
        'MAIL_FROM_ADDRESS',
        'MAIL_FROM_NAME',
        'MAIL_MAILER',
        'MAIL_HOST',
        'MAIL_PORT',
        'MAIL_USERNAME',
        'MAIL_PASSWORD',
    ];

    public function show(): View
    {
        $settings = [];
        foreach (self::EDITABLE as $key) {
            $settings[$key] = env($key, '');
        }

        $admins = User::query()
            ->where('role', 'admin')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone', 'is_active', 'created_at']);

        $failedEmailLogs = NotificationLog::query()
            ->where('channel', 'email')
            ->where('status', 'failed')
            ->latest()
            ->limit(8)
            ->get(['recipient_email', 'subject', 'error_message', 'created_at']);

        return view('admin.settings', compact('settings', 'admins', 'failedEmailLogs'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'APP_NAME'          => ['required', 'string', 'max:100'],
            'MAIL_FROM_ADDRESS' => ['nullable', 'email', 'max:150'],
            'MAIL_FROM_NAME'    => ['nullable', 'string', 'max:100'],
            'MAIL_MAILER'       => ['nullable', 'in:log,smtp,sendmail,mailgun,ses,postmark'],
            'MAIL_HOST'         => ['nullable', 'string', 'max:200'],
            'MAIL_PORT'         => ['nullable', 'integer', 'min:1', 'max:65535'],
            'MAIL_USERNAME'     => ['nullable', 'string', 'max:200'],
            'MAIL_PASSWORD'     => ['nullable', 'string', 'max:200'],
        ]);

        try {
            $this->writeEnv($request->only(self::EDITABLE));
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Settings saved. You may need to restart the server for some changes to take effect.');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $actor = $request->user();
        if (! $actor || ! $actor->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'] ?? null,
            'password'  => $data['password'],
            'role'      => 'admin',
            'is_active' => true,
        ]);
        AdminActionLog::record('admin_account_created', User::class, null, "Created admin {$data['email']}");

        return back()->with('success', 'New admin account created successfully.');
    }

    public function sendTestEmail(Request $request): RedirectResponse
    {
        $actor = $request->user();
        if (! $actor || ! $actor->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'test_email' => ['nullable', 'email', 'max:150'],
        ]);

        $recipient = (string) ($data['test_email'] ?? '');
        if ($recipient === '') {
            $recipient = (string) env('MAIL_FROM_ADDRESS', '');
        }
        if ($recipient === '') {
            $recipient = (string) config('wbs_contact.email', '');
        }

        if ($recipient === '') {
            return back()->with('error', 'Please provide a destination email first.');
        }

        try {
            Mail::raw(
                "This is a test email from WBS Consultation System.\n\nSent at: ".now()->toDateTimeString(),
                function ($message) use ($recipient): void {
                    $message->to($recipient)->subject('WBS Test Email');
                }
            );

            return back()->with('success', "Test email sent to {$recipient}.");
        } catch (Throwable $e) {
            return back()->with('error', 'Failed to send test email: '.$e->getMessage());
        }
    }

    public function toggleAdminStatus(Request $request, User $admin): RedirectResponse
    {
        $actor = $request->user();
        if (! $actor || ! $actor->isAdmin()) {
            abort(403);
        }

        if ($admin->role !== 'admin') {
            return back()->with('error', 'Selected account is not an admin.');
        }

        if ((int) $admin->id === (int) $actor->id) {
            return back()->with('error', 'You cannot disable your own admin account while logged in.');
        }

        if ($admin->is_active) {
            $activeAdminCount = User::query()
                ->where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($activeAdminCount <= 1) {
                return back()->with('error', 'You cannot disable the last active admin account.');
            }
        }

        $admin->is_active = ! $admin->is_active;
        $admin->save();
        AdminActionLog::record(
            'admin_account_status_toggled',
            User::class,
            $admin->id,
            $admin->is_active ? 'Enabled admin account' : 'Disabled admin account'
        );

        return back()->with(
            'success',
            $admin->is_active
                ? 'Admin account enabled successfully.'
                : 'Admin account disabled successfully.'
        );
    }

    private function writeEnv(array $values): void
    {
        $envPath = base_path('.env');
        $content = file_get_contents($envPath);
        if ($content === false) {
            throw new RuntimeException('Unable to read .env file.');
        }

        foreach ($values as $key => $value) {
            $value   = str_replace('"', '\\"', (string) $value);
            $pattern = '/^' . preg_quote($key, '/') . '=.*/m';
            $replace = $key . '="' . $value . '"';

            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, $replace, $content);
            } else {
                $content .= PHP_EOL . $replace;
            }
        }

        $written = file_put_contents($envPath, $content, LOCK_EX);
        if ($written === false) {
            throw new RuntimeException('Unable to write to .env file.');
        }
    }
}
