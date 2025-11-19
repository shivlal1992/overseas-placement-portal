<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Tehsil;
use Illuminate\Http\Request;
use App\Models\PreferredCountry;
use App\Models\PreferredJobRole;


class AdminSystemSettingController extends Controller
{
    public function index()
    {
        return view('admin.system-settings');
    }

    public function getDistricts()
    {
        return District::select('id', 'name')->orderBy('name')->get();
    }

    public function storeDistrict(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100']);
        return District::create(['name' => $request->name]);
    }

    public function deleteDistrict($id)
    {
        District::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function getTehsils($districtId)
    {
        return Tehsil::where('district_id', $districtId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    public function storeTehsil(Request $request, $districtId)
    {
        $request->validate(['name' => 'required|string|max:100']);
        return Tehsil::create([
            'district_id' => $districtId,
            'name' => $request->name
        ]);
    }

    public function deleteTehsil($id)
    {
        Tehsil::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function getCountries()
{
    return response()->json(PreferredCountry::orderBy('name')->get());
}

public function addCountry(Request $request)
{
    $request->validate(['name' => 'required|string|max:255']);
    PreferredCountry::create(['name' => $request->name]);
    return response()->json(['success' => true]);
}

public function deleteCountry($id)
{
    PreferredCountry::findOrFail($id)->delete();
    return response()->json(['success' => true]);
}

public function getJobRoles()
{
    return response()->json(PreferredJobRole::orderBy('name')->get());
}

public function addJobRole(Request $request)
{
    $request->validate(['name' => 'required|string|max:255']);
    PreferredJobRole::create(['name' => $request->name]);
    return response()->json(['success' => true]);
}

public function deleteJobRole($id)
{
    PreferredJobRole::findOrFail($id)->delete();
    return response()->json(['success' => true]);
}

}
