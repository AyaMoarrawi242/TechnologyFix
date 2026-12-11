<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class ProfileController extends Controller
{
    public function edit()
    {
        $admin = Auth::guard('admin')->user();

        return view('dashboard.admins.profile.edit', compact('admin'));
    }

    public function update(Request $request)
    {
        //PhpDoc Comment
        //يخبر المحرر وادوات تحليل الكود ان 
        //$admin من نوع Admin 
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $admin->name = $data['name'];
        $admin->email = $data['email'];

        if (!empty($data['password'])) {
            //true  دخل كلمة مرور جديدة يعني بده يعدلها 
            $admin->password = $data['password'];
        }

        $admin->save();

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', __('website.profile.updated'));
    }
}
