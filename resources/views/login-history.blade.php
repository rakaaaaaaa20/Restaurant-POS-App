@extends('layouts.app')

@section('content')

<div class="container">

    <h1 class="title" style="margin-bottom:24px">Riwayat Login Staff</h1>

    {{-- FILTER --}}
    <div class="filter-card">
        <form action="/login-history" method="GET">
            <div class="filter-row">
                <span style="font-size:13px;color:#555;font-weight:500">Filter:</span>

                <button type="submit" name="filter" value="today"
                    class="filter-btn {{ $range['filter'] === 'today' ? 'active' : '' }}">
                    📅 Hari Ini
                </button>

                <button type="submit" name="filter" value="week"
                    class="filter-btn {{ $range['filter'] === 'week' ? 'active' : '' }}">
                    📆 7 Hari Terakhir
                </button>

                <button type="submit" name="filter" value="month"
                    class="filter-btn {{ $range['filter'] === 'month' ? 'active' : '' }}">
                    🗓 Bulan Ini
                </button>

                <div class="filter-custom">
                    <input type="date" name="date_from"
                        value="{{ $range['date_from'] }}"
                        class="filter-date">
                    <span style="color:#aaa">s/d</span>
                    <input type="date" name="date_to"
                        value="{{ $range['date_to'] }}"
                        class="filter-date">
                    <button type="submit" name="filter" value="custom"
                        class="filter-btn {{ $range['filter'] === 'custom' ? 'active' : '' }}">
                        🔍 Cari
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="table-card" style="margin-top:20px">

        <h3 style="margin-bottom:16px;color:#333">
            Login Staff — {{ $range['label'] }}
        </h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Staff</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Waktu Login</th>
                    <th>Waktu Logout</th>
                    <th>Durasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($histories as $i => $h)
                <tr>
                    <td>{{ $histories->firstItem() + $i }}</td>
                    <td><strong>{{ $h->user->name ?? '-' }}</strong></td>
                    <td>{{ $h->user->username ?? '-' }}</td>
                    <td>
                        <span class="role-badge {{ $h->user->role ?? '' }}">
                            {{ $h->user->role === 'admin' ? '👑 Admin' : '🧾 Kasir' }}
                        </span>
                    </td>
                    <td>{{ $h->login_at->format('d M Y H:i') }}</td>
                    <td>
    @if($h->logout_at)
        {{ $h->logout_at->format('d M Y H:i') }}
    @elseif($h->login_at->diffInMinutes(now()) > 120)
        {{-- Lebih dari 2 jam tanpa logout = anggap offline --}}
        <span style="color:#aaa">Sesi Berakhir</span>
    @else
        <span style="color:#22c55e;font-weight:600">🟢 Online</span>
    @endif
</td>

<td>
    @if($h->logout_at)
        {{ $h->login_at->diffForHumans($h->logout_at, true) }}
    @elseif($h->login_at->diffInMinutes(now()) > 120)
        -
    @else
        -
    @endif
</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:#aaa;padding:40px">
                        📭 Belum ada riwayat login pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div style="margin-top:16px">
            {{ $histories->links() }}
        </div>

    </div>

</div>

@endsection