@extends('layouts.app')

@section('content')

<div class="container">

    <h1 class="title">Data Karyawan</h1>

    {{-- FORM TAMBAH KARYAWAN --}}
    <div class="form-card">

        <h3>Tambah Karyawan</h3>

        <form action="/employees" method="POST">
            @csrf

            <div class="form-row">

                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Nama lengkap" required>
                </div>

                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Username login" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min 6 karakter" required>
                </div>

                <div class="input-group">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="btn-pink">Tambah Karyawan</button>

        </form>

    </div>


    {{-- TABEL KARYAWAN --}}
    <div class="table-card">

        <h3>Daftar Karyawan</h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $i => $emp)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $emp->name }}</td>
                    <td>{{ $emp->username }}</td>
                    <td>
                        <span class="role-badge {{ $emp->role }}">
                            {{ $emp->role === 'admin' ? '👑 Admin' : '🧾 Kasir' }}
                        </span>
                    </td>
                    <td>
                        {{-- Edit --}}
                        <button class="btn-edit"
                            onclick="openEdit({{ $emp->id }}, '{{ $emp->name }}', '{{ $emp->username }}', '{{ $emp->role }}')">
                            ✏️ Edit
                        </button>

                        {{-- Hapus -- jangan hapus diri sendiri --}}
                        @if(auth()->id() != $emp->id)
                        <form action="/employees/{{ $emp->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Hapus karyawan {{ $emp->name }}?')">
                                🗑️ Hapus
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#aaa">Belum ada karyawan</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>


{{-- MODAL EDIT --}}
<div id="editModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">

    <div style="background:white;border-radius:16px;padding:32px;width:400px;max-width:90%">

        <h3 style="margin-bottom:20px">Edit Karyawan</h3>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" id="editName" name="name" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" id="editUsername" name="username" required>
            </div>

            <div class="input-group">
                <label>Password Baru <small style="color:#aaa">(kosongkan jika tidak diubah)</small></label>
                <input type="password" name="password" placeholder="Password baru">
            </div>

            <div class="input-group">
                <label>Role</label>
                <select id="editRole" name="role" required>
                    <option value="kasir">Kasir</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div style="display:flex;gap:12px;margin-top:20px">
                <button type="submit" class="btn-pink">Simpan</button>
                <button type="button" class="btn-cancel" onclick="closeEdit()">Batal</button>
            </div>

        </form>

    </div>

</div>


<script>
function openEdit(id, name, username, role){
    document.getElementById('editModal').style.display = 'flex'
    document.getElementById('editForm').action = '/employees/' + id
    document.getElementById('editName').value = name
    document.getElementById('editUsername').value = username
    document.getElementById('editRole').value = role
}

function closeEdit(){
    document.getElementById('editModal').style.display = 'none'
}
</script>

@endsection