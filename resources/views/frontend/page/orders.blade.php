@extends('frontend.layout.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8" style="font-family: sans-serif; min-height: 60vh;">
    <h2 class="text-3xl font-bold text-slate-800 mb-6" style="font-size: 24px; margin-bottom: 20px;">Sifarişlərim</h2>

    @if(session('success'))
        <div style="margin-bottom: 20px; padding: 15px; background-color: #d1e7dd; color: #0f5132; border-radius: 8px;">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->isEmpty())
        <div style="text-align: center; padding: 40px; background: white; border-radius: 12px; border: 1px dashed #ccc;">
            <p style="color: #666; margin-bottom: 15px;">Hələ heç bir sifarişiniz yoxdur.</p>
            <a href="{{ route('shop.index') }}" style="display: inline-block; padding: 10px 20px; background-color: #0d6efd; color: white; text-decoration: none; border-radius: 8px;">
                Alış-verişə Başla
            </a>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 20px;">
            @foreach($orders as $order)
                <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #edf2f7; padding-bottom: 15px; margin-bottom: 15px; flex-wrap: wrap; gap: 15px;">
                        <div>
                            <span style="font-size: 12px; color: #718096; display: block;">SİFARİŞ ID</span>
                            <span style="font-weight: bold; color: #1a202c;">#ORD-{{ $order->id }}</span>
                        </div>
                        <div>
                            <span style="font-size: 12px; color: #718096; display: block;">TARİX</span>
                            <span style="color: #4a5568;">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                        </div>
                        <div>
                            <span style="font-size: 12px; color: #718096; display: block;">STATUS</span>
                            <span style="display: inline-block; padding: 4px 10px; font-size: 12px; font-weight: bold; border-radius: 20px; background-color: #feebc8; color: #c05621;">
                                Gözləmədə
                            </span>
                        </div>
                        <div>
                            <span style="font-size: 12px; color: #718096; display: block;">YEKUN MƏBLƏĞ</span>
                            <span style="font-size: 18px; font-weight: bold; color: #2b6cb0;">{{ number_format($order->total_price, 2) }} ₼</span>
                        </div>
                    </div>

                    @if($order->coupon_code)
                        <div style="padding: 8px 12px; background-color: #f0fff4; color: #22543d; font-size: 14px; border-radius: 6px;">
                            <strong>Tətbiq olunan endirim:</strong> {{ $order->coupon_code }}
                        </div>
                    @endif

                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection