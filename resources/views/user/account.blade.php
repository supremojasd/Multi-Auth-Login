@extends('layouts.app')

@section('content')
<div class="min-h-[70vh]">
    <div class="max-w-3xl mx-auto px-4 py-8">
        <div class="bg-white shadow rounded p-6">
            <h1 class="text-2xl font-semibold mb-4">Account settings</h1>

            @if(session('status'))
                <div class="mb-4 p-3 bg-green-50 border border-green-100 text-green-700 rounded">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('user.account.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full border rounded px-3 py-2" />
                    @error('name')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full border rounded px-3 py-2" />
                    @error('email')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">New password (leave blank to keep current)</label>
                    <input name="password" type="password" class="mt-1 block w-full border rounded px-3 py-2" />
                    @error('password')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Confirm password</label>
                    <input name="password_confirmation" type="password" class="mt-1 block w-full border rounded px-3 py-2" />
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('user.dashboard') }}" class="mr-3 inline-flex items-center px-4 py-2 border border-gray-300 rounded text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const form = document.querySelector('form[action="{{ route('user.account.update') }}"]');
    if (!form) return;
    form.addEventListener('submit', async function(e){
        e.preventDefault();
        clearErrors();
        const url = form.action;
        const formData = new FormData(form);
        formData.append('_method','PUT');
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value },
                body: formData
            });
            if (res.status === 422) {
                const data = await res.json();
                showErrors(data.errors || {});
                return;
            }
            if (!res.ok) throw new Error('Save failed');
            // success — redirect to dashboard
            window.location.href = '{{ route('user.dashboard') }}';
        } catch (err) {
            console.error(err);
            alert('An error occurred while saving.');
        }
    });

    function clearErrors(){
        document.querySelectorAll('.text-red-600').forEach(el => el.textContent = '');
    }
    function showErrors(errors){
        Object.keys(errors).forEach(k => {
            const msg = errors[k] && errors[k][0] ? errors[k][0] : errors[k];
            // find input by name
            const input = document.querySelector('[name="'+k+'"]');
            if (input) {
                let errEl = input.parentElement.querySelector('.text-red-600');
                if (!errEl) {
                    errEl = document.createElement('div'); errEl.className='text-red-600 text-sm mt-1'; input.parentElement.appendChild(errEl);
                }
                errEl.textContent = msg;
            }
        });
    }
});
</script>
@endpush
