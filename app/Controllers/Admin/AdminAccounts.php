<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;

class AdminAccounts extends AdminController
{
    public function index()
    {
        $this->requirePermission('admin.admins.manage');

        $users = model(UserModel::class)->withGroups()->findAll();

        return $this->render('admin/admins/index', [
            'users' => $users,
            'groups' => array_keys(config('AuthGroups')->groups),
        ], 'Administrator Accounts');
    }

    public function create()
    {
        $this->requirePermission('admin.admins.manage');

        return $this->render('admin/admins/form', [
            'groups' => array_keys(config('AuthGroups')->groups),
            'action' => site_url('admin/admin-accounts/store'),
        ], 'Create Administrator');
    }

    public function store()
    {
        $this->requirePermission('admin.admins.manage');

        $rules = [
            'email' => 'required|valid_email|max_length[255]',
            'password' => 'required|min_length[12]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = new User([
            'email' => trim((string) $this->request->getPost('email')),
            'password' => (string) $this->request->getPost('password'),
            'username' => trim((string) $this->request->getPost('username')),
        ]);

        $userModel = model(UserModel::class);
        $userModel->save($user);
        $user = $userModel->find($user->id);
        $groups = (array) $this->request->getPost('groups');
        foreach ($groups as $group) {
            if ($group !== '') {
                $user?->addGroup((string) $group);
            }
        }

        service('auditLogger')->record('Admin Accounts', 'users', $user?->id, 'created', [], [
            'email' => $user?->email,
            'groups' => $groups,
        ]);

        return redirect()->to(site_url('admin/admin-accounts'))->with('success', 'Administrator account created.');
    }
}
