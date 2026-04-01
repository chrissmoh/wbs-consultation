<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

        return view('admin.settings', compact('settings'));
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

        $this->writeEnv($request->only(self::EDITABLE));

        return back()->with('success', 'Settings saved. You may need to restart the server for some changes to take effect.');
    }

    private function writeEnv(array $values): void
    {
        $envPath = base_path('.env');
        $content = file_get_contents($envPath);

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

        file_put_contents($envPath, $content);
    }
}
