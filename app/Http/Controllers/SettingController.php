<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    // Show Settings Page
    public function index()
    {
        $settings = DB::table('company_settings')
            ->where('id', 1)
            ->first();

        if (!$settings) {
            DB::table('company_settings')->insert([
                'id' => 1,
                'company_name' => 'Patel Shipping',
                'email' => Auth::user()->email,
                'theme' => 'light',
                'theme_enabled' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $settings = DB::table('company_settings')
                ->where('id', 1)
                ->first();
        }

        return view('settings.index', compact('settings'));
    }

public function update(Request $request)
{
    // Only Admin Can Update Company Settings

    if (Auth::user()->role != 'admin') {
        abort(403, 'You are not authorized to update company settings.');
    }

    $request->validate([
        'company_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|digits:10',
        'address' => 'nullable|string|max:1000',
        'theme' => 'required|in:light,dark',
    ]);

    $oldSettings = DB::table('company_settings')
        ->where('id', 1)
        ->first();

    DB::table('company_settings')->updateOrInsert(
        ['id' => 1],
        [
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'theme' => $request->theme,
            'theme_enabled' => $request->boolean('theme_enabled'),
            'updated_at' => now(),
            'created_at' => $oldSettings?->created_at ?? now(),
        ]
    );

    return redirect()->route('settings.index')
        ->with('success', 'Settings Updated Successfully!');
}


    // Update Company Settings
    public function updates(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|digits:10',
            'address' => 'nullable|string|max:1000',
            'theme' => 'required|in:light,dark',
        ]);

        $oldSettings = DB::table('company_settings')
            ->where('id', 1)
            ->first();

        DB::table('company_settings')->updateOrInsert(
            ['id' => 1],
            [
                'company_name' => $request->company_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'theme' => $request->theme,
                'theme_enabled' => $request->boolean('theme_enabled'),
                'updated_at' => now(),
                'created_at' => $oldSettings?->created_at ?? now(),
            ]
        );

        return redirect()->route('settings.index')
            ->with('success', 'Settings Updated Successfully!');
    }

    // Change Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.'
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with(
            'success',
            'Password Changed Successfully!'
        );
    }
}
