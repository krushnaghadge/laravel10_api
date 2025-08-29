<?php

namespace App\Http\Controllers;

use App\Models\UserCompany;
use Illuminate\Http\Request;

class UserCompanyController extends Controller
{
    // All records
    public function index()
    {
        return response()->json(UserCompany::with('user')->get());
    }

    // Create
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'      => 'required|exists:users,id',
            'company_name' => 'required|string|max:255',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string',
            'state'        => 'nullable|string',
            'zip'          => 'nullable|string',
            'phone'        => 'nullable|string',
        ]);

        $company = UserCompany::create($data);

        return response()->json([
            'message' => 'Company created successfully',
            'data'    => $company
        ]);
    }

    // Show single
    public function show($id)
    {
        $company = UserCompany::with('user')->find($id);

        if (!$company) {
            return response()->json(['message' => 'Company not found'], 404);
        }

        return response()->json($company);
    }

    // Update
    public function update(Request $request, $id)
    {
        $company = UserCompany::find($id);

        if (!$company) {
            return response()->json(['message' => 'Company not found'], 404);
        }

        $company->update($request->all());

        return response()->json([
            'message' => 'Company updated successfully',
            'data'    => $company
        ]);
    }

    // Delete
    public function destroy($id)
    {
        $company = UserCompany::find($id);

        if (!$company) {
            return response()->json(['message' => 'Company not found'], 404);
        }

        $company->delete();

        return response()->json(['message' => 'Company deleted successfully']);
    }



    public function userCompanyDetails()
{
    $data = \App\Models\User::with('company')->get();

    return response()->json([
        'message' => count($data) . ' records found',
        'data'    => $data,
        'status'  => true
    ]);
}



}

