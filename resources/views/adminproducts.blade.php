@extends('layouts.app')

@section('content')

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
        <h1 class="title">Kelola Produk</h1>
        <a href="/products/add" class="btn-pink">➕ Tambah Produk Baru</a>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
    <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert-error">⚠️ {{ session('error') }}</div>
    @endif


    {{-- ================= DRINKS ================= --}}
    <div class="table-card" style="margin-bottom:24px">

        <h3 style="margin-bottom:16px;color:#ec4899">☕ Drinks & Coffee</h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Tambah Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($drinks as $product)
                <tr>

                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}"
                                style="width:50px;height:50px;object-fit:cover;border-radius:8px">
                        @else
                            <div style="width:50px;height:50px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px">
                                🍵
                            </div>
                        @endif
                    </td>

                    <td><strong>{{ $product->name }}</strong></td>

                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                    <td>
                        <span style="
                            padding:4px 12px;
                            border-radius:20px;
                            font-size:12px;
                            font-weight:600;
                            background:{{ $product->stock <= 5 ? '#fee2e2' : '#d1fae5' }};
                            color:{{ $product->stock <= 5 ? '#dc2626' : '#065f46' }}
                        ">
                            {{ $product->stock }} pcs
                        </span>
                    </td>

                    {{-- FORM TAMBAH STOK --}}
                    <td>
                        <form action="/products/{{ $product->id }}/stock" method="POST"
                            style="display:flex;gap:8px;align-items:center">
                            @csrf
                            <input type="number" name="stock" min="1" value="1"
                                style="width:70px;padding:6px 10px;border:1px solid #ddd;border-radius:8px;font-size:13px">
                            <button type="submit" class="btn-pink" style="padding:6px 14px;font-size:12px">
                                + Stok
                            </button>
                        </form>
                    </td>

                    {{-- AKSI EDIT & HAPUS --}}
                    <td>
                        <button class="btn-edit"
                            onclick="openEdit(
                                {{ $product->id }},
                                '{{ addslashes($product->name) }}',
                                {{ $product->price }},
                                {{ $product->stock }},
                                '{{ $product->category }}'
                            )">
                            ✏️ Edit
                        </button>

                        <form action="/products/{{ $product->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Hapus produk {{ $product->name }}?')">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#aaa;padding:20px">
                        Belum ada produk drink
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>


    {{-- ================= FOODS ================= --}}
    <div class="table-card">

        <h3 style="margin-bottom:16px;color:#ec4899">🍽️ Food & Beverages</h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Tambah Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($foods as $product)
                <tr>

                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}"
                                style="width:50px;height:50px;object-fit:cover;border-radius:8px">
                        @else
                            <div style="width:50px;height:50px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px">
                                🍱
                            </div>
                        @endif
                    </td>

                    <td><strong>{{ $product->name }}</strong></td>

                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                    <td>
                        <span style="
                            padding:4px 12px;
                            border-radius:20px;
                            font-size:12px;
                            font-weight:600;
                            background:{{ $product->stock <= 5 ? '#fee2e2' : '#d1fae5' }};
                            color:{{ $product->stock <= 5 ? '#dc2626' : '#065f46' }}
                        ">
                            {{ $product->stock }} pcs
                        </span>
                    </td>

                    {{-- FORM TAMBAH STOK --}}
                    <td>
                        <form action="/products/{{ $product->id }}/stock" method="POST"
                            style="display:flex;gap:8px;align-items:center">
                            @csrf
                            <input type="number" name="stock" min="1" value="1"
                                style="width:70px;padding:6px 10px;border:1px solid #ddd;border-radius:8px;font-size:13px">
                            <button type="submit" class="btn-pink" style="padding:6px 14px;font-size:12px">
                                + Stok
                            </button>
                        </form>
                    </td>

                    {{-- AKSI EDIT & HAPUS --}}
                    <td>
                        <button class="btn-edit"
                            onclick="openEdit(
                                {{ $product->id }},
                                '{{ addslashes($product->name) }}',
                                {{ $product->price }},
                                {{ $product->stock }},
                                '{{ $product->category }}'
                            )">
                            ✏️ Edit
                        </button>

                        <form action="/products/{{ $product->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Hapus produk {{ $product->name }}?')">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#aaa;padding:20px">
                        Belum ada produk food
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>


{{-- ================= MODAL EDIT PRODUK ================= --}}
<div id="editModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center">

    <div style="background:white;border-radius:16px;padding:32px;width:440px;max-width:90%">

        <h3 style="margin-bottom:20px">✏️ Edit Produk</h3>

        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="input-group" style="margin-bottom:12px">
                <label>Nama Produk</label>
                <input type="text" id="editName" name="name" required>
            </div>

            <div class="form-row">
                <div class="input-group">
                    <label>Harga</label>
                    <input type="number" id="editPrice" name="price" required>
                </div>
                <div class="input-group">
                    <label>Stok</label>
                    <input type="number" id="editStock" name="stock" required>
                </div>
            </div>

            <div class="input-group" style="margin:12px 0">
                <label>Kategori</label>
                <select id="editCategory" name="category" required>
                    <option value="drink">Drink</option>
                    <option value="food">Food</option>
                </select>
            </div>

            <div class="input-group" style="margin-bottom:20px">
                <label>Ganti Gambar <small style="color:#aaa">(kosongkan jika tidak diubah)</small></label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="display:flex;gap:12px">
                <button type="submit" class="btn-pink">Simpan</button>
                <button type="button" class="btn-cancel" onclick="closeEdit()">Batal</button>
            </div>

        </form>

    </div>

</div>


<script>
function openEdit(id, name, price, stock, category){
    document.getElementById('editModal').style.display = 'flex'
    document.getElementById('editForm').action = '/products/' + id
    document.getElementById('editName').value  = name
    document.getElementById('editPrice').value = price
    document.getElementById('editStock').value = stock
    document.getElementById('editCategory').value = category
}

function closeEdit(){
    document.getElementById('editModal').style.display = 'none'
}
</script>

@endsection