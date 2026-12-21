<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Admin-only business settings.
 *
 * Access is enforced by the auth + admin route filters.
 */
class Settings extends BaseController
{
    /** @var list<string> */
    public const TIMEZONES = [
        'America/Toronto',
        'America/Vancouver',
        'America/New_York',
        'America/Chicago',
        'America/Denver',
        'America/Los_Angeles',
        'UTC',
        'Europe/London',
        'Asia/Kolkata',
    ];

    /** @var list<string> */
    public const CURRENCIES = ['CAD', 'USD', 'INR', 'EUR', 'GBP'];

    private SettingModel $settings;

    public function __construct()
    {
        $this->settings = new SettingModel();
    }

    public function index(): string
    {
        $old = session()->getFlashdata('_ci_old_input') ?? [];

        return view('admin/settings/index', [
            'title'      => 'Settings',
            'user'       => $this->currentUser(),
            'settings'   => array_merge($this->settings->getAllSettings(), is_array($old) ? $old : []),
            'timezones'  => self::TIMEZONES,
            'currencies' => self::CURRENCIES,
            'success'    => session()->getFlashdata('success'),
            'errors'     => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(): RedirectResponse
    {
        $rules = [
            'business_name'    => 'required|max_length[120]',
            'business_email'   => 'permit_empty|max_length[191]|valid_email',
            'business_phone'   => 'permit_empty|max_length[30]',
            'business_address' => 'permit_empty|max_length[255]',
            'timezone'         => 'required|in_list[' . implode(',', self::TIMEZONES) . ']',
            'currency'         => 'required|in_list[' . implode(',', self::CURRENCIES) . ']',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $saved = $this->settings->setValues([
            'business_name'    => trim((string) $this->request->getPost('business_name')),
            'business_email'   => trim((string) $this->request->getPost('business_email')),
            'business_phone'   => trim((string) $this->request->getPost('business_phone')),
            'business_address' => trim((string) $this->request->getPost('business_address')),
            'timezone'         => (string) $this->request->getPost('timezone'),
            'currency'         => (string) $this->request->getPost('currency'),
        ]);

        if (! $saved) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['settings' => 'Settings could not be saved. Please try again.']);
        }

        return redirect()->to('/admin/settings')
            ->with('success', 'Settings saved.');
    }

    private function currentUser(): ?array
    {
        return (new UserModel())->find((int) session()->get('user_id'));
    }
}
