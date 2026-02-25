<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrganisationController extends Controller
{
    public function index()
    {
        $organisations = User::where('type', 'organisation')
            ->with('organisation')
            ->latest('id')
            ->get();

        return view('organisations.index', compact('organisations'));
    }

    public function create()
    {
        return view('organisations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:191',
            'email'     => 'required|email|max:191|unique:users,email',
            'mobile_no' => 'nullable|string|max:30',
            'password'  => 'required|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            $superAdminId = auth()->id();

            // 1) Create organisation user
            $org = User::create([
                'name'             => $request->name,
                'email'            => $request->email,
                'mobile_no'        => $request->mobile_no,
                'password'         => Hash::make($request->password),
                'type'             => 'organisation',
                'active_status'    => 1,
                'is_enable_login'  => 1,
                'active_workspace' => 1,
                'is_disable'       => 0,
                'total_user'       => 0,
                'total_workspace'  => 1,
                'created_by'       => $superAdminId,
                'email_verified_at' => now(),
            ]);

            // 2) Create organisation table row
            $slug = Str::slug($request->name);
            if (Organisation::where('slug', $slug)->exists()) {
                $slug .= '-' . $org->id;
            }

            $organisation = Organisation::create([
                'name'       => $request->name,
                'slug'       => $slug,
                'status'     => 'active',
                'is_disable' => 0,
                'created_by' => $org->id,
            ]);

            // 3) Link back to user
            $org->update([
                'organisation_id' => $organisation->id,
            ]);

            DB::commit();
            return redirect()->route('organisations.index')
                ->with('success', 'Organisation created successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $org = User::where('id', $id)
            ->where('type', 'organisation')
            ->with('organisation')
            ->firstOrFail();

        return view('organisations.edit', compact('org'));
    }

    public function update(Request $request, $id)
    {
        $org = User::where('id', $id)
            ->where('type', 'organisation')
            ->with('organisation')
            ->firstOrFail();

        $request->validate([
            'name'      => 'required|string|max:191',
            'email'     => 'required|email|max:191|unique:users,email,' . $id,
            'mobile_no' => 'nullable|string|max:30',
            'password'  => 'nullable|string|min:6',
            'is_disable'=> 'nullable|in:0,1',
        ]);

        DB::beginTransaction();
        try {

            $data = [
                'name'       => $request->name,
                'email'      => $request->email,
                'mobile_no'  => $request->mobile_no,
                'is_disable' => $request->has('is_disable')
                                ? (int)$request->is_disable
                                : (int)($org->is_disable ?? 0),
            ];

            if (!empty($request->password)) {
                $data['password'] = Hash::make($request->password);
            }

            $org->update($data);

            // Update organisation table also
            if ($org->organisation) {

                $slug = Str::slug($request->name);

                if (Organisation::where('slug', $slug)
                    ->where('id', '!=', $org->organisation->id)
                    ->exists()) {
                    $slug .= '-' . $org->id;
                }

                $org->organisation->update([
                    'name' => $request->name,
                    'slug' => $slug,
                ]);
            }

            DB::commit();
            return redirect()->route('organisations.index')
                ->with('success', 'Organisation updated successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $org = User::where('id', $id)
            ->where('type', 'organisation')
            ->with('organisation')
            ->firstOrFail();

        DB::beginTransaction();
        try {

            if ($org->organisation) {
                $org->organisation->delete();
            }

            $org->delete();

            DB::commit();
            return redirect()->route('organisations.index')
                ->with('success', 'Organisation deleted successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}