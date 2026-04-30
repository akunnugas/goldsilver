<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountManagementService;
use App\Services\ApplicationManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $limit = 10;

        $list = [];
        $list['search'] = request()->query('search');
        $list['search-key'] = request()->query('search-key');

        $list['applications'] = ApplicationManagementService::getApplications(
            sort: [['created_at', 'desc']]
        );
        
        $list['applications'] = $list['applications']->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'logo_url' => $item->logo_url,
                'application_id' => $item->application_id,
            ];
        });

        if (isset($list['search']) && isset($list['search-key'])) {
            $filter = [
                ['key' => [$list['search-key']], 'value' => $list['search']],
            ];
        } else {
            $getAllHeaderFilter = $this->getHeaders();
            $keys = array_map(function ($item) {
                return $item['field'];
            }, $getAllHeaderFilter);
            $filter = [
                ['key' => $keys, 'value' => $list['search']]
            ];
        }

        $list['data'] = AccountManagementService::getAccounts(
            page: request()->query('page') ?? 1,
            limit: $limit,
            filter: $filter ?? [],
            sort: [['created_at', 'desc']]
        );

        $list['limit'] = $limit;
        $list['header'] = $this->getHeaders();

        return view('pages.panel.accounts.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rules = User::detailRules();

        return view('pages.panel.accounts.form', compact('rules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = Arr::only(User::rules(), ['name', 'email', 'role', 'phone']);
        // tambahan rules untuk nomor telepon
        array_push($rules['phone'], 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10', 'gt:0', 'max_digits:15');
        $data = $this->validate($request, $rules, [
            'phone.regex' => 'Nomor telepon tidak valid',
            'phone.min' => 'Nomor telepon harus memiliki panjang minimal 10 karakter',
            'phone.gt' => 'Nomor telepon tidak valid',
            'phone.max_digits' => 'Nomor telepon harus memiliki panjang maksimal 15 karakter',
        ]);
        $data['profile'] = $request->file('profile');
        // default role untuk akun baru adalah admin
        $data['role'] = User::ROLE_ADMIN;
        $applicationPermissions = $request->application_permissions ?? [];

        $user = AccountManagementService::createAccount($data);

        // Set perizinan aplikasi
        AccountManagementService::setApplicationPermission($user->id, $applicationPermissions);

        return redirect()->route('panel.accounts.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rules = User::detailRules();
        $data = AccountManagementService::getAccountById($id);
        $data->application_permissions = $data->applicationPermissions()
            ->with('application')->get()->pluck('application.id')->toArray();

        return view('pages.panel.accounts.form', compact('rules', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = Arr::only(User::rules(), ['name', 'email', 'role', 'phone']);
        // tambahan rules untuk nomor telepon
        array_push($rules['phone'], 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10', 'gt:0', 'max_digits:15');
        // menghapus rules pada index terakhir email
        array_pop($rules['email']);
        $data = $this->validate($request, $rules, [
            'phone.regex' => 'Nomor telepon tidak valid',
            'phone.min' => 'Nomor telepon harus memiliki panjang minimal 10 karakter',
            'phone.gt' => 'Nomor telepon tidak valid',
            'phone.max_digits' => 'Nomor telepon harus memiliki panjang maksimal 15 karakter',
        ]);
        $data['profile'] = $request->file('profile');
        $applicationPermissions = $request->application_permissions ?? [];

        $user = AccountManagementService::updateAccount($id, $data);

        // Set perizinan aplikasi, jika non super admin
        if ($user->role !== User::ROLE_SUPERADMIN) {
            AccountManagementService::setApplicationPermission($id, $applicationPermissions);
        }


        return redirect()->route('panel.accounts.edit', [$id])
            ->with('success', 'Akun berhasil diupdate.');
    }

    /**
     * Invite user sso.
     */
    public function inviteUser($id)
    {
        $user = AccountManagementService::getAccountById($id);

        try {
            AccountManagementService::inviteUser($user->name, $user->email, $user->phone);
        } catch (\Exception $e) {
            if ($e->getCode() === 422) {
                return redirect()->route('panel.accounts.index')
                    ->with('error', 'Undangan SSO gagal dikirimkan ke email ' . $user->email . ' karena sudah terdaftar di sso.');
            } else {
                return redirect()->route('panel.accounts.index')
                    ->with('error', 'Undangan SSO gagal dikirimkan ke email ' . $user->email);
            }
        }

        return redirect()->route('panel.accounts.index')
            ->with('success', 'Undangan SSO berhasil dikirimkan ke email ' . $user->email);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            AccountManagementService::deleteAccount($id);

            return redirect()->route('panel.accounts.index')
                ->with('success', 'Akun berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('panel.accounts.index')
                ->with('error', $e->getMessage());
        }
    }

    public function setApplicationPermission($id, Request $request)
    {
        $applications = $request->applications ?? [];

        try {
            $user = AccountManagementService::setApplicationPermission($id, $applications);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }

        return redirect()->back()
            ->with('success', 'Berhasil update hak akses aplikasi, pada akun ' . $user->name);
    }

    private function getHeaders()
    {
        return [
            [
                'field' => 'profile_url', 'label' => 'Profil', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.profile'
            ],
            ['field' => 'name', 'label' => 'Nama', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            ['field' => 'email', 'label' => 'Email', 'sortable' => false, 'td' => ['class' => 'cell-double']],
            [
                'field' => 'role', 'label' => 'Role', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.role'
            ],
            [
                'field' => 'created_at', 'label' => 'Tanggal Dibuat', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ],
            [
                'field' => 'updated_at', 'label' => 'Terakhir Diupdate', 'sortable' => false, 'td' => ['class' => 'cell-double'],
                'component' => 'dynamic.table.date'
            ]
        ];
    }
}
