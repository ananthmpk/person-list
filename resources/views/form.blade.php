@extends('layouts.app')

@section('title', 'New Enrollment')

@section('content')
    <section class="p-10 max-w-7xl mx-auto">
        <!-- Editorial Header -->
        <div class="mb-12">
            <h2 class="text-4xl font-extrabold text-on-surface tracking-tight mb-2">New Enrollment</h2>
            <p class="text-on-surface-variant font-body">Create a new comprehensive profile for the PersonLink
                ecosystem.</p>
        </div>
        <form action="{{route('persons.store')}}" method="POST" enctype="multipart/form-data" class="space-y-12 pb-24">
            @csrf

            <!-- Personal Details Section (Headings Removed) -->
            <div class="grid grid-cols-1 gap-8">
                <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        <div class="flex flex-col gap-2 lg:col-span-2">
                            <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Full
                                Name</label>
                            <input name="full_name" value="{{old('full_name')}}"
                                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                                placeholder="Enter legal full name" type="text" />
                            @error('full_name') <p class="text-error text-xs">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2 lg:col-span-2">
                            <label name="father_name" value="{{old('father_name')}}"
                                class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Father's
                                Name</label>
                            <input
                                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                                placeholder="Enter guardian name" type="text" />
                        </div>

                        <div class="flex flex-col gap-2">
                            <label name="dob" value="{{old('dob')}}"
                                class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Date
                                of Birth</label>
                            <input
                                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body"
                                type="date" />
                        </div>

                        <div class="flex flex-col gap-2">
                            <label
                                class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Age</label>
                            <input name="age" value="{{ old('age') }}"
                                class="bg-surface-container-low border-none rounded-xl p-3 text-on-surface font-body"
                                type="number" />
                        </div>

                        <div class="flex flex-col gap-2 lg:col-span-2">
                            <label
                                class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Gender</label>
                            <div class="flex items-center gap-6 py-3 px-1">
                                <label class="flex items-center gap-2 cursor-pointer text-sm text-on-surface">
                                    <input class="w-4 h-4 text-primary border-outline-variant focus:ring-primary/20"
                                        name="gender" type="radio" value="male" {{ old('gender') == 'male' ? 'checked' : '' }} />
                                    <span>Male</span>
                                </label>
                                <label class="flex items-center gap-2 text-sm">
                                    <input class="w-4 h-4" name="gender" type="radio" value="female" {{ old('gender') == 'female' ? 'checked' : '' }} />
                                    <span>Female</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 lg:col-span-2">
                            <label class="text-xs font-semibold text-on-surface-variant tracking-wider uppercase">Marital
                                Status</label>
                            <select name="marital_status"
                                class="bg-surface-container-low border-none rounded-xl p-3 form-input-focus text-on-surface font-body">
                                <option value="">Select Status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact & Address --}}
            <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="text-xs uppercase">Mobile Number</label>
                        <input name="mobile" value="{{ old('mobile') }}" class="bg-surface-container-low rounded-xl p-3"
                            type="tel" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-xs uppercase">Email Address</label>
                        <input name="email" value="{{ old('email') }}" class="bg-surface-container-low rounded-xl p-3"
                            type="email" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-3 flex flex-col gap-2">
                        <label class="text-xs uppercase">Full Physical Address</label>
                        <textarea name="address" class="bg-surface-container-low rounded-xl p-3"
                            rows="2">{{ old('address') }}</textarea>
                    </div>
                    <div class="flex flex-col gap-2"><label class="text-xs uppercase">City</label>
                        <input name="city" value="{{ old('city') }}" class="bg-surface-container-low rounded-xl p-3"
                            type="text" />
                    </div>
                    <div class="flex flex-col gap-2"><label class="text-xs uppercase">District</label>
                        <input name="district" value="{{ old('district') }}" class="bg-surface-container-low rounded-xl p-3"
                            type="text" />
                    </div>
                    <div class="flex flex-col gap-2"><label class="text-xs uppercase">State</label>
                        <input name="state" value="{{ old('state') }}" class="bg-surface-container-low rounded-xl p-3"
                            type="text" />
                    </div>
                    <div class="flex flex-col gap-2"><label class="text-xs uppercase">Country</label>
                        <input name="country" value="{{ old('country') }}" class="bg-surface-container-low rounded-xl p-3"
                            type="text" />
                    </div>
                    <div class="flex flex-col gap-2"><label class="text-xs uppercase">Pincode</label>
                        <input name="pincode" value="{{ old('pincode') }}" class="bg-surface-container-low rounded-xl p-3"
                            type="text" />
                    </div>
                </div>
            </div>

            {{-- Education --}}
            <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2 flex flex-col gap-2"><label class="text-xs uppercase">Highest
                            Qualification</label>
                        <input name="qualification" value="{{ old('qualification') }}"
                            class="bg-surface-container-low rounded-xl p-3" type="text" />
                    </div>
                    <div class="md:col-span-2 flex flex-col gap-2"><label class="text-xs uppercase">College / School
                            Name</label>
                        <input name="college_name" value="{{ old('college_name') }}"
                            class="bg-surface-container-low rounded-xl p-3" type="text" />
                    </div>
                    <div class="flex flex-col gap-2"><label class="text-xs uppercase">Year of Passing</label>
                        <input name="year_of_passing" value="{{ old('year_of_passing') }}"
                            class="bg-surface-container-low rounded-xl p-3" type="number" />
                    </div>
                    <div class="flex flex-col gap-2"><label class="text-xs uppercase">Percentage / CGPA</label>
                        <input name="percentage" value="{{ old('percentage') }}"
                            class="bg-surface-container-low rounded-xl p-3" type="text" />
                    </div>
                </div>
            </div>

            {{-- Photo & Skills --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-surface-container-lowest rounded-xl p-8 shadow-sm text-center">
                    <input type="file" name="photo" class="text-sm" />
                </div>
                <div class="md:col-span-2 bg-surface-container-lowest rounded-xl p-8 shadow-sm space-y-4">
                    <div>
                        <label class="text-xs uppercase block mb-2">Languages Known</label>
                        <input name="languages" value="{{ old('languages') }}"
                            class="w-full bg-surface-container-low rounded-xl p-3 text-sm"
                            placeholder="e.g. English, Spanish" type="text" />
                    </div>
                    <div>
                        <label class="text-xs uppercase block mb-2">Interests & Hobbies</label>
                        <input name="interests" value="{{ old('interests') }}"
                            class="w-full bg-surface-container-low rounded-xl p-3 text-sm"
                            placeholder="e.g. Photography, Chess" type="text" />
                    </div>
                </div>
            </div>

            <div class="pt-10 flex justify-end gap-4">
                <a href="{{ route('form') }}"
                    class="px-8 py-3 bg-surface-container-highest text-on-surface font-bold rounded-xl">Discard Draft</a>
                <button type="submit" class="px-10 py-3 bg-primary-gradient text-white font-bold rounded-xl">Complete
                    Registration</button>
            </div>
        </form>
    </section>

    <!-- Success Message Ghost Modal (Initially Hidden) -->
    <div class="fixed inset-0 bg-inverse-surface/10 backdrop-blur-sm z-[60] flex items-center justify-center hidden">
        <div
            class="bg-surface-container-lowest/80 backdrop-blur-2xl p-10 rounded-2xl shadow-[0px_20px_40px_rgba(12,15,16,0.06)] text-center max-w-md">
            <div
                class="w-16 h-16 bg-primary-gradient text-white rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-3xl" data-icon="check">check</span>
            </div>
            <h3 class="text-2xl font-bold text-on-surface mb-2 tracking-tight">Registration Submitted</h3>
            <p class="text-on-surface-variant mb-8 font-body">The new profile for PersonLink has been successfully
                created and queued for verification.</p>
            <button class="w-full py-3 bg-primary text-white font-bold rounded-xl">View Directory</button>
        </div>
    </div>

@endsection