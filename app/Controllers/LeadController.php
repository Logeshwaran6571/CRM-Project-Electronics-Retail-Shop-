<?php

namespace App\Controllers;

use App\Models\LeadModel;
use App\Models\UserModel;
use App\Models\FollowUpModel;

class LeadController extends BaseController
{
    protected $leadModel;
    protected $userModel;

    public function __construct()
    {
        $this->leadModel = new LeadModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data['leads'] = $this->leadModel
            ->select('leads.*, users.name as staff_name')
            ->join('users', 'users.id = leads.assigned_to', 'left')
            ->findAll();

        $data['title'] = 'Leads Management';
        return view('leads/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Create New Lead';
        $data['staff'] = $this->userModel->where('role', 'staff')->findAll();
        return view('leads/create', $data);
    }

    public function store()
    {
        $rules = [
            'customer_name' => 'required|min_length[3]|max_length[100]',
            'phone'         => 'required|min_length[10]|max_length[15]|is_unique[leads.phone]',
        ];

        if ($this->validate($rules)) {
            $assignedTo = $this->request->getVar('assigned_to');
            $data = [
                'customer_name' => $this->request->getVar('customer_name'),
                'phone'         => $this->request->getVar('phone'),
                'address'       => $this->request->getVar('address'),
                'state'         => $this->request->getVar('state'),
                'status'        => $this->request->getVar('status') ?: 'new',
                'assigned_to'   => ($assignedTo !== "" && $assignedTo !== null) ? $assignedTo : null,
            ];

            $lead_id = $this->leadModel->insert($data);

            return redirect()->to('leads')->with('success', 'Lead created successfully');
        } else {
            $errors = $this->validator->getErrors();
            return redirect()->back()->withInput()->with('error', implode(' ', $errors));
        }
    }

    public function edit($id)
    {
        $data['lead'] = $this->leadModel->find($id);
        if (!$data['lead']) return redirect()->to('leads');
        
        $followUpModel = new FollowUpModel();
        $data['followups'] = $followUpModel->where('lead_id', $id)->orderBy('follow_up_date', 'DESC')->findAll();

        $data['staff'] = $this->userModel->where('role', 'staff')->findAll();
        $data['title'] = 'Lead: ' . $data['lead']['customer_name'];
        return view('leads/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'customer_name' => 'required|min_length[3]|max_length[100]',
            'phone'         => "required|min_length[10]|max_length[15]|is_unique[leads.phone,id,{$id}]",
            'status'        => 'required'
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return redirect()->back()->withInput()->with('error', implode(' ', $errors));
        }

        $data = [
            'customer_name' => $this->request->getVar('customer_name'),
            'phone'         => $this->request->getVar('phone'),
            'address'       => $this->request->getVar('address'),
            'state'         => $this->request->getVar('state'),
            'status'        => $this->request->getVar('status'),
            'assigned_to'   => ($this->request->getVar('assigned_to') !== "" && $this->request->getVar('assigned_to') !== null) ? $this->request->getVar('assigned_to') : null,
        ];

        $this->leadModel->update($id, $data);
        return redirect()->to('leads')->with('success', 'Lead updated successfully');
    }

    public function delete($id)
    {
        $this->leadModel->delete($id);
        return redirect()->to('leads')->with('success', 'Lead deleted successfully');
    }

    public function quickStore()
    {
        $rules = [
            'customer_name' => 'required|min_length[3]|max_length[100]',
            'phone'         => 'required|min_length[10]|max_length[15]|is_unique[leads.phone]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => implode(' ', $this->validator->getErrors()),
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'customer_name' => $this->request->getVar('customer_name'),
            'phone'         => $this->request->getVar('phone'),
            'address'       => $this->request->getVar('address'),
            'state'         => $this->request->getVar('state') ?? 'Local',
            'status'        => 'new',
            'assigned_to'   => session()->get('user_id'),
        ];

        $lead_id = $this->leadModel->insert($data);

        $data['id'] = $lead_id;

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Lead created successfully',
            'lead' => $data
        ]);
    }
}
