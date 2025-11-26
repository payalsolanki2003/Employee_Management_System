@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/showprofile.css') }}">

<div class="profile-container" data-user-id="{{ $user->id }}">

    {{-- ensure JS can read CSRF token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h2 class="profile-title">Employee Profile</h2>

    <!-- Profile Header -->
    <div class="profile-header">

           <!-- Profile Picture -->
           <div class="profile-photo-wrapper">
               <div class="photo-frame">
                   <img id="profilePhoto"
                       src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('default.png') }}"
                       alt="Profile Photo">

                   {{-- pencil overlay to trigger file select --}}
                   <button id="photoEditOverlay" class="photo-edit-overlay" title="Change photo">✎</button>
               </div>

               <div class="photo-controls">
                   <input type="file" id="profilePicInput" accept="image/*" style="display:none;">
                   <button id="uploadPicBtn" type="button" class="btn small primary" style="display:none;">Upload</button>
               </div>
           </div>

        <h2>
            <div class="editable">
                <span class="text-value" data-field="full_name">{{ $user->full_name }}</span>
                <input class="edit-input" data-field="full_name" value="{{ $user->full_name }}" style="display:none;" />
                <button class="edit-icon" title="Edit name">✎</button>
            </div>
        </h2>

        <p>{{ $user->email }}</p>

        <p class="editable">
            DOB:
            <span class="text-value" data-field="dob">{{ $user->dob }}</span>
            <input type="date" class="edit-input" data-field="dob"
                   value="{{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('Y-m-d') : '' }}"
                   style="display:none;" />
            <button class="edit-icon" title="Edit DOB">✎</button>
        </p>

    </div>

    <!-- Qualification & Experience Box -->
    <div class="card-row">

        <!-- Qualifications -->
        <div class="card-box">
            <h3>Qualifications</h3>
            <hr>

            <div id="qualificationContainer">
                @foreach($qualifications as $q)
                    <div class="list-row" data-qid="{{ $q->id }}">
                        <div class="editable" style="flex:1; display:flex; align-items:center; gap:8px;">
                            <p class="list-item text-value">{{ $q->qualification }}</p>
                            <input class="edit-input list-edit-input" data-type="qualification" data-item-id="{{ $q->id }}" value="{{ $q->qualification }}" style="display:none;" />
                            <button class="edit-icon" title="Edit">✎</button>
                        </div>
                        <button class="btn-delete" data-qid="{{ $q->id }}">🗑</button>
                    </div>
                @endforeach
            </div>

            <div style="margin-top:8px;">
                <input id="newQualificationInput" placeholder="New qualification" style="display:none;" />
                <button id="addQualificationBtn" class="add-btn">+ Add Qualification</button>
            </div>
        </div>

        <!-- Experiences -->
        <div class="card-box">
            <h3>Experiences</h3>
            <hr>

            <div id="experienceContainer">
                @foreach($experiences as $e)
                    <div class="list-row" data-eid="{{ $e->id }}">
                        <div class="editable" style="flex:1; display:flex; align-items:center; gap:8px;">
                            <p class="list-item text-value">{{ $e->experience }}</p>
                            <input class="edit-input list-edit-input" data-type="experience" data-item-id="{{ $e->id }}" value="{{ $e->experience }}" style="display:none;" />
                            <button class="edit-icon" title="Edit">✎</button>
                        </div>
                        <button class="btn-delete" data-eid="{{ $e->id }}">🗑</button>
                    </div>
                @endforeach
            </div>

            <div style="margin-top:8px;">
                <input id="newExperienceInput" placeholder="New experience" style="display:none;" />
                <button id="addExperienceBtn" class="add-btn">+ Add Experience</button>
            </div>
        </div>

    </div>

    <!-- Address Section -->
    <div class="card-row">

        <div class="address-box">
            <h3>Current Address</h3>

            @php
                $c_line1 = $current->line1 ?? '';
                $c_line2 = $current->line2 ?? '';
                $c_city = $current->city ?? '';
                $c_state = $current->state ?? '';
            @endphp

            <div class="editable">
                <p class="text-value" data-field="current_line1">{{ $c_line1 ?: '—' }}</p>
                <input class="edit-input" data-field="current_line1" value="{{ $c_line1 }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

            <div class="editable">
                <p class="text-value" data-field="current_line2">{{ $c_line2 ?: '—' }}</p>
                <input class="edit-input" data-field="current_line2" value="{{ $c_line2 }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

            <div class="editable">
                <p class="text-value" data-field="current_city">{{ $c_city ?: '—' }}</p>
                <input class="edit-input" data-field="current_city" value="{{ $c_city }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

            <div class="editable">
                <p class="text-value" data-field="current_state">{{ $c_state ?: '—' }}</p>
                <input class="edit-input" data-field="current_state" value="{{ $c_state }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

        </div>

        <div class="address-box">
            <h3>Permanent Address</h3>

            @php
                $p_line1 = $permanent->line1 ?? '';
                $p_line2 = $permanent->line2 ?? '';
                $p_city = $permanent->city ?? '';
                $p_state = $permanent->state ?? '';
            @endphp

            <div class="editable">
                <p class="text-value" data-field="permanent_line1">{{ $p_line1 ?: '—' }}</p>
                <input class="edit-input" data-field="permanent_line1" value="{{ $p_line1 }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

            <div class="editable">
                <p class="text-value" data-field="permanent_line2">{{ $p_line2 ?: '—' }}</p>
                <input class="edit-input" data-field="permanent_line2" value="{{ $p_line2 }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

            <div class="editable">
                <p class="text-value" data-field="permanent_city">{{ $p_city ?: '—' }}</p>
                <input class="edit-input" data-field="permanent_city" value="{{ $p_city }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

            <div class="editable">
                <p class="text-value" data-field="permanent_state">{{ $p_state ?: '—' }}</p>
                <input class="edit-input" data-field="permanent_state" value="{{ $p_state }}" style="display:none;" />
                <button class="edit-icon" title="Edit">✎</button>
            </div>

        </div>

    </div>

</div>

@endsection

@section('scripts')
<script src="{{ asset('js/showprofile.js') }}"></script>
<script>
const userId = {{ $user->id }};
</script>
@endsection
