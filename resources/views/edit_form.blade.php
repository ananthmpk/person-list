@extends('layouts.app')
@section('title', 'Edit Profile')

@section('content')
  <section class="p-10 max-w-7xl mx-auto">
    <div class="mb-12">
      <h2 class="text-4xl font-extrabold tracking-tight mb-2">Edit Profile</h2>
      <p class="text-on-surface-variant font-body">Update the comprehensive profile for {{ $person->full_name }}.</p>
    </div>

    <form action="{{ route('persons.update', $person->id) }}" method="POST" enctype="multipart/form-data"
      class="space-y-12 pb-24">
      @csrf
      @method('PUT')

      {{-- Personal Details --}}
      <div class="grid grid-cols-1 gap-8">
        <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="flex flex-col gap-2 lg:col-span-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Full Name</label>
              <input name="full_name" value="{{ old('full_name', $person->full_name) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="Enter legal full name" type="text" />
              @error('full_name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-2 lg:col-span-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Father's Name</label>
              <input name="father_name" value="{{ old('father_name', $person->father_name) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="Enter guardian name" type="text" />
            </div>

            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Date of Birth</label>
              <input name="dob" value="{{ old('dob', optional($person->dob)->format('Y-m-d')) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                type="date" />
            </div>

            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Age</label>
              <input name="age" value="{{ old('age', $person->age) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="Years" type="number" />
            </div>

            <div class="flex flex-col gap-2 lg:col-span-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Gender</label>
              <div class="flex items-center gap-6 py-3 px-1">
                <label class="flex items-center gap-2 cursor-pointer text-sm text-on-surface">
                  <input class="w-4 h-4 text-primary border-outline-variant focus:ring-primary/20" name="gender"
                    type="radio" value="male" {{ old('gender', $person->gender) == 'male' ? 'checked' : '' }} />
                  <span>Male</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-sm text-on-surface">
                  <input class="w-4 h-4 text-primary border-outline-variant focus:ring-primary/20" name="gender"
                    type="radio" value="female" {{ old('gender', $person->gender) == 'female' ? 'checked' : '' }} />
                  <span>Female</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-sm text-on-surface">
                  <input class="w-4 h-4 text-primary border-outline-variant focus:ring-primary/20" name="gender"
                    type="radio" value="non-binary" {{ old('gender', $person->gender) == 'non-binary' ? 'checked' : '' }} />
                  <span>Non-binary</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-sm text-on-surface">
                  <input class="w-4 h-4 text-primary border-outline-variant focus:ring-primary/20" name="gender"
                    type="radio" value="other" {{ old('gender', $person->gender) == 'other' ? 'checked' : '' }} />
                  <span>Prefer not to say</span>
                </label>
              </div>
            </div>

            <div class="flex flex-col gap-2 lg:col-span-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Marital Status</label>
              @php $marital = old('marital_status', $person->marital_status); @endphp
              <select name="marital_status"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body">
                <option value="" {{ !$marital ? 'selected' : '' }}>Select Status</option>
                <option value="Single" {{ $marital == 'Single' ? 'selected' : '' }}>Single</option>
                <option value="Married" {{ $marital == 'Married' ? 'selected' : '' }}>Married</option>
                <option value="Divorced" {{ $marital == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                <option value="Widowed" {{ $marital == 'Widowed' ? 'selected' : '' }}>Widowed</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      {{-- Contact & Address --}}
      <div class="grid grid-cols-1 gap-8">
        <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm space-y-8">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-8 border-b border-outline-variant/15">
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Mobile Number</label>
              <input name="mobile" value="{{ old('mobile', $person->mobile) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="+1 (555) 000-0000" type="tel" />
              @error('mobile') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Email Address</label>
              <input name="email" value="{{ old('email', $person->email) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="email@example.com" type="email" />
              @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-3 flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Full Physical
                Address</label>
              <textarea name="address"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body resize-none"
                placeholder="Street name, building, apartment no."
                rows="2">{{ old('address', $person->address) }}</textarea>
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">City</label>
              <input name="city" value="{{ old('city', $person->city) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                type="text" />
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">District</label>
              <input name="district" value="{{ old('district', $person->district) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                type="text" />
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">State</label>
              <input name="state" value="{{ old('state', $person->state) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                type="text" />
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Country</label>
              <input name="country" value="{{ old('country', $person->country) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                type="text" />
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Pincode</label>
              <input name="pincode" value="{{ old('pincode', $person->pincode) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                type="text" />
            </div>
          </div>
        </div>
      </div>

      {{-- Education --}}
      <div class="grid grid-cols-1 gap-8">
        <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2 flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Highest
                Qualification</label>
              <input name="qualification" value="{{ old('qualification', $person->qualification) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="e.g. Master of Business Administration" type="text" />
            </div>
            <div class="md:col-span-2 flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">College / School
                Name</label>
              <input name="college_name" value="{{ old('college_name', $person->college_name) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="Full institution name" type="text" />
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Year of
                Passing</label>
              <input name="year_of_passing" value="{{ old('year_of_passing', $person->year_of_passing) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="YYYY" type="number" />
            </div>
            <div class="flex flex-col gap-2">
              <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Percentage /
                CGPA</label>
              <input name="percentage" value="{{ old('percentage', $person->percentage) }}"
                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                placeholder="e.g. 8.5 or 85%" type="text" />
            </div>
          </div>
        </div>
      </div>

      {{-- Profile Photo & Skills --}}
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div
          class="bg-surface-container-lowest rounded-xl p-8 shadow-sm flex flex-col items-center justify-center text-center">
          <div
            class="w-24 h-24 rounded-full bg-surface-container-low flex items-center justify-center mb-4 overflow-hidden relative group">
            @if($person->photo)
              <img src="{{ asset('app-storage/' . $person->photo) }}" class="w-full h-full object-cover" alt="Current photo" />
            @else
              <span class="material-symbols-outlined text-4xl text-on-surface-variant">add_a_photo</span>
            @endif
          </div>
          <h4 class="font-bold text-sm text-on-surface">Profile Photo</h4>
          <p class="text-xs text-on-surface-variant mt-1 mb-3">Upload to replace current photo</p>
          <input class="text-xs" type="file" name="photo" accept="image/*" />
          @error('photo') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2 grid grid-cols-1 gap-6">
          <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm">
            <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase block mb-3">Languages
              Known</label>
            <input name="languages" value="{{ old('languages', $person->languages) }}"
              class="w-full bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body text-sm"
              placeholder="e.g. English, Spanish, Hindi" type="text" />
          </div>
          <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm">
            <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase block mb-3">Interests &
              Hobbies</label>
            <input name="interests" value="{{ old('interests', $person->interests) }}"
              class="w-full bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body text-sm"
              placeholder="e.g. Photography, Chess, Hiking" type="text" />
          </div>
        </div>
      </div>

      {{-- Action Bar --}}
      <div class="pt-10 flex justify-end gap-4">
        <a href="{{ route('persons.show', $person->id) }}"
          class="px-8 py-3 bg-surface-container-highest text-on-surface font-bold rounded-xl transition-all hover:bg-surface-dim">
          Cancel
        </a>
        <button type="submit"
          class="px-10 py-3 bg-primary-gradient text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
          Save Changes
        </button>
      </div>
    </form>
  </section>
@endsection