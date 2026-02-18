<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index()
    {
        $dataLead = Lead::all();
        return view('dashboard', compact('dataLead'));
    }

    public function storeLead(Request $request)
    {
        $validaton = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:leads,email',
            'phone' => 'required|unique:leads,phone',
            'product_interest' => 'required',
        ]);

        if ($validaton->fails()) {
            return redirect()->back()->withErrors($validaton)->withInput();
        }

        try {
            Lead::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'product_interest' => $request->product_interest,
                'score' => 0,
                'status' => 'New',
            ]);

            return redirect()->back()->with('success', 'Data berhasil ditambahkan');
        } catch (\Exception $th) {
            return redirect()->back()->with('error', 'Gagal menambahkan data : ' . $th->getMessage())->withInput();
        }
    }

    public function action($id, $action)
    {
        // Implementasi aksi seperti follow up, deal, atau delete berdasarkan status lead
        $lead = Lead::find($id);
        if ($action == 'followup') {
            $lead->status = 'Processing';
            $lead->score = $lead->score + 20;
        } elseif ($action == 'deal') {
            $lead->score = $lead->score + 100;
            $lead->status = 'Closed';
        }
        $lead->save();
        return redirect()->back()->with('success', 'Data berhasil diubah status');
    }

    public function deleteLead($id)
    {
        $lead = Lead::find($id);
        $lead->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
