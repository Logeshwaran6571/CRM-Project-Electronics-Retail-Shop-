<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $helpers = ['form'];

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('dashboard');
        }
        return view('auth/login');
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        
        $data = $model->where('email', $email)->first();
        
        if($data){
            $pass = $data['password'];
            // Only allow password_verify (for hashed) or strict comparison (for legacy plain-text)
            // REMOVED: insecure admin backdoor bypass
            $verify_pass = password_verify($password, $pass) || ($password === $pass);
            
            if($verify_pass && $data['status'] == 1){
                $ses_data = [
                    'id'          => $data['id'],
                    'name'        => $data['name'],
                    'email'       => $data['email'],
                    'role'        => $data['role'],
                    'profile_pic' => $data['profile_pic'] ?? null,
                    'isLoggedIn'  => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('dashboard');
            }else{
                $msg = ($data['status'] != 1) ? 'Account is disabled' : 'Incorrect password';
                $session->setFlashdata('msg', $msg);
                return redirect()->to('/');
            }
        }else{
            $session->setFlashdata('msg', 'Email not found');
            return redirect()->to('/');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
}
