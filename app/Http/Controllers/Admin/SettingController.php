<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'qris_number' => Setting::get('qris_number', '081234567890'),
            'bank_name' => Setting::get('bank_name', 'BCA'),
            'account_number' => Setting::get('account_number', '1234567890'),
            'account_name' => Setting::get('account_name', 'CaffeMini Official'),
            'whatsapp_number' => Setting::get('whatsapp_number', '6281234567890'),
        ];
        
        return view('admin.settings.index', compact('settings'));
    }
    
    public function update(Request $request)
    {
        Setting::set('qris_number', $request->qris_number);
        Setting::set('bank_name', $request->bank_name);
        Setting::set('account_number', $request->account_number);
        Setting::set('account_name', $request->account_name);
        Setting::set('whatsapp_number', $request->whatsapp_number);
        
        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}