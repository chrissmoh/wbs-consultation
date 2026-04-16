<?php

namespace App\Http\Controllers\Admin;

use App\Models\ConsultationRequest;
use Illuminate\Routing\Controller;

class ConsultationRequestManagementController extends Controller
{
    public function index()
    {
        $requests = ConsultationRequest::orderByDesc('created_at')->paginate(20);
        return view('admin.consultation-requests.index', compact('requests'));
    }

    public function show(ConsultationRequest $request)
    {
        return view('admin.consultation-requests.show', compact('request'));
    }

    public function updateStatus(ConsultationRequest $request, $status)
    {
        $allowed_statuses = ['pending', 'scheduled', 'completed'];
        
        if (!in_array($status, $allowed_statuses)) {
            return back()->with('error', 'Invalid status');
        }

        $request->update(['status' => $status]);

        return back()->with('success', 'Consultation request status updated successfully');
    }

    public function destroy(ConsultationRequest $request)
    {
        $request->delete();
        return redirect()->route('admin.consultation-requests.index')->with('success', 'Request deleted successfully');
    }
}
