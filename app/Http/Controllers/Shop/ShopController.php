<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // URL-dən gələn 'search' sözünü tuturuq
        $search = $request->query('search');

        // Əgər axtarış sözü varsa, filtrlə, yoxdursa hamısını gətir
        $products = Product::when($search, function ($query, $search) {
            return $query->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('description', 'LIKE', "%{$search}%");
        })->latest()->get();

        // Səhifəyə yalnız mövcud məhsulları göndəririk
        return view('frontend.page.index', compact('products'));
    }

    // 1. YENİLƏNMİŞ SƏBƏT METODU (Dinamik hesablayır)
    public function cart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Əgər sessiyada kupon varsa, məbləği götür
        $discount = 0;
        if (session()->has('coupon')) {
            $discount = (float) session()->get('coupon.discount');
            
            // Endirim ümumi məbləğdən çox ola bilməz
            if ($discount > $total) {
                $discount = $total;
            }
        }

        $finalTotal = $total - $discount;

        return view('frontend.page.cart', compact('cart', 'total', 'discount', 'finalTotal'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name'     => $product->name,
                'quantity' => 1,
                'price'    => $product->price,
                'image'    => $product->image, 
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Məhsul səbətə əlavə edildi!');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Məhsul səbətdən silindi!');
    }

    // 2. YENİ KUPON TƏTBİQİ METODU (Yazdığın rəqəm qədər çıxır)
    public function applyCoupon(Request $request)
    {
        $code = $request->input('coupon_code');

        // Boşluq, hərf və ya mənfi ədəd daxil edilməsinin qarşısını alırıq
        if (empty($code) || !is_numeric($code) || $code <= 0) {
            return redirect()->back()->with('error', 'Zəhmət olmasa düzgün endirim məbləği daxil edin! (Məsələn: 20)');
        }

        $discountAmount = (float) $code;

        // Kupon məlumatını sessiyada saxlayırıq
        session()->put('coupon', [
            'code' => $code . ' AZN',
            'discount' => $discountAmount
        ]);

        return redirect()->back()->with('success', $discountAmount . ' ₼ endirim tətbiq olundu!');
    }

    // 3. KUPONU SİLMƏK (LƏĞV ETMƏK) METODU
    public function removeCoupon()
    {
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Kupon ləğv edildi.');
    }

    // 4. SİFARİŞİ REALLAŞDIRAN METOD
    public function checkout(Request $request)
    {
        $cart = session()->get('cart');

        if (!$cart) {
            return redirect()->back()->with('error', 'Səbətinizdə məhsul yoxdur!');
        }

        // Səbətdəki məhsulların ilkin cəmini hesabla
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Əgər kupon (endirim) tətbiq edilibsə, onu ümumi məbləğdən çıx
        $couponCode = null;
        if (session()->has('coupon')) {
            $discount = (float) session()->get('coupon.discount');
            $couponCode = session()->get('coupon.code');
            $total = $total - $discount;
            
            if ($total < 0) {
                $total = 0; 
            }
        }

        // Sifarişi orders cədvəlinə əlavə et
        $order = Order::create([
            'user_id'     => Auth::id(),
            'total_price' => $total, 
            'status'      => 'pending',
            'coupon_code' => $couponCode,
        ]);

        // Səbətdəki məhsulları tək-tək order_items cədvəlinə köçür
        foreach ($cart as $productId => $details) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $details['quantity'],
                'price'      => $details['price'],
            ]);
        }

        // Sifariş tamamlandıqdan sonra səbəti və kuponu sıfırla
        session()->forget('cart');
        session()->forget('coupon');

        return redirect()->route('orders.index')->with('success', 'Sifarişiniz uğurla tamamlandı və qəbul edildi!');
    }

    // 5. ÇATIŞMAYAN SİFARİŞLƏRİM METODU (Bunu mütləq əlavə etməliydik)
    public function orders()
    {
        // Giriş etmiş istifadəçinin sifarişlərini order_items və məhsul detalları ilə birlikdə çəkirik
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('frontend.page.orders', compact('orders'));
    }

    public function updateCart(Request $request)
{
    $id = $request->input('id');
    $quantity = (int) $request->input('quantity');
    $cart = session()->get('cart', []);

    if (isset($cart[$id]) && $quantity > 0) {
        $cart[$id]['quantity'] = $quantity;
        session()->put('cart', $cart);

        // Yeni fərdi məhsul cəmini və səbətin ümumi cəmini hesabla
        $itemTotal = number_format($cart[$id]['price'] * $quantity, 2) . ' ₼';
        
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $discount = 0;
        if (session()->has('coupon')) {
            $discount = (float) session()->get('coupon.discount');
            if ($discount > $total) $discount = $total;
        }
        $finalTotal = number_format($total - $discount, 2) . ' ₼';

        return response()->json([
            'success' => true,
            'itemTotal' => $itemTotal,
            'finalTotal' => $finalTotal
        ]);
    }

    return response()->json(['success' => false], 400);
}
}