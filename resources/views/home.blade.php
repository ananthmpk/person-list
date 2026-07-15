@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-10">
    <div class="flex items-end justify-between">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight mb-2">Administrative Dashboard</h2>
            <p class="text-on-surface-variant font-body">Overview of personnel metrics and directory management.</p>
        </div>
        <a href="{{ route('form') }}"
           class="bg-gradient-to-br from-primary to-primary-container text-on-primary-fixed px-6 py-3 rounded-xl flex items-center gap-2 font-semibold shadow-lg">
            <span class="material-symbols-outlined">person_add</span>
            Add Person
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl">{{ session('success') }}</div>
    @endif

    <section class="space-y-6">
        <div class="bg-surface-container-lowest rounded-xl p-2">
            <table class="w-full text-left border-separate border-spacing-y-4 px-4">
                <thead>
                    <tr class="text-on-surface-variant font-label text-[11px] uppercase tracking-[0.1em]">
                        <th class="pb-2 pl-4">Name</th>
                        <th class="pb-2">Email Address</th>
                        <th class="pb-2">Mobile</th>
                        <th class="pb-2">City</th>
                        <th class="pb-2">Status</th>
                        <th class="pb-2 text-right pr-4">Action</th>
                    </tr>
                </thead>
                <tbody class="text-body-md text-on-surface">
                    @forelse($persons as $person)
                    <tr class="group hover:bg-surface-container-low transition-colors rounded-lg">
                        <td class="py-5 pl-4 first:rounded-l-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary font-bold">
                                    {{ strtoupper(substr($person->full_name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-bold">{{ $person->full_name }}</p>
                                    <p class="text-xs text-on-surface-variant">Added {{ $person->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-5">{{ $person->email }}</td>
                        <td class="py-5 text-sm">{{ $person->mobile }}</td>
                        <td class="py-5">{{ $person->city }}</td>
                        <td class="py-5">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase">
                                {{ $person->status }}
                            </span>
                        </td>
                        <td class="py-5 text-right pr-4 last:rounded-r-xl">
                            <a href="{{ route('persons.show', $person->id) }}" class="text-primary font-bold text-sm hover:underline mr-3">View</a>
                            <a href="{{ route('persons.edit', $person->id) }}" class="text-on-surface-variant font-bold text-sm hover:underline mr-3">Edit</a>
                            <form action="{{ route('persons.destroy', $person->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this person?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error font-bold text-sm hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-8 text-center text-on-surface-variant">No persons found. Add one!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">{{ $persons->links() }}</div>
    </section>
</div>
@endsection