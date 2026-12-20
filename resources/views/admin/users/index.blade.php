@extends('admin.layouts.app')

@section('title', 'Passengers')

@section('content')
    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        <div class="md:col-span-2">
            <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Name or email</label>
            <input id="search" name="search" type="text" value="{{ $filters['search'] }}" placeholder="Search accounts"
                   class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
        </div>
        <div>
            <label for="role" class="block text-xs font-semibold text-slate-600 mb-1">Role</label>
            <select id="role" name="role" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-red-500">
                <option value="">Everyone</option>
                <option value="passenger" @selected($filters['role'] === 'passenger')>Passengers</option>
                <option value="admin" @selected($filters['role'] === 'admin')>Administrators</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2 rounded-xl text-sm transition">
                <i class="fa-solid fa-filter mr-1"></i> Filter
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="text-left font-semibold px-5 py-3">Name</th>
                        <th class="text-left font-semibold px-5 py-3">Email</th>
                        <th class="text-left font-semibold px-5 py-3">Role</th>
                        <th class="text-left font-semibold px-5 py-3">Joined</th>
                        <th class="text-right font-semibold px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs font-bold shrink-0">
                                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-slate-800">{{ $user->name }}</span>
                                    @if ($user->is(auth()->user()))
                                        <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">You</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>
                            <td class="px-5 py-3">
                                @if ($user->is_admin)
                                    <span class="text-xs font-bold bg-red-50 text-red-700 px-2.5 py-1 rounded-full"><i class="fa-solid fa-user-shield mr-1"></i>Admin</span>
                                @else
                                    <span class="text-xs font-bold bg-sky-50 text-sky-700 px-2.5 py-1 rounded-full">Passenger</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-500 whitespace-nowrap">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" title="Edit"
                                       class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 flex items-center justify-center transition">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                    @unless ($user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Delete the account for {{ addslashes($user->email) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete"
                                                    class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No accounts match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links() }}
@endsection
