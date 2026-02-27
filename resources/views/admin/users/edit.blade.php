@php
    // --- Data List ---
    $statuses = ['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended'];
    $countries = ['ID' => 'Indonesia', 'US' => 'United States', 'IN' => 'India'];
    $genders = ['male' => 'Male', 'female' => 'Female', 'other' => 'Other']; 

    // Memecah nama
    $name_parts = explode(' ', $user->name, 2);
    $firstName = $name_parts[0] ?? '';
    $lastName = $name_parts[1] ?? '';
@endphp

<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-0 px-4 pb-4">
                <div class="text-center mb-4">
                    <h3 class="modal-title fw-bold" id="editUserModalLabel">Edit User Information</h3>
                    <p class="text-muted small">
                        Updating user details will receive a privacy audit.
                    </p>
                </div>

                {{-- FORM UPDATE USER --}}
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- Field Form Anda --}}
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name"
                                value="{{ old('first_name', $firstName) }}" required>
                        </div>
                        {{-- (Lanjutkan dengan semua field form yang sudah Anda miliki) --}}
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name"
                                value="{{ old('last_name', $lastName) }}" required>
                        </div>

                        {{-- Baris 2: Username & Status --}}
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                value="{{ old('username', $user->username ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                @foreach($statuses as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', $user->status ?? '') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Baris 3: Email & Phone Number --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contact" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="contact" name="contact"
                                value="{{ old('contact', $user->contact ?? '') }}">
                        </div>

                        {{-- Baris 4: Tax ID & Language --}}
                        <div class="col-md-6">
                            <label for="tax_id" class="form-label">Tax ID</label>
                            <input type="text" class="form-control" id="tax_id" name="tax_id"
                                value="{{ old('tax_id', $user->tax_id ?? '') }}" placeholder="TIN">
                        </div>
                        <div class="col-md-6">
                            {{-- UBAH: label for="language" menjadi for="gender" --}}
                            <label for="gender" class="form-label">Gender</label>

                            {{-- UBAH: id="language" name="language" menjadi id="gender" name="gender" --}}
                            <select class="form-select" id="gender" name="gender">

                                {{-- UBAH: Menggunakan $genders, bukan $languages --}}
                                @foreach($genders as $value => $label)
                                    {{-- UBAH: $user->language menjadi $user->gender --}}
                                    <option value="{{ $value }}" {{ old('gender', $user->gender ?? '') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Baris 5: Country --}}
                        <div class="col-md-6">
                            <label for="country" class="form-label">Country</label>
                            <select class="form-select" id="country" name="country">
                                @foreach($countries as $value => $label)
                                    <option value="{{ $value }}" {{ old('country', $user->country ?? '') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Switch --}}
                        <div class="col-12 mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="billingSwitch"
                                    name="use_as_billing" value="1" {{ old('use_as_billing', $user->use_as_billing ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="billingSwitch">Use as a billing address?</label>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Button --}}
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
                {{-- END FORM --}}
            </div>
        </div>
    </div>
</div>