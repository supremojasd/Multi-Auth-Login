
@extends('layouts.app')

@section('content')
<div class="min-h-[70vh]">
	<div class="max-w-6xl mx-auto px-4 py-8">
		<div class="flex items-center justify-between mb-6">
			<div>
				<h1 class="text-2xl font-semibold text-gray-800">Welcome back, {{ auth()->user()->name }}</h1>
				<p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
			</div>
			<div class="flex items-center gap-3">
				<a href="{{ url('/') }}" class="text-sm text-gray-600 hover:underline">Home</a>
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
			<div class="bg-white rounded shadow p-5">
				<div class="flex items-center justify-between">
					<div>
								<div class="text-xs text-gray-500">Saved items</div>
								<div id="saved-count" class="text-2xl font-bold text-gray-800">5</div>
					</div>
					<div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center">
						<svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4z"></path></svg>
					</div>
				</div>
			</div>

			<div class="bg-white rounded shadow p-5">
				<div class="flex items-center justify-between">
					<div>
						<div class="text-xs text-gray-500">Notifications</div>
						<div id="notif-count" class="text-2xl font-bold text-gray-800">1</div>
					</div>
					<div class="w-12 h-12 rounded-full bg-yellow-50 flex items-center justify-center">
						<svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3l-1 3h14l-1-3V8a6 6 0 00-6-6z"></path></svg>
					</div>
				</div>
			</div>

			<div class="bg-white rounded shadow p-5">
				<div class="flex items-center justify-between">
					<div>
						<div class="text-xs text-gray-500">Account</div>
						<div class="text-2xl font-bold text-gray-800">Member</div>
					</div>
					<div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center">
						<svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 100 12 6 6 0 000-12z"></path></svg>
					</div>
				</div>
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
			<div class="md:col-span-2 bg-white rounded shadow p-6">
					<h2 class="text-lg font-medium text-gray-800 mb-3">Recent activity</h2>
					@php
						$u = auth()->user();
						$activities = \App\Models\Activity::with(['actor','target'])
							->where(function($q) use ($u){
								$q->where('actor_id', $u->id)->orWhere('target_user_id', $u->id);
							})->latest()->limit(10)->get();
					@endphp

					@if($activities->isEmpty())
						<p class="text-sm text-gray-600">No recent activity to show.</p>
					@else
						<ul class="space-y-3 text-sm">
							@foreach($activities as $act)
								<li class="flex items-start gap-3">
									<div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs text-gray-700">{{ strtoupper(substr($act->actor?->name ?? 'S',0,1)) }}</div>
									<div>
										<div class="text-gray-800 text-sm">{{ $act->message }}</div>
										<div class="text-xs text-gray-500">{{ $act->created_at->diffForHumans() }}</div>
									</div>
								</li>
							@endforeach
						</ul>
					@endif
			</div>

	    <aside class="bg-white rounded shadow p-6">
				<h3 class="text-sm font-semibold text-gray-700 mb-3">Quick links</h3>
				<ul class="space-y-2 text-sm">
		    <li><a href="{{ route('profile.edit') }}" class="text-indigo-600 hover:underline">Account settings</a></li>
		    <li><a href="{{ route('profile.show') }}" class="text-indigo-600 hover:underline">Profile</a></li>
				</ul>
			</aside>
		</div>
	</div>
</div>
@endsection

	@push('scripts')
	<script>
	document.addEventListener('DOMContentLoaded', function(){
		const savedEl = document.getElementById('saved-count');
		const notifEl = document.getElementById('notif-count');
		const url = "{{ route('api.user.counts') }}";

		async function fetchCounts(){
			try{
				const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
				if(!res.ok) return;
				const data = await res.json();
				if(savedEl) savedEl.textContent = data.saved ?? savedEl.textContent;
				if(notifEl) notifEl.textContent = data.unread ?? notifEl.textContent;
			}catch(err){
				console.debug('counts fetch err', err);
			}
		}

		fetchCounts();
		setInterval(fetchCounts, 10000); // every 10s
	});
	</script>
	@endpush
