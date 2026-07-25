@extends('layouts.app')

@section('content')

<div class="container">

    <h1 class="title">Metode Pembayaran</h1>

    @if(session('success'))
    <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert-error">⚠️ {{ session('error') }}</div>
    @endif

    {{-- FORM TAMBAH --}}
    <div class="form-card">

        <h3>Tambah Metode Pembayaran</h3>

        <form action="/payment-methods" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row">

                <div class="input-group">
                    <label>Nama Metode</label>
                    <input type="text" name="name" placeholder="Contoh: GoPay" required>
                </div>

                <div class="input-group">
                    <label>Kode <small style="color:#aaa">(huruf/angka, tanpa spasi)</small></label>
                    <input type="text" name="code" placeholder="Contoh: gopay" required>
                </div>

            </div>

            {{-- PILIHAN ICON --}}
            <div style="margin-bottom:16px">
                <label style="font-size:13px;font-weight:500;color:#555;display:block;margin-bottom:8px">
                    Icon
                </label>

                {{-- Toggle pilihan --}}
                <div style="display:flex;gap:12px;margin-bottom:12px">
                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                        <input type="radio" name="icon_type" value="emoji" checked
                            onchange="toggleIconType(this.value)">
                        <span style="font-size:13px">Emoji</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                        <input type="radio" name="icon_type" value="image"
                            onchange="toggleIconType(this.value)">
                        <span style="font-size:13px">Upload Gambar</span>
                    </label>
                </div>

                {{-- Input emoji --}}
                <div id="emoji-input">
                    <input type="text" name="icon_emoji" placeholder="Contoh: 💚"
                        maxlength="10"
                        style="padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:14px;width:200px">
                    <small style="display:block;margin-top:4px;color:#aaa">
                        Kosongkan untuk pakai icon default 💳
                    </small>
                </div>

                {{-- Input gambar --}}
                <div id="image-input" style="display:none">
                    <input type="file" name="icon_image" accept="image/*"
                        style="padding:8px;border:1px solid #ddd;border-radius:8px;font-size:13px;width:100%;max-width:400px">
                    <small style="display:block;margin-top:4px;color:#aaa">
                        Format: JPG, PNG. Ukuran max 1MB. Gambar akan otomatis diperkecil.
                    </small>
                </div>

            </div>

            <button type="submit" class="btn-pink">Tambah Metode</button>

        </form>

    </div>

    {{-- DAFTAR METODE --}}
    <div class="table-card">

        <h3>Daftar Metode Pembayaran</h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Nama</th>
                    <th>Kode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($methods as $method)
                <tr>

                    <td>
                        @if(str_starts_with($method->icon, 'img:'))
                            <img src="{{ asset(substr($method->icon, 4)) }}"
                                style="width:36px;height:36px;object-fit:contain;border-radius:6px">
                        @else
                            <span style="font-size:28px">{{ $method->icon }}</span>
                        @endif
                    </td>

                    <td><strong>{{ $method->name }}</strong></td>

                    <td>
                        <code style="background:#f3f4f6;padding:2px 8px;border-radius:4px">
                            {{ $method->code }}
                        </code>
                    </td>

                    <td>
                        <span style="
                            padding:4px 12px;
                            border-radius:20px;
                            font-size:12px;
                            font-weight:600;
                            background:{{ $method->is_active ? '#d1fae5' : '#fee2e2' }};
                            color:{{ $method->is_active ? '#065f46' : '#dc2626' }}
                        ">
                            {{ $method->is_active ? '✅ Aktif' : '❌ Nonaktif' }}
                        </span>
                    </td>

                    <td style="display:flex;gap:8px;align-items:center">

                        <form action="/payment-methods/{{ $method->id }}/toggle" method="POST">
                            @csrf
                            <button type="submit" class="btn-edit">
                                {{ $method->is_active ? '🔴 Nonaktifkan' : '🟢 Aktifkan' }}
                            </button>
                        </form>

                        <form action="/payment-methods/{{ $method->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Hapus metode {{ $method->name }}?')">
                                🗑️ Hapus
                            </button>
                        </form>

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#aaa;padding:30px">
                        Belum ada metode pembayaran
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

<script>
function toggleIconType(type) {
    document.getElementById('emoji-input').style.display = type === 'emoji' ? 'block' : 'none'
    document.getElementById('image-input').style.display = type === 'image' ? 'block' : 'none'
}
</script>

@endsection