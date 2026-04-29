<?php

namespace App\Controllers;

use App\Models\UserModel;

class StaffController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Only Admin can manage staff
        if (session()->get('role') !== 'admin') {
            return redirect()->to('dashboard')->with('error', 'Access denied.');
        }

        $users = $this->userModel->orderBy('name', 'ASC')->findAll();

        $data['admins'] = array_values(array_filter($users, static fn ($user) => ($user['role'] ?? '') === 'admin'));
        $data['staffMembers'] = array_values(array_filter($users, static fn ($user) => ($user['role'] ?? '') === 'staff'));
        $data['activeSection'] = $this->normalizeRole($this->request->getGet('section'));
        $data['title'] = 'Users Management';

        return view('staff/index', $data);
    }

    public function store()
    {
        $role = $this->normalizeRole($this->request->getVar('role'));

        $rules = [
            'name'     => 'required|min_length[3]|max_length[20]|alpha_space',
            'email'    => 'required|valid_email|regex_match[/^[A-Za-z0-9._%+-]+@[A-Za-z.-]+\.[A-Za-z]{2,}$/]|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,staff]'
        ];

        if ($this->validate($rules)) {
            $data = [
                'name'     => $this->request->getVar('name'),
                'email'    => $this->request->getVar('email'),
                'password' => $this->request->getVar('password'),
                'role'     => $role,
                'status'   => 1
            ];

            $this->userModel->insert($data);
            $label = $role === 'admin' ? 'Admin' : 'Staff';

            return redirect()->to('staff?section=' . $role)->with('success', $label . ' account added successfully.');
        } else {
            return redirect()->to('staff?section=' . $role)->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') return redirect()->back();

        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('staff')->with('error', 'User record not found.');
        }

        $section = $this->normalizeRole($user['role'] ?? 'staff');

        if ((int) $id === (int) session()->get('id')) {
            return redirect()->to('staff?section=' . $section)->with('error', 'You cannot remove the currently signed-in account.');
        }

        $this->userModel->delete($id);

        return redirect()->to('staff?section=' . $section)->with('success', 'User account removed.');
    }

    public function downloadTemplate()
    {
        if (session()->get('role') !== 'admin') return redirect()->to('dashboard');

        $filename = "staff_import_template_" . date('Ymd') . ".csv";
        $header = ["NAME(Logeshwaran)", "EMAIL(name@shop.com)", "PASSWORD(Strong password(Staff@123))", "ROLE(staff)"];

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $header);
        // Empty sample row removed as headers now contain examples
        fclose($output);
        exit;
    }

    public function import()
    {
        if (session()->get('role') !== 'admin') return redirect()->to('dashboard');

        $file = $this->request->getFile('csv_file');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'Invalid file. Please use the provided template.');
        }

        $csvFile = fopen($file->getTempName(), 'r');
        $headers = fgetcsv($csvFile); // Skip header

        $count = 0;
        $errors = 0;

        while (($row = fgetcsv($csvFile)) !== FALSE) {
            if (empty($row[0]) || empty($row[1])) continue;

            $data = [
                'name'     => trim($row[0]),
                'email'    => trim($row[1]),
                'password' => trim($row[2] ?? 'Staff@123'),
                'role'     => 'staff',
                'status'   => 1
            ];

            // Avoid Duplicate Emails
            if ($this->userModel->where('email', $data['email'])->first()) {
                $errors++;
                continue;
            }

            try {
                $this->userModel->insert($data);
                $count++;
            } catch (\Exception $e) {
                $errors++;
            }
        }

        fclose($csvFile);

        $msg = "Success! {$count} staff accounts created.";
        if ($errors > 0) $msg .= " {$errors} accounts skipped (email already exists or invalid data).";
        
        return redirect()->to('staff?section=staff')->with('success', $msg);
    }

    private function normalizeRole(?string $role): string
    {
        return strtolower((string) $role) === 'staff' ? 'staff' : 'admin';
    }
}
