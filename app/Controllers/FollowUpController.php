<?php

namespace App\Controllers;

use App\Models\FollowUpModel;
use App\Models\LeadModel;

class FollowUpController extends BaseController
{
    protected $followUpModel;

    public function __construct()
    {
        $this->followUpModel = new FollowUpModel();
    }

    public function index()
    {
        $role = session()->get('role');
        $user_id = session()->get('id');

        $query = $this->followUpModel
            ->select('followups.*, leads.customer_name, leads.phone as customer_phone, leads.assigned_to, users.name as staff_name, users.email as staff_email, users.phone as staff_phone')
            ->join('leads', 'leads.id = followups.lead_id')
            ->join('users', 'users.id = leads.assigned_to', 'inner');

        // Restrict follow-ups to respective staff only
        if ($role !== 'admin') {
            $query->where('leads.assigned_to', $user_id);
        }

        $data['followups'] = $query->orderBy('follow_up_date', 'ASC')->findAll();
        $data['title'] = 'Daily Follow-ups';
        return view('followups/index', $data);
    }

    public function complete($id)
    {
        $role = session()->get('role');
        $user_id = session()->get('id');

        $followup = $this->followUpModel->join('leads', 'leads.id = followups.lead_id')->find($id);

        if (!$followup)
            return redirect()->back();

        // Prevent staff from completing tasks not assigned to them
        if ($role !== 'admin' && $followup['assigned_to'] != $user_id) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $this->followUpModel->update($id, ['status' => 'completed']);
        return redirect()->back()->with('success', 'Task marked as completed.');
    }

    public function store()
    {
        $rules = [
            'lead_id' => 'required',
            'follow_up_date' => 'required|valid_date',
            'notes' => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please provide a valid date and descriptive notes.');
        }

        $data = [
            'lead_id' => $this->request->getVar('lead_id'),
            'follow_up_date' => $this->request->getVar('follow_up_date'),
            'notes' => $this->request->getVar('notes'),
            'status' => 'pending'
        ];

        $this->followUpModel->insert($data);

        // Update lead stage and personnel if provided
        $leadStatus = $this->request->getVar('lead_status');
        $assignedTo = $this->request->getVar('assigned_to');
        if ($leadStatus !== null || $assignedTo !== null) {
            $leadModel = new \App\Models\LeadModel();
            $updateData = [];
            if ($leadStatus !== null) $updateData['status'] = $leadStatus;
            if ($assignedTo !== null) $updateData['assigned_to'] = $assignedTo ?: null;
            if (!empty($updateData)) {
                $leadModel->update($this->request->getVar('lead_id'), $updateData);
            }
        }

        return redirect()->back()->with('success', 'Next follow-up scheduled.');
    }

    public function update($id)
    {
        $rules = [
            'follow_up_date' => 'required|valid_date',
            'notes' => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please provide a valid date and descriptive notes.');
        }

        $data = [
            'follow_up_date' => $this->request->getVar('follow_up_date'),
            'notes' => $this->request->getVar('notes'),
            'status' => $this->request->getVar('status') ?? 'pending'
        ];

        $this->followUpModel->update($id, $data);
        return redirect()->back()->with('success', 'Follow-up task updated.');
    }

    public function delete($id)
    {
        $this->followUpModel->delete($id);
        return redirect()->back()->with('success', 'Follow-up removed.');
    }

    public function deleteAll($lead_id)
    {
        $this->followUpModel->where('lead_id', $lead_id)->delete();
        return redirect()->back()->with('success', 'All follow-up history cleared.');
    }
}
