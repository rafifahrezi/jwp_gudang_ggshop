<div class="rounded-2xl" style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
    <div class="px-5 py-4 border-b" style="border-color: #F1F5F9;">
        <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Manajemen Pengguna</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr style="background: #F8FAFC;">
                    <th class="px-5 py-3 text-left"
                        style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                        No</th>
                    <th class="px-5 py-3 text-left"
                        style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                        Nama</th>
                    <th class="px-5 py-3 text-left"
                        style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                        Username</th>
                    <th class="px-5 py-3 text-left"
                        style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                        Role</th>
                    <th class="px-5 py-3 text-left"
                        style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                        Login Terakhir</th>
                    <th class="px-5 py-3 text-left"
                        style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                        Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-t hover:bg-slate-50/50 transition-colors" style="border-color: #F8FAFC;">
                        <td class="px-5 py-4 text-slate-400" style="font-size: 13px;">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center {{ $user->role === 'admin' ? 'bg-gradient-to-br from-sky-500 to-sky-700' : 'bg-gradient-to-br from-violet-500 to-violet-700' }}">
                                    <svg class="w-[13px] h-[13px] text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-slate-800" style="font-size: 13px; font-weight: 600;">
                                        {{ $user->name }}
                                    </span>
                                    <span class="text-slate-400" style="font-size: 11px;">
                                        {{ $user->email }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-500" style="font-size: 12.5px;">{{ $user->username }}</td>
                        <td class="px-5 py-4">
                            <span
                                class="flex items-center gap-1.5 w-fit px-2.5 py-1 rounded-lg {{ $user->role === 'admin' ? 'bg-sky-100 text-sky-700' : 'bg-violet-100 text-violet-700' }}"
                                style="font-size: 11px; font-weight: 600;">
                                @if ($user->role === 'admin')
                                    <svg class="w-[11px] h-[11px]" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                @else
                                    <svg class="w-[11px] h-[11px]" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                @endif
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-400" style="font-size: 12px;">
                            @if ($user->last_login_at)
                                {{ \Carbon\Carbon::parse($user->last_login_at)->format('d M Y H:i') }}
                            @else
                                Belum login
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                {{-- Tombol Edit --}}
                                <button
                                    @click="openEditPengguna({
                    id: {{ $user->id }},
                    name: '{{ addslashes($user->name) }}',
                    username: '{{ addslashes($user->username) }}',
                    email: '{{ addslashes($user->email) }}',
                    role: '{{ $user->role }}'
                })"
                                    class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-amber-50 transition-colors"
                                    style="border: 1px solid #FDE68A;" title="Edit">
                                    <svg class="w-[13px] h-[13px] text-amber-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </button>

                                {{-- Tombol Hapus --}}
                                <button @click="deletePengguna({{ $user->id }})"
                                    class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-red-50 transition-colors"
                                    style="border: 1px solid #FECACA;" title="Hapus">
                                    <svg class="w-[13px] h-[13px] text-red-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-400" style="font-size: 13px;">
                            Data pengguna belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
