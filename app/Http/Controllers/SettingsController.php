<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;

class SettingsController
{
    public function index(){
        $settings = DB::table("settings")->first();
        return view("dashboard.settings", compact("settings"));
    }

    public function update(Request $request){
        $data = $request->only([
            'site_name',
            'site_title',
            'smtp_host',
            'smtp_user',
            'smtp_password',
            'smtp_port',
            'smtp_encryption',
            'logo',
            'favicon',
        ]);

        $row = DB::table('settings')->first();
        if(!$row){
            DB::table('settings')->insert(['id' => 1, 'site_name' => $data['site_name']]);
            $row = DB::table('settings')->first();
        }

        // Logo image upload
        if ($request->hasFile('logo')) {
            $up = upload_image($request->file('logo'), 'branding', [
                'date_subfolders' => false,
                'main'            => [800,800],
                'main_quality'    => 90,
                'thumb'           => null,
                'thumb_quality'   => 80,
            ]);
            $data['logo'] = $up['image'];
        }

        // Favicon img thumb (e.g., 64x64)
        if ($request->hasFile('favicon')) {
            $upFav = upload_image($request->file('favicon'), 'branding', [
                'date_subfolders' => false,
                'main'            => [64,64],
                'main_quality'    => 90,
                'thumb'           => null,
            ]);
            $data['favicon'] = $upFav['image'];
        }

        DB::table("settings")
            ->where("id", $row->id)
            ->update($data);

        return redirect()->route('admin.settings')->with("success","Updated Successfully");
    }
}
