@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 pt-24 pb-16">
  <div class="max-w-4xl mx-auto px-4 space-y-8">

    @if(session('success'))
      <div class="rounded-xl bg-green-50 text-green-700 px-5 py-4 shadow">
        {{ session('success') }}
      </div>
    @endif

    {{-- Header Card --}}
    <div class="rounded-3xl bg-white/90 backdrop-blur-md shadow-xl ring-1 ring-black/5">
      <div class="px-6 sm:px-10 py-8 border-b border-slate-100 flex flex-col md:flex-row md:items-start md:justify-between gap-4">
        <div class="min-w-0">
          <h1 class="text-2xl font-extrabold text-slate-900">{{ $incident->title }}</h1>
          <p class="mt-3 text-slate-700">{{ $incident->description }}</p>
        </div>

        <div class="flex gap-2">
          <a href="{{ route('incidents.index') }}"
             class="px-4 py-2 rounded-lg text-white font-semibold shadow-md transition
                    bg-gradient-to-r from-slate-500 to-slate-700 hover:from-slate-600 hover:to-slate-800">
            ← Back to list
          </a>

          @can('manage-incidents')
            <a href="{{ route('incidents.edit', $incident) }}"
               class="px-4 py-2 rounded-lg text-white font-semibold shadow-md transition
                      bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700">
              Edit
            </a>
          @endcan
        </div>
      </div>

      {{-- Meta (no icons; clean colored chips) --}}
      <div class="px-6 sm:px-10 py-6 grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center rounded-full px-2.5 py-1 bg-indigo-50 text-indigo-700 font-medium">Reported by</span>
          <p class="text-slate-800">{{ optional($incident->reporter)->name ?? 'Anonymous' }}</p>
        </div>

        <div class="flex items-center gap-3">
          <span class="inline-flex items-center rounded-full px-2.5 py-1 bg-emerald-50 text-emerald-700 font-medium">Reported on</span>
          <p class="text-slate-800">{{ $incident->created_at->format('F j, Y g:i A') }}</p>
        </div>

        <div class="flex items-center gap-3">
          <span class="inline-flex items-center rounded-full px-2.5 py-1 bg-sky-50 text-sky-700 font-medium">Location</span>
          <p class="text-slate-800">{{ $incident->location ?? '—' }}</p>
        </div>

        <div class="flex items-center gap-3">
          <span class="inline-flex items-center rounded-full px-2.5 py-1 bg-violet-50 text-violet-700 font-medium">Incident time</span>
          <p class="text-slate-800">{{ $incident->incident_at ? $incident->incident_at->format('F j, Y g:i A') : '—' }}</p>
        </div>
      </div>
    </div>

    {{-- Comments --}}
    <div class="rounded-3xl bg-white/90 backdrop-blur-md shadow-xl ring-1 ring-black/5">
      <div class="px-6 sm:px-10 py-6 border-b border-slate-100">
        <h2 class="text-lg font-extrabold text-slate-900">Comments</h2>
      </div>

      <div class="px-6 sm:px-10 py-6">
        @php
          $user = auth()->user();
          $isReporter = $user && $incident->user_id !== null && (int)$incident->user_id === (int)$user->id;
          $isModerator = $user && in_array($user->role, ['admin','staff'], true);
        @endphp

        @if($isReporter || $isModerator)
          <form action="{{ route('incidents.comments.store', $incident) }}" method="POST" class="space-y-3 mb-8">
            @csrf
            <textarea name="body" rows="3" placeholder="Write your comment…"
                      class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-800
                             focus:border-purple-600 focus:ring-2 focus:ring-purple-300 transition" required>{{ old('body') }}</textarea>
            <div class="flex justify-end">
              <button type="submit"
                      class="px-5 py-2.5 rounded-xl text-white font-semibold shadow-md transition
                             bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700">
                Post Comment
              </button>
            </div>
          </form>
        @else
          <p class="text-sm text-slate-500 mb-6">
            Only the reporter and admins/staff can comment on this incident.
          </p>
        @endif

        @if($incident->comments->count())
          <div class="space-y-4">
            @foreach($incident->comments as $comment)
              <div class="rounded-2xl border border-slate-200 p-4 bg-white/70">
                <div class="flex items-center justify-between gap-3">
                  <p class="text-sm text-slate-700">
                    <span class="font-semibold">{{ optional($comment->author)->name ?? 'User #'.$comment->user_id }}</span>
                    <span class="text-slate-500">• {{ $comment->created_at->diffForHumans() }}</span>
                  </p>

                  @php $isOwner = $user && (int)$comment->user_id === (int)$user->id; @endphp
                  @if($isOwner || $isModerator)
                    <form action="{{ route('incidents.comments.destroy', [$incident, $comment]) }}"
                          method="POST" onsubmit="return confirm('Delete this comment?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="text-xs px-3 py-1.5 rounded-md font-semibold text-rose-50 shadow transition
                                     bg-gradient-to-r from-rose-500 to-rose-600 hover:from-rose-600 hover:to-rose-700">
                        Delete
                      </button>
                    </form>
                  @endif
                </div>
                <p class="mt-2 text-slate-900 whitespace-pre-line">{{ $comment->body }}</p>
              </div>
            @endforeach
          </div>
        @else
          <p class="text-slate-500">No comments yet.</p>
        @endif
      </div>
    </div>

  </div>
</div>
@endsection
