<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Məhsullar — Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; color: #333; }

        .sidebar {
            position: fixed; left: 0; top: 0;
            width: 240px; height: 100vh;
            background: #1a1f2e; padding: 2rem 1.5rem;
        }
        .sidebar h2 { color: #fff; font-size: 1.2rem; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid #2d3548; }
        .sidebar a { display: block; color: #8892a4; text-decoration: none; padding: 0.6rem 0; font-size: 0.9rem; transition: color 0.2s; }
        .sidebar a:hover, .sidebar a.active { color: #fff; }

        .main { margin-left: 240px; padding: 2rem; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .topbar h1 { font-size: 1.4rem; font-weight: 600; }

        .layout { display: grid; grid-template-columns: 340px 1fr; gap: 1.5rem; }

        .card { background: #fff; border-radius: 10px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        .card h2 { font-size: 1rem; font-weight: 600; margin-bottom: 1.2rem; color: #1a1f2e; }

        label { display: block; font-size: 0.82rem; color: #666; margin-bottom: 4px; margin-top: 0.9rem; }
        label:first-of-type { margin-top: 0; }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%; padding: 0.6rem 0.85rem;
            border: 1px solid #ddd; border-radius: 8px;
            font-size: 0.9rem; outline: none;
            transition: border 0.2s; background: #fff;
            font-family: inherit;
        }
        input:focus, textarea:focus { border-color: #6c63ff; }
        textarea { resize: vertical; min-height: 80px; }

        input[type="file"] {
            width: 100%;
            padding: 0.5rem;
            border: 1px dashed #ddd;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            background: #fafafa;
        }

        .btn-submit {
            width: 100%; margin-top: 1.2rem;
            background: #1a1f2e; color: #fff;
            border: none; padding: 0.7rem;
            border-radius: 8px; font-size: 0.95rem;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-submit:hover { background: #2d3548; }

        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th { text-align: left; padding: 0.75rem 1rem; background: #f8f9fb; color: #666; font-weight: 500; }
        td { padding: 0.75rem 1rem; border-top: 1px solid #f0f0f0; vertical-align: middle; }
        tr:hover td { background: #fafafa; }

        .product-img {
            width: 52px; height: 52px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
            display: block;
        }

        .img-placeholder {
            width: 52px; height: 52px;
            background: #f4f4f4;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }

        .stock-badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 20px; font-size: 0.75rem; font-weight: 500;
        }
        .stock-ok  { background: #d1fae5; color: #065f46; }
        .stock-low { background: #fef3c7; color: #92400e; }
        .stock-out { background: #fee2e2; color: #991b1b; }

        .btn-delete {
            background: #fee2e2; color: #991b1b;
            border: none; padding: 5px 12px;
            border-radius: 6px; font-size: 0.82rem;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-delete:hover { background: #fca5a5; }

        .alert-success {
            background: #d1fae5; color: #065f46;
            padding: 0.75rem 1rem; border-radius: 8px;
            margin-bottom: 1rem; font-size: 0.9rem;
        }

        .error-text { color: #dc2626; font-size: 0.8rem; margin-top: 3px; display: block; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>⚙ Admin Panel</h2>
    <a href="{{ route('admin.index') }}">📦 Sifarişlər</a>
    <a href="{{ route('admin.products') }}" class="active">🛒 Məhsullar</a>
    <a href="{{ route('shop.index') }}">🛍 Mağaza</a>
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Çıxış</a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
</div>

<div class="main">
    <div class="topbar">
        <h1>Məhsullar</h1>
        <span style="color:#888; font-size:0.9rem;">{{ auth()->user()->name }}</span>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    <div class="layout">

        {{-- Sol: Əlavə etmə formu --}}
        <div class="card">
            <h2>Yeni məhsul əlavə et</h2>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label>Məhsul adı *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="məs. Nike Air Max" required>
                @error('name') <span class="error-text">{{ $message }}</span> @enderror

                <label>Qiymət (₼) *</label>
                <input type="number" name="price" value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                @error('price') <span class="error-text">{{ $message }}</span> @enderror

                <label>Stok miqdarı *</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
                @error('stock') <span class="error-text">{{ $message }}</span> @enderror

                <label>Təsvir</label>
                <textarea name="description" placeholder="Məhsul haqqında qısa məlumat...">{{ old('description') }}</textarea>
                @error('description') <span class="error-text">{{ $message }}</span> @enderror

                <label>Şəkil (jpg, png, webp — max 2MB)</label>
                <input type="file" name="image" accept="image/*">
                @error('image') <span class="error-text">{{ $message }}</span> @enderror

                <button type="submit" class="btn-submit">+ Əlavə et</button>
            </form>
        </div>

        {{-- Sağ: Məhsullar cədvəli --}}
        <div class="card">
            <h2>Mövcud məhsullar ({{ $products->count() }})</h2>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Şəkil</th>
                        <th>Ad</th>
                        <th>Qiymət</th>
                        <th>Stok</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td style="color:#aaa;">{{ $product->id }}</td>
                        <td>
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" class="product-img" alt="{{ $product->name }}">
                            @else
                                <div class="img-placeholder">📦</div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->description)
                                <br><small style="color:#aaa;">{{ Str::limit($product->description, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ number_format($product->price, 2) }} ₼</td>
                        <td>
                            @if($product->stock == 0)
                                <span class="stock-badge stock-out">Tükənib</span>
                            @elseif($product->stock <= 5)
                                <span class="stock-badge stock-low">Az ({{ $product->stock }})</span>
                            @else
                                <span class="stock-badge stock-ok">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.products.delete', $product->id) }}" method="POST"
                                  onsubmit="return confirm('Silmək istədiyinizdən əminsiniz?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Sil</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#aaa; padding:2rem;">Məhsul yoxdur</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>