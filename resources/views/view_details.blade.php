@extends('layouts.app')
@section('title', 'Profile View')

@section('content')
  <main class="pt-0 min-h-screen w-full">
    <div class="max-w-6xl mx-auto p-6 md:p-12">

      {{-- Success message (redirect vandhu update pannina) --}}
      @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-6">{{ session('success') }}</div>
      @endif

      {{-- Contextual Header --}}
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
          <nav class="flex items-center gap-2 text-on-surface-variant text-sm mb-2">
            <a href="{{ route('home') }}" class="hover:text-primary cursor-pointer">Directory</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="font-medium text-on-surface">Profile View</span>
          </nav>
          <h1 class="text-4xl font-headline font-extrabold tracking-tighter text-on-surface">
            {{ $person->full_name }}
          </h1>
          <p class="text-on-surface-variant font-medium mt-1">
            Registered {{ $person->created_at->format('M Y') }}
          </p>
        </div>
        <div class="flex items-center gap-3">
          <form action="{{ route('persons.destroy', $person->id) }}" method="POST"
            onsubmit="return confirm('Delete this profile? This cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit"
              class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-error bg-surface-container hover:bg-error/10 transition-all font-semibold text-sm active:scale-95">
              Delete
            </button>
          </form>
          <a href="{{ route('persons.edit', $person->id) }}"
            class="btn-primary-gradient flex items-center gap-2 px-6 py-2.5 rounded-xl text-on-primary-fixed shadow-lg shadow-primary/20 hover:shadow-primary/30 transition-all font-semibold text-sm active:scale-95">
            Edit Profile
          </a>
        </div>
      </div>

      {{-- Profile Bento Grid --}}
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

        {{-- Left Column: Photo & Contact --}}
        <div class="md:col-span-4 flex flex-col gap-6">
          {{-- Photo Card --}}
          <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
            <div
              class="aspect-square w-full rounded-xl overflow-hidden bg-surface-container-high mb-4 flex items-center justify-center">
              @if($person->photo)
                <img alt="Profile Photo" class="w-full h-full object-cover"
                  src="{{ asset('app-storage/' . $person->photo) }}" />
              @else
                <span class="material-symbols-outlined text-6xl text-on-surface-variant">person</span>
              @endif
            </div>
            <div class="flex flex-col items-center text-center">
              <span
                class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-bold uppercase tracking-widest">
                {{ strtoupper($person->status) }} MEMBER
              </span>
            </div>
          </div>

          {{-- Contact Card --}}
          <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm space-y-4">
            <h3 class="text-xs font-label uppercase tracking-widest text-on-surface-variant">Contact Information</h3>
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <div>
                  <p class="text-xs text-on-surface-variant">Email Address</p>
                  <p class="text-sm font-semibold">{{ $person->email }}</p>
                </div>
              </div>
              <div class="flex items-start gap-3">
                <div>
                  <p class="text-xs text-on-surface-variant">Phone Number</p>
                  <p class="text-sm font-semibold">{{ $person->mobile }}</p>
                </div>
              </div>
              <div class="flex items-start gap-3 border-t border-outline-variant/10 pt-4 mt-2">
                <div>
                  <p class="text-xs text-on-surface-variant">Full Residential Address</p>
                  <p class="text-sm font-semibold leading-relaxed">
                    {{ $person->address }}@if($person->address)<br />@endif
                    {{ $person->city }}@if($person->city && $person->state), @endif{{ $person->state }}
                    {{ $person->pincode }}<br />
                    {{ $person->country }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Right Column: Detailed Information --}}
        <div class="md:col-span-8 flex flex-col gap-6">

          {{-- Identity & Gender/Languages --}}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
              <h3 class="text-xs font-label uppercase tracking-widest text-on-surface-variant mb-6">Identity Details</h3>
              <div class="space-y-5">
                <div>
                  <p class="text-xs text-on-surface-variant mb-1">Full Legal Name</p>
                  <p class="text-md font-bold">{{ $person->full_name }}</p>
                </div>
                <div>
                  <p class="text-xs text-on-surface-variant mb-1">Father's Name</p>
                  <p class="text-md font-bold">{{ $person->father_name ?: '—' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <p class="text-xs text-on-surface-variant mb-1">Age</p>
                    <p class="text-md font-bold">{{ $person->age ? $person->age . ' Years' : '—' }}</p>
                  </div>
                  <div>
                    <p class="text-xs text-on-surface-variant mb-1">Marital Status</p>
                    <p class="text-md font-bold">{{ $person->marital_status ?: '—' }}</p>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <p class="text-xs text-on-surface-variant mb-1">Date of Birth</p>
                    <p class="text-md font-bold">
                      {{ $person->dob ? \Carbon\Carbon::parse($person->dob)->format('M d, Y') : '—' }}
                    </p>
                  </div>
                  <div>
                    <p class="text-xs text-on-surface-variant mb-1">Nationality</p>
                    <p class="text-md font-bold">{{ $person->country ?: '—' }}</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
              <h3 class="text-xs font-label uppercase tracking-widest text-on-surface-variant mb-6">Other Details</h3>
              <div class="space-y-5">
                <div>
                  <p class="text-xs text-on-surface-variant mb-1">Gender</p>
                  <p class="text-md font-bold">{{ ucfirst($person->gender ?: '—') }}</p>
                </div>
                <div>
                  <p class="text-xs text-on-surface-variant mb-1">Languages Spoken</p>
                  <p class="text-md font-bold">{{ $person->languages ?: '—' }}</p>
                </div>
              </div>
            </div>
          </div>

          {{-- Academic Details --}}
          <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
            <h3 class="text-xs font-label uppercase tracking-widest text-on-surface-variant mb-6">Academic Background</h3>
            <div class="space-y-6">
              @if($person->qualification || $person->college_name)
                <div class="flex gap-4">
                  <div>
                    <p class="text-sm font-bold">{{ $person->qualification ?: 'Not specified' }}</p>
                    <p class="text-xs text-on-surface-variant">
                      {{ $person->college_name }}
                      @if($person->year_of_passing) • {{ $person->year_of_passing }} @endif
                      @if($person->percentage) • {{ $person->percentage }} @endif
                    </p>
                  </div>
                </div>
              @else
                <p class="text-sm text-on-surface-variant">No academic details added.</p>
              @endif
            </div>
          </div>

          {{-- Hobbies & Interests --}}
          <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm">
            <h3 class="text-xs font-label uppercase tracking-widest text-on-surface-variant mb-4">Hobbies &amp; Interests
            </h3>
            <div class="flex flex-wrap gap-2">
              @forelse(explode(',', $person->interests ?? '') as $interest)
                @if(trim($interest))
                  <span
                    class="px-3 py-1 rounded-full bg-surface-container-low border-outline-variant/10 border text-xs font-semibold">
                    {{ trim($interest) }}
                  </span>
                @endif
              @empty
                <p class="text-sm text-on-surface-variant">No interests added.</p>
              @endforelse
            </div>
          </div>

        </div>
      </div>
    </div>
  </main>
@endsection