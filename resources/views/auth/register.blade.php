@extends('layouts.app')
@section('title', 'Register')

@section('content')

<div class="container">
    <h2>Employee Registration Form</h2>

    @if ($errors->any())
        <div style="color:red; font-weight:bold; margin-bottom:10px;">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    @if(session('success'))
        <div style="color: green; font-weight:bold; margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-box">

            <div class="profile-section">
                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-img" id="previewImg">

                <button type="button" class="upload-btn" onclick="document.getElementById('profileInput').click()">
                    Upload Profile Pic
                </button>

                <input type="file" name="profile_picture" id="profileInput" accept="image/*" style="display: none;">
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="row">
                <div class="form-group half">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group half">
                    <label>Re - Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>
            </div>

            <!-- ============== ADD QUALIFICATION ============== -->
            <h3>Add your Qualifications</h3>

<div id="qualificationContainer">
    <input type="text" class="input-full" name="qualifications[]" placeholder="Qualification 1">
</div>

<p style="color:#3b82f6; cursor:pointer; margin-top:5px;" class="add-qualification">+ Add Qualification</p>

            <!-- ============== ADD EXPERIENCE ============== -->
            <h3>Add your Experiences</h3>

           <div id="experienceContainer">
    <input type="text" class="input-full" name="experiences[]" placeholder="Experience 1">
</div>

<p style="color:#3b82f6; cursor:pointer; margin-top:5px;" class="add-experience">
    + Add Experience
</p>
            <!-- ============== ADDRESSES ============== -->
            <h3>Permanent Address</h3>
            <input type="text" class="input-full" name="p_line1" placeholder="Line 1">
            <input type="text" class="input-full" name="p_line2" placeholder="Line 2">

            <div class="row">
                <input type="text" class="half" name="p_city" placeholder="City">

                <select class="half" name="p_state" required>
                    <option value="">Select State</option>
                    <option value="UP">Uttar Pradesh</option>
                    <option value="Delhi">Delhi</option>
                    <option value="Maharashtra">Maharashtra</option>
                    <option value="Rajasthan">Rajasthan</option>
                </select>
            </div>

            <h3>Current Address</h3>
            <input type="text" class="input-full" name="c_line1" placeholder="Line 1">
            <input type="text" class="input-full" name="c_line2" placeholder="Line 2">

            <div class="row">
                <input type="text" class="half" name="c_city" placeholder="City">

                <select class="half" name="c_state" required>
                    <option value="">Select State</option>
                    <option value="UP">Uttar Pradesh</option>
                    <option value="Delhi">Delhi</option>
                    <option value="Maharashtra">Maharashtra</option>
                    <option value="Rajasthan">Rajasthan</option>
                </select>
            </div>

            <button class="submit-btn" type="submit">Sign Up</button>
        </div>

    </form>
</div>

@endsection


@section('scripts')
    <script src="{{ asset('/register.js') }}"></script>
@endsection
