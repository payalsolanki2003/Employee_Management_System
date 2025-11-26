<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Qualification;
use App\Models\Experience;
use App\Models\PermanentAddress;
use App\Models\CurrentAddress;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // VALIDATION
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'dob' => 'nullable|date',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'profile_picture' => 'nullable|image|max:2048',

            'qualifications' => 'required|array',
            'qualifications.*' => 'required|string',

            'experiences' => 'required|array',
            'experiences.*' => 'required|string',

            'p_line1' => 'required|string',
            'p_line2' => 'nullable|string',
            'p_city'  => 'required|string',
            'p_state' => 'required|string',

            'c_line1' => 'required|string',
            'c_line2' => 'nullable|string',
            'c_city'  => 'required|string',
            'c_state' => 'required|string',
        ]);

        // HANDLE IMAGE
        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')
                ->store('profiles', 'public');
        }

        // HASH PASSWORD
        $data['password'] = Hash::make($data['password']);

        // 1️⃣ INSERT USER
        $user = User::create([
            'full_name' => $data['full_name'],
            'dob' => $data['dob'],
            'email' => $data['email'],
            'password' => $data['password'],
            'profile_picture' => $data['profile_picture'] ?? null,
        ]);

        // 2️⃣ QUALIFICATIONS
        foreach ($data['qualifications'] as $q) {
            Qualification::create([
                'user_id' => $user->id,
                'qualification' => $q,
            ]);
        }

        // 3️⃣ EXPERIENCE
        foreach ($data['experiences'] as $exp) {
            Experience::create([
                'user_id' => $user->id,
                'experience' => $exp,
            ]);
        }

        // 4️⃣ PERMANENT ADDRESS
        PermanentAddress::create([
            'user_id' => $user->id,
            'line1' => $data['p_line1'],
            'line2' => $data['p_line2'],
            'city'  => $data['p_city'],
            'state' => $data['p_state'],
        ]);

        // 5️⃣ CURRENT ADDRESS
        CurrentAddress::create([
            'user_id' => $user->id,
            'line1' => $data['c_line1'],
            'line2' => $data['c_line2'],
            'city'  => $data['c_city'],
            'state' => $data['c_state'],
        ]);

        return redirect()->route('register.form')
            ->with('success', 'Employee Registered Successfully! User ID: ' . $user->id);
    }

    public function showProfile($id)
    {
        $user = User::findOrFail($id);

        $qualifications = Qualification::where('user_id', $id)->get();
        $experiences = Experience::where('user_id', $id)->get();

        $permanent = PermanentAddress::where('user_id', $id)->first();
        $current = CurrentAddress::where('user_id', $id)->first();

        return view('users.showProfile1', compact('user', 'qualifications', 'experiences', 'permanent', 'current'));
    }

    /*
      Admin: show list of all employees
     */

    public function employeeList()
    {
        // require authenticated admin
        if (! Auth::check() || ! Auth::user()->is_admin) {
            return redirect()->route('admin.login');
        }

        // eager load qualifications to avoid N+1
        $users = User::with('qualifications')->orderBy('full_name')->get();

        return view('admin.employee_list', compact('users'));
    }


    /* 
        NEW AJAX METHODS (Inline Edit, Add, Delete)
     */

    public function updateProfile(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $data = $request->only([
            'full_name','dob',
            'current_line1','current_line2','current_city','current_state',
            'permanent_line1','permanent_line2','permanent_city','permanent_state'
        ]);

        $validator = Validator::make($data, [
            'full_name' => 'sometimes|required|string|max:255',
            'dob' => 'nullable|date',
            'current_line1' => 'nullable|string',
            'current_line2' => 'nullable|string',
            'current_city' => 'nullable|string',
            'current_state' => 'nullable|string',
            'permanent_line1' => 'nullable|string',
            'permanent_line2' => 'nullable|string',
            'permanent_city' => 'nullable|string',
            'permanent_state' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Update basic user fields
        $update = [];
        if (array_key_exists('full_name', $data)) $update['full_name'] = $data['full_name'];
        if (array_key_exists('dob', $data)) $update['dob'] = $data['dob'];
        if (!empty($update)) {
            $user->fill($update);
            $user->save();
        }

        // Current address
        if (array_filter([ $data['current_line1'] ?? null, $data['current_city'] ?? null, $data['current_state'] ?? null, $data['current_line2'] ?? null ])) {
            $current = CurrentAddress::firstOrNew(['user_id' => $user->id]);
            if (array_key_exists('current_line1', $data)) $current->line1 = $data['current_line1'];
            if (array_key_exists('current_line2', $data)) $current->line2 = $data['current_line2'];
            if (array_key_exists('current_city', $data)) $current->city = $data['current_city'];
            if (array_key_exists('current_state', $data)) $current->state = $data['current_state'];
            $current->user_id = $user->id;
            $current->save();
        }

        // Permanent address
        if (array_filter([ $data['permanent_line1'] ?? null, $data['permanent_city'] ?? null, $data['permanent_state'] ?? null, $data['permanent_line2'] ?? null ])) {
            $permanent = PermanentAddress::firstOrNew(['user_id' => $user->id]);
            if (array_key_exists('permanent_line1', $data)) $permanent->line1 = $data['permanent_line1'];
            if (array_key_exists('permanent_line2', $data)) $permanent->line2 = $data['permanent_line2'];
            if (array_key_exists('permanent_city', $data)) $permanent->city = $data['permanent_city'];
            if (array_key_exists('permanent_state', $data)) $permanent->state = $data['permanent_state'];
            $permanent->user_id = $user->id;
            $permanent->save();
        }

        // Return fresh records
        $user->refresh();
        $current = CurrentAddress::where('user_id', $user->id)->first();
        $permanent = PermanentAddress::where('user_id', $user->id)->first();

        return response()->json([
            'success' => true,
            'user' => $user,
            'current' => $current,
            'permanent' => $permanent,
        ]);
    }

    public function updatePicture(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'profile_picture' => 'required|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $file = $request->file('profile_picture');
        $path = $file->store('profiles', 'public');

        // delete old file
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->profile_picture = $path;
        $user->save();

        return response()->json([
            'success' => true,
            'url' => asset('storage/' . $path),
            'path' => $path,
        ]);
    }

    public function addQualification(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'qualification' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $q = Qualification::create([
            'user_id' => $user->id,
            'qualification' => $request->qualification,
        ]);

        return response()->json(['success' => true, 'qualification' => $q]);
    }

    public function updateQualification(Request $request, $id, $qid): JsonResponse
    {
        $user = User::findOrFail($id);
        $q = Qualification::where('user_id', $user->id)->where('id', $qid)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'qualification' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $q->qualification = $request->qualification;
        $q->save();

        return response()->json(['success' => true, 'qualification' => $q]);
    }

    public function deleteQualification($id, $qid): JsonResponse
    {
        $q = Qualification::where('user_id', $id)->where('id', $qid)->firstOrFail();
        $q->delete();
        return response()->json(['success' => true]);
    }

    public function addExperience(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'experience' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $e = Experience::create([
            'user_id' => $user->id,
            'experience' => $request->experience,
        ]);

        return response()->json(['success' => true, 'experience' => $e]);
    }

    public function updateExperience(Request $request, $id, $eid): JsonResponse
    {
        $user = User::findOrFail($id);
        $e = Experience::where('user_id', $user->id)->where('id', $eid)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'experience' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $e->experience = $request->experience;
        $e->save();

        return response()->json(['success' => true, 'experience' => $e]);
    }

    public function deleteExperience($id, $eid): JsonResponse
    {
        $e = Experience::where('user_id', $id)->where('id', $eid)->firstOrFail();
        $e->delete();
        return response()->json(['success' => true]);
    }
}
