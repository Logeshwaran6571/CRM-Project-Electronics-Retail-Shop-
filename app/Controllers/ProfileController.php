<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('login');
        }

        $user = $this->userModel->find($userId);

        $data = [
            'title' => 'My Profile',
            'user'  => $user
        ];

        return view('profile', $data);
    }

    public function update()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'phone' => "permit_empty|min_length[10]|is_unique[users.phone,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => 'error', 'errors' => $this->validator->getErrors()]);
        }

        $updateData = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'bio'   => $this->request->getPost('bio'),
        ];

        try {
            // Handle Base64 Image from Cropper
            $croppedImage = $this->request->getPost('profile_pic_base64');
            if ($croppedImage) {
                // Remove the data:image/png;base64, part
                $imageParts = explode(';base64,', $croppedImage);
                if (count($imageParts) === 2) {
                    $imageTypeAux = explode('image/', $imageParts[0]);
                    $imageType = $imageTypeAux[1] ?? 'png';
                    $imageBase64 = base64_decode($imageParts[1]);
                    
                    $fileName = 'profile_' . $userId . '_' . time() . '.' . $imageType;
                    $filePath = FCPATH . 'uploads/profiles/' . $fileName;
                    
                    if (file_put_contents($filePath, $imageBase64) === false) {
                        throw new \Exception("Failed to save image file to: " . $filePath);
                    }
                    
                    // Delete old pic if exists
                    $oldUser = $this->userModel->find($userId);
                    if ($oldUser && !empty($oldUser['profile_pic'])) {
                        $oldPath = FCPATH . 'uploads/profiles/' . $oldUser['profile_pic'];
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }

                    $updateData['profile_pic'] = $fileName;
                    session()->set('profile_pic', $fileName);
                }
            }

            $this->userModel->update($userId, $updateData);
            
            // Update session
            session()->set('name', $updateData['name']);
            session()->set('email', $updateData['email']);

            return $this->response->setJSON(['status' => 'success', 'message' => 'Profile updated successfully']);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
