<?php

namespace App\Controllers;

use App\Models\ShopSettingModel;

class SettingsController extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new ShopSettingModel();
    }

    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('dashboard');
        }

        $data['shop'] = $this->settingModel->first();
        $data['title'] = 'Shop Settings';
        return view('settings/index', $data);
    }

    public function update()
    {
        $rules = [
            'shop_name' => 'required|min_length[3]',
            'phone'     => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Shop name and contact are required.');
        }

        $data = [
            'shop_name' => $this->request->getVar('shop_name'),
            'address'   => $this->request->getVar('address'),
            'phone'     => $this->request->getVar('phone'),
            'gst_in'    => $this->request->getVar('gst_in'),
            'state'     => $this->request->getVar('state'),
        ];

        $settings = $this->settingModel->first();
        if ($settings) {
            $this->settingModel->update($settings['id'], $data);
        } else {
            $this->settingModel->insert($data);
        }
        return redirect()->to('settings')->with('success', 'Shop settings updated successfully.');
    }
}
