<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen">

    {{-- Navbar --}}
    @include('partials.navbar')

    <div class="w-full max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8 mt-6">
        <h1 class="text-3xl font-extrabold text-blue-700 mb-8 text-center tracking-tight">Checkout</h1>

        @if($cartItems->count())
            <form method="POST" action="{{ route('user.checkout.place') }}">
                @csrf
                <table class="min-w-full border mb-8">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-2 border">Product</th>
                            <th class="p-2 border">Qty</th>
                            <th class="p-2 border">Price</th>
                            <th class="p-2 border">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            @php
                                $product = $item->product;
                                $qty = $item->quantity;
                                $price = $product->product_price;
                                $total = $qty * $price;
                            @endphp
                            <tr>
                                <td class="p-2 border flex items-center gap-2">
                                    @if($product->image_url)
                                        <img src="{{ asset($product->image_url) }}" alt="Product" class="w-10 h-10 object-cover rounded border">
                                    @endif
                                    <span>{{ $product->product_name }}</span>
                                </td>
                                <td class="p-2 border">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('user.cart.action', ['action' => 'dec', 'id' => $product->id]) }}"
                                           class="bg-gray-200 px-2 py-1 rounded text-lg {{ $qty <= 1 ? 'opacity-50 pointer-events-none' : '' }}">-</a>
                                        <span>{{ $qty }}</span>
                                        <a href="{{ route('user.cart.action', ['action' => 'inc', 'id' => $product->id]) }}"
                                           class="bg-gray-200 px-2 py-1 rounded text-lg {{ $qty >= $product->stock ? 'opacity-50 pointer-events-none' : '' }}">+</a>
                                        <a href="{{ route('user.cart.action', ['action' => 'del', 'id' => $product->id]) }}"
                                           class="ml-2 text-red-600 hover:underline" title="Remove">&#10005;</a>
                                    </div>
                                </td>
                                <td class="p-2 border">₹{{ number_format($price, 2) }}</td>
                                <td class="p-2 border">₹{{ number_format($total, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="p-2 border font-bold text-right">Grand Total</td>
                            <td class="p-2 border font-bold">₹{{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                {{-- User and Payment Info --}}
                <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold mb-1">Name:</label>
                        <input type="text" value="{{ auth()->user()->first_name }}" class="border rounded p-2 w-full" readonly>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Email:</label>
                        <input type="email" value="{{ auth()->user()->email }}" class="border rounded p-2 w-full" readonly>
                    </div>
                    <div>
                        <label for="phone" class="block font-semibold mb-1">Phone:</label>
                        <input type="text" name="phone" id="phone" class="border rounded p-2 w-full" required>
                    </div>
                    <div>
                        <label for="address" class="block font-semibold mb-1">Address:</label>
                        <input type="text" name="address" id="address" class="border rounded p-2 w-full" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="payment_mode" class="block font-semibold mb-2">Select Payment Method:</label>
                    <select name="payment_mode" id="payment_mode" class="border rounded p-2 w-full" required>
                            <option value="Online">Online Payment</option>
                            <option value="COD">Cash on Delivery</option>
                    </select>
                </div>


                <div class="flex justify-between">
                    <a href="{{ route('user.products') }}"
                       class="bg-gray-400 text-white px-6 py-2 rounded-lg shadow hover:bg-gray-500 transition">
                       Continue Shopping
                    </a>

                    <!-- Razorpay button (hidden initially) -->
                    <button type="button" id="rzp-button1" class="bg-green-600 text-white px-6 py-2 rounded-lg shadow hover:bg-green-700 transition hidden">
                        Pay with Razorpay
                    </button>

                    <!-- COD button (hidden initially until COD is selected) -->
                    <button type="submit" id="cod-button" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition hidden">
                        Place Order (COD)
                    </button>
                </div>

            </form>
        @else
            <div class="text-center text-gray-500 py-12">Your cart is empty.</div>
            <div class="flex justify-center mt-4">
                <a href="{{ route('user.products') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">Shop Now</a>
            </div>
        @endif
    </div>

    {{-- Razorpay & Script Section --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    // Show/hide buttons based on payment mode
    function togglePaymentFields() {
        const mode = document.getElementById('payment_mode').value;
        const rzpBtn = document.getElementById('rzp-button1');
        const codBtn = document.getElementById('cod-button');

        if (mode === 'Online') {
            rzpBtn.classList.remove('hidden');
            codBtn.classList.add('hidden');
        } else if (mode === 'COD') {
            codBtn.classList.remove('hidden');
            rzpBtn.classList.add('hidden');
        } else {
            rzpBtn.classList.add('hidden');
            codBtn.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        togglePaymentFields(); 
        document.getElementById('payment_mode')?.addEventListener('change', togglePaymentFields);
    });

    // Razorpay Payment Handler
    document.getElementById('rzp-button1')?.addEventListener('click', function(e) {
        e.preventDefault();

        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;

        if (!phone || !address) {
            alert("Please enter phone and address before proceeding.");
            return;
        }

        fetch("{{ route('razorpay.store.session') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ phone, address, payment_mode: "Online Payment" })
        })
        .then(res => res.json())
        .then(() => {
            const options = {
                key: "rzp_test_9YDKJLQynQoraO", 
                amount: {{ $grandTotal * 100 }},
                currency: "INR",
                name: "MyShop",
                description: "Order Payment",
                handler: function (response) {
                    window.location.href = "/payment/success?payment_id=" + response.razorpay_payment_id;
                },
                prefill: {
                    name: "{{ auth()->user()->first_name }}",
                    email: "{{ auth()->user()->email }}"
                },
                theme: { color: "#3399cc" }
            };
            const rzp = new Razorpay(options);
            rzp.open();
        });
    });
</script>
</body>
</html>
