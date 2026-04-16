<?php

namespace App\Http\Controllers\Admin;

use App\Models\InternshipApplication;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\InternshipApplicationApproved;

class InternshipApplicationManagementController extends Controller
{
    public function index()
    {
        $applications = InternshipApplication::orderByDesc('created_at')->paginate(20);
        return view('admin.internship-applications.index', compact('applications'));
    }

    public function show(InternshipApplication $application)
    {
        return view('admin.internship-applications.show', compact('application'));
    }

    public function updateStatus(InternshipApplication $application, $status)
    {
        $allowed_statuses = ['pending', 'reviewed', 'accepted', 'rejected'];
        
        if (!in_array($status, $allowed_statuses)) {
            return back()->with('error', 'Invalid status');
        }

        $oldStatus = $application->status;
        $application->update(['status' => $status]);

        // Send email notification when application is approved
        if ($status === 'accepted' && $oldStatus !== 'accepted') {
            try {
                Mail::to($application->email)->send(new InternshipApplicationApproved($application));
                
                // Log the email sent
                \Log::info('Internship approval email sent to: ' . $application->email, [
                    'application_id' => $application->id,
                    'full_name' => $application->full_name
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to send internship approval email: ' . $e->getMessage(), [
                    'application_id' => $application->id,
                    'email' => $application->email
                ]);
                
                return back()->with('success', 'Application status updated successfully (but email notification failed)');
            }
        }

        $statusMessage = match($status) {
            'accepted' => 'Application approved and email notification sent successfully',
            'rejected' => 'Application rejected successfully',
            'reviewed' => 'Application marked as reviewed successfully',
            'pending' => 'Application status reset to pending successfully',
            default => 'Application status updated successfully'
        };

        return back()->with('success', $statusMessage);
    }

    public function destroy(InternshipApplication $application)
    {
        $application->delete();
        return redirect()->route('admin.internship-applications.index')->with('success', 'Application deleted successfully');
    }
}
