@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-100 via-white to-blue-50 pt-24 pb-16">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
      <div>
        <h1 class="text-3xl font-extrabold text-blue-700 flex items-center gap-3">
          <span class="inline-flex -space-x-2">
            <span class="w-6 h-6 rounded-full bg-indigo-500/90 shadow"></span>
            <span class="w-6 h-6 -ml-2 rounded-full bg-fuchsia-500/90 shadow"></span>
          </span>
          Residents
        </h1>
        <p class="text-gray-600 text-sm">Manage and monitor all registered residents.</p>
      </div>

      <div class="flex flex-wrap items-center gap-3 mt-4 sm:mt-0">
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
          <!-- Add Resident -->
          <a href="{{ route('residents.createDetails') }}"
             class="inline-flex items-center px-4 py-2 rounded-lg font-semibold text-white
                    bg-gradient-to-r from-emerald-500 to-teal-600 shadow-md hover:shadow-lg
                    hover:from-emerald-600 hover:to-teal-700 transition-all">
            <i class="fas fa-user-plus mr-2"></i> Add Resident
          </a>
        @endif>

        <!-- Search -->
        <form method="GET" action="{{ route('residents.index') }}" class="flex items-center gap-2">
          <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search residents..."
            class="rounded-lg border border-gray-300 px-4 py-2 w-64 shadow-sm
                   focus:ring-2 focus:ring-indigo-400 focus:outline-none"
          >
          <button type="submit"
                  class="px-4 py-2 rounded-lg font-medium text-white
                         bg-gradient-to-r from-indigo-500 to-blue-600 shadow-md hover:shadow-lg
                         hover:from-indigo-600 hover:to-blue-700 transition-all">
            Search
          </button>
          @if(request('search'))
            <a href="{{ route('residents.index') }}"
               class="px-4 py-2 rounded-lg font-medium text-gray-800
                      bg-gradient-to-r from-gray-200 to-gray-300 shadow-md hover:shadow-lg
                      hover:from-gray-300 hover:to-gray-400 transition-all">
              Reset
            </a>
          @endif
        </form>
      </div>
    </div>

    <!-- Flash -->
    @if(session('success'))
      <div class="mb-6 rounded-xl bg-emerald-50 text-emerald-700 px-4 py-3 border border-emerald-200 shadow">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="mb-6 rounded-xl bg-rose-50 text-rose-700 px-4 py-3 border border-rose-200 shadow">
        {{ session('error') }}
      </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded-2xl shadow-xl ring-1 ring-black/5">
      <table class="min-w-full table-fixed text-sm text-slate-800">
        <!-- Fixed column widths -->
        <colgroup>
          <col class="w-16">          {{-- ID --}}
          <col class="w-64">          {{-- Name --}}
          <col class="w-44">          {{-- Contact --}}
          <col class="w-[30rem]">     {{-- Address --}}
          <col class="w-36">          {{-- Role --}}
          <col class="w-[19rem]">     {{-- Actions --}}
        </colgroup>

        <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white uppercase text-sm">
          <tr>
            <th class="py-3 px-4 text-left">ID</th>
            <th class="py-3 px-4 text-left">Name</th>
            <th class="py-3 px-4 text-left">Contact</th>
            <th class="py-3 px-4 text-left">Address</th>
            <th class="py-3 px-4 text-left">Role</th>
            <th class="py-3 px-4 text-center">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
          @forelse($residents as $resident)
            @php $role = optional($resident->user)->role ?? 'resident'; @endphp
            <tr class="hover:bg-slate-50 transition">
              <td class="py-3 px-4">{{ $resident->id }}</td>

              <td class="py-3 px-4 font-semibold truncate">
                {{ $resident->full_name }}
              </td>

              <td class="py-3 px-4 truncate">
                {{ $resident->contact ?? '—' }}
              </td>

              <!-- Location: fixed width, one line with ellipsis -->
              <td class="py-3 px-4 whitespace-nowrap overflow-hidden text-ellipsis">
                {{ $resident->address }}
              </td>

              <td class="py-3 px-4">
                @if($role === 'resident')
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-800">
                    Resident
                  </span>
                @elseif($role === 'staff')
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-200 text-blue-800">
                    Staff
                  </span>
                @else
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-200 text-emerald-800">
                    Admin
                  </span>
                @endif
              </td>

              <!-- Actions (fixed width, aligned) -->
              <td class="py-3 px-4">
                @if(auth()->user()->role === 'admin')
                  <div class="flex items-center justify-center gap-2">
                    <!-- Edit -->
                    <a href="{{ route('residents.edit', $resident->id) }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-white text-sm font-semibold
                              bg-gradient-to-r from-amber-400 to-yellow-500 shadow-md hover:shadow-lg
                              hover:from-amber-500 hover:to-yellow-600 transition-all">
                      <i class="fas fa-edit"></i> Edit
                    </a>

                    <!-- Delete -->
                    <form action="{{ route('residents.destroy', $resident->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this resident?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-white text-sm font-semibold
                                     bg-gradient-to-r from-rose-500 to-red-600 shadow-md hover:shadow-lg
                                     hover:from-rose-600 hover:to-red-700 transition-all">
                        <i class="fas fa-trash-alt"></i> Delete
                      </button>
                    </form>

                    <!-- Promote (disabled look for staff to keep width consistent) -->
                    @php $isStaff = ($role === 'staff'); @endphp
                    <form action="{{ $isStaff ? '#' : route('residents.promote', ['resident' => $resident->id]) }}"
                          method="POST" @if(!$isStaff) onsubmit="return confirm('Promote this resident to Staff?')" @endif>
                      @csrf
                      @if(!$isStaff)
                        <input type="hidden" name="role" value="staff">
                      @endif
                      <button type="submit"
                              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-white text-sm font-semibold shadow-md
                                     bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 hover:shadow-lg
                                     transition-all @if($isStaff) opacity-50 cursor-not-allowed pointer-events-none @endif">
                        <i class="fas fa-arrow-up"></i> Promote
                      </button>
                    </form>
                  </div>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-10 text-slate-500">
                <i class="fas fa-users-slash text-4xl mb-2"></i><br>
                No residents found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center flex-wrap gap-4">
      <p class="text-sm text-slate-600">
        Showing {{ $residents->count() }} of {{ $residents->total() }} residents
        (Laravel setting: {{ $residents->perPage() }})
      </p>
      <div>
        {{ $residents->links() }}
      </div>
    </div>

  </div>
</div>
@endsection
