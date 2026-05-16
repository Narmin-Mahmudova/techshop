<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .sidebar {
            position: fixed; left: 0; top: 0;
            width: 240px; height: 100vh;
            background: #1a1f2e;
            padding: 2rem 1.5rem;
        }

        .sidebar h2 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #2d3548;
        }

        .sidebar a {
            display: block;
            color: #8892a4;
            text-decoration: none;
            padding: 0.6rem 0;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .sidebar a:hover, .sidebar a.active { color: #fff; }

        .main {
            margin-left: 240px;
            padding: 2rem;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .topbar h1 { font-size: 1.4rem; font-weight: 600; }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 1.2rem 1.5rem;
            border-left: 4px solid #6c63ff;
        }

        .stat-card.pending  { border-color: #f59e0b; }
        .stat-card.processing { border-color: #3b82f6; }
        .stat-card.completed { border-color: #10b981; }

        .stat-card p { font-size: 0.8rem; color: #888; margin-bottom: 4px; }
        .stat-card h3 { font-size: 1.6rem; font-weight: 700; }

        .card {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th { text-align: left; padding: 0.75rem 1rem; background: #f8f9fb; color: #666; font-weight: 500; }
        td { padding: 0.75rem 1rem; border-top: 1px solid #f0f0f0; vertical-align: middle; }
        tr:hover td { background: #fafafa; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge.pending    { background: #fef3c7; color: #92400e; }
        .badge.processing { background: #dbeafe; color: #1e40af; }
        .badge.completed  { background: #d1fae5; color: #065f46; }
        .badge.cancelled  { background: #fee2e2; color: #991b1b; }

        select {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 0.85rem;
            background: #fff;
            cursor: pointer;
        }

        .btn-save {
            background: #1a1f2e;
            color: #fff;
            border: none;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.82rem;
            cursor: pointer;
            margin-left: 4px;
        }

        .btn-save:hover { background: #2d3548; }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>⚙ Admin Panel</h2>
    <a href="{{ route('admin.index') }}" class="active">📦 Sifarişlər</a>
    <a href="{{ route('shop.index') }}">🛍 Mağaza</a>
    <a href="{{ route('admin.products') }}">🛒 Məhsullar</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        🚪 Çıxış
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</div>

<div class="main">
    <div class="topbar">
        <h1>Sifarişlər</h1>
        <span style="color:#888; font-size:0.9rem;">{{ auth()->user()->name }}</span>
    </div>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    <div class="stats">
        <div class="stat-card">
            <p>Ümumi</p>
            <h3>{{ $stats['total'] }}</h3>
        </div>
        <div class="stat-card pending">
            <p>Gözləmədə</p>
            <h3>{{ $stats['pending'] }}</h3>
        </div>
        <div class="stat-card processing">
            <p>İşlənir</p>
            <h3>{{ $stats['processing'] }}</h3>
        </div>
        <div class="stat-card completed">
            <p>Tamamlandı</p>
            <h3>{{ $stats['completed'] }}</h3>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Müştəri</th>
                    <th>Məbləğ</th>
                    <th>Kupon</th>
                    <th>Status</th>
                    <th>Tarix</th>
                    <th>Əməliyyat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? '—' }}</td>
                    <td>{{ number_format($order->total_price, 2) }} ₼</td>
                    <td>{{ $order->coupon_code ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $order->status }}">
                            @switch($order->status)
                                @case('pending')    Gözləmədə @break
                                @case('processing') İşlənir   @break
                                @case('completed')  Tamamlandı @break
                                @case('cancelled')  Ləğv edildi @break
                            @endswitch
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.order.status', $order->id) }}" method="POST" style="display:flex; align-items:center; gap:4px;">
                            @csrf
                            <select name="status">
                                <option value="pending"    @selected($order->status == 'pending')>Gözləmədə</option>
                                <option value="processing" @selected($order->status == 'processing')>İşlənir</option>
                                <option value="completed"  @selected($order->status == 'completed')>Tamamlandı</option>
                                <option value="cancelled"  @selected($order->status == 'cancelled')>Ləğv et</option>
                            </select>
                            <button type="submit" class="btn-save">Saxla</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#aaa; padding:2rem;">Sifariş yoxdur</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>