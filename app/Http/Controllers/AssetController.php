<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'user') {
            $assets = \App\Models\Asset::whereHas('assignments', function ($query) {
                $query->where('user_id', auth()->id());
            })->get();
        } else {
            $assets = \App\Models\Asset::with(['assignments' => function($query) {
                $query->latest();
            }, 'assignments.user'])->get();    
                }

        $totalAssets = \App\Models\Asset::count();
        $availableAssets = \App\Models\Asset::where('status', 'available')->count();
        $repairAssets = \App\Models\Asset::where('status', 'under_repair')->count();
        $totalEmployees = \App\Models\User::where('role', 'user')->count();

        return view('assets.index', compact('assets', 'totalAssets', 'availableAssets', 'repairAssets', 'totalEmployees'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required|string|max:255', 
        'serial_number' => 'required|string|unique:assets,serial_number',
        'type' => 'required|string',
    ]);

        $asset = \App\Models\Asset::create([
            'name' => $request->name,
            'serial_number' => $request->serial_number,
            'type' => $request->type,
            'status' => 'available', 
        ]);

        \App\Models\Assignment::create([
            'user_id' => auth()->id(),
            'asset_id' => $asset->id,
        ]);

        return redirect()->route('assets.index')->with('success', 'تم إضافة الجهاز وتخصيصه لك بنجاح!');
    }

    public function edit($id)
    {
        $asset = \App\Models\Asset::findOrFail($id);
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, $id)
    {
        $asset = \App\Models\Asset::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:assets,serial_number,' . $id,
            'type' => 'required|string',
            'status' => 'required|string',
        ]);

        $asset->update($request->all());

        return redirect()->route('assets.index')->with('success', 'تم تحديث بيانات الجهاز بنجاح!');
    }

    public function destroy($id)
    {
        $asset = \App\Models\Asset::findOrFail($id);
        $asset->delete(); 
        return redirect()->route('assets.index')->with('success', 'تم حذف الجهاز من النظام بنجاح!');
    }

    public function employees()
    {
        $employees = \App\Models\User::all();
        return view('assets.employees', compact('employees'));
    }

    public function toggleRole($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->role = ($user->role === 'admin') ? 'user' : 'admin';
        $user->save();

        return redirect()->back()->with('success', 'تم تحديث صلاحية الموظف بنجاح!');
    }

    public function createAssignment()
    {
        $users = \App\Models\User::all(); 
        $assets = \App\Models\Asset::where('status', 'available')->get(); 

        return view('assets.assign', compact('users', 'assets'));
    }

    public function storeAssignment(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'asset_id' => 'required|exists:assets,id',
        ]);

        \App\Models\Assignment::create([
            'user_id' => $request->user_id,
            'asset_id' => $request->asset_id,
        ]);

        $asset = \App\Models\Asset::find($request->asset_id);
        $asset->status = 'archived'; 
        $asset->save();

        return redirect()->route('assets.index')->with('success', 'تم تخصيص العُهدة للموظف بنجاح والمزامنة التامة للموقع!');
    }
    public function unassign($asset_id)
    {
        \App\Models\Assignment::where('asset_id', $asset_id)->delete();

        $asset = \App\Models\Asset::findOrFail($asset_id);
        $asset->status = 'available';
        $asset->save();

        return redirect()->route('assets.index')->with('success', 'تم إلغاء تخصيص الجهاز وإعادته للمخزن بنجاح!');
    }

    public function createEmployee()
    {
        return view('assets.employees_create');
    }

    public function storeEmployee(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,admin',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('assets.employees')->with('success', 'تم إضافة الموظف الجديد بنجاح في النظام!');
    }

    public function destroyEmployee($id)
    {
        \App\Models\Assignment::where('user_id', $id)->delete();
        
        $user = \App\Models\User::findOrFail($id);
        $user->delete();

        return redirect()->route('assets.employees')->with('success', 'تم حذف الموظف وفك كافة عهوده بنجاح!');
    }
}