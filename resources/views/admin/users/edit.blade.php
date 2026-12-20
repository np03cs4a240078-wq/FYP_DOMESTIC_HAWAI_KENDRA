@extends('admin.layouts.app')

@section('title', 'Edit '.$user->name)

@section('content')
    @php
        $input = 'w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-red-500';
        $label = 'block text-xs font-semibold text-slate-600 mb-1';
    @endphp

    <form method="POST" action="{{ route('admin.users.update', $user) }}"
          class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4 max-w-xl">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="{{ $label }}">Full name</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="{{ $input }}" />
        </div>
        <div>
            <label for="email" class="{{ $label }}">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="{{ $input }}" />
        </div>
        <div>
            <label for="password" class="{{ $label }}">New password</label>
            <input id="password" name="password" type="password" placeholder="Leave blank to keep the current password" class="{{ $input }}" />
        </div>

        <input type="hidden" name="is_admin" value="0" />
        <label class="flex items-start gap-3 bg-slate-50 border border-slate-200 rounded-xl p-3">
            <input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $user->is_admin))
                   class="mt-0.5 rounded border-slate-300 text-red-600 focus:ring-red-500" />
            <span>
                <span class="block text-sm font-semibold text-slate-800">Administrator</span>
                <span class="block text-xs text-slate-500">Can open this admin dashboard and manage flights and accounts.</span>
            </span>
        </label>

        <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-5 py-2.5 rounded-xl text-sm transition">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Save changes
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Cancel</a>
        </div>
    </form>
@endsection
