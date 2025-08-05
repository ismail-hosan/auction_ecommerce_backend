@extends('backend.app')
@section('title', 'Order Details')
@section('content')
    <div class="app-content content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Details</h3>
                <a href="{{ route('order.list') }}" class="btn btn-primary float-end">Back to Orders</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Order Information</h4>
                        <table class="table table-bordered">
                            <tr>
                                <th>Order Number</th>
                                <td class="fw-bold">{{ $order->order_number }}</td>
                            </tr>
                            <tr>
                                <th>User</th>
                                <td>{{ $order->user ? $order->user->name : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Notes</th>
                                <td>{{ $order->notes ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Total Amount</th>
                                <td>${{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Tax Amount</th>
                                <td>{{ $order->tax_amount ? '$' . number_format($order->tax_amount, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Shipping Amount</th>
                                <td>{{ $order->shipping_amount ? '$' . number_format($order->shipping_amount, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Platform Fee</th>
                                <td>{{ $order->platform_fee ? '$' . number_format($order->platform_fee, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Seller Amount</th>
                                <td>{{ $order->seller_amount ? '$' . number_format($order->seller_amount, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Order Date & Time</th>
                                <td>
                                    @if ($order->ordered_at)
                                        {{ $order->ordered_at->format('d, F, Y') }}<br>
                                        {{ $order->ordered_at->setTimezone('America/New_York')->format('h:i A') }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Shipping Address</th>
                                <td>
                                    {{ $order->shipping_address ?
                                        ($order->shipping_address['street'] ?? '') . ', ' .
                                        ($order->shipping_address['city'] ?? '') . ', ' .
                                        ($order->shipping_address['country'] ?? '') . ' ' .
                                        ($order->shipping_address['postal_code'] ?? '') : 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Product Type</th>
                                <td>
                                    <span class="badge {{ match (strtolower($order->product_type ?? 'unknown')) {
                                        'sale' => 'bg-success',
                                        'auction' => 'bg-primary',
                                        default => 'bg-secondary'
                                    } }}">{{ ucfirst($order->product_type ?? 'unknown') }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge {{ match (strtolower($order->status ?? 'unknown')) {
                                        'pending' => 'bg-warning text-dark',
                                        'processing' => 'bg-info text-dark',
                                        'shipped' => 'bg-primary',
                                        'delivered' => 'bg-success',
                                        'confirmed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        default => 'bg-secondary'
                                    } }}">{{ ucfirst($order->status ?? 'unknown') }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Payment Information</h4>
                        <table class="table table-bordered">
                            <tr>
                                <th>Payer</th>
                                <td>{{ $order->payment && $order->payment->user ? $order->payment->user->name : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Amount</th>
                                <td>{{ $order->payment ? '$' . number_format($order->payment->amount, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Payment Method</th>
                                <td>{{ $order->payment ? ucfirst($order->payment->payment_method) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Transaction ID</th>
                                <td>{{ $order->payment ? $order->payment->transaction_id : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge {{ match (strtolower($order->payment->status ?? 'unknown')) {
                                        'pending' => 'bg-warning text-dark',
                                        'completed' => 'bg-success',
                                        'failed' => 'bg-danger',
                                        'refunded' => 'bg-info text-dark',
                                        default => 'bg-secondary'
                                    } }}">{{ ucfirst($order->payment->status ?? 'unknown') }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12 mt-4">
                        <h4>Order Items</h4>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Subtotal</th>
                                    <th>Shipping Cost</th>
                                    <th>Bid Info</th>
                                    <th>Attributes</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            @if($item->product && $item->product->first_image)
                                                <img src="{{ asset($item->product->first_image) }}" alt="{{ $item->product->title }}" style="width: 100px; height: auto;">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td>{{ $item->product ? $item->product->title : 'N/A' }}</td>
                                        <td>{!! $item->product ? $item->product->description : 'N/A' !!}</td>
                                        <td>{{ $item->product && $item->product->category ? $item->product->category->title : 'N/A' }}</td>
                                        <td>{{ $item->product && $item->product->subcategory ? $item->product->subcategory->title : 'N/A' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->unit_price, 2) }}</td>
                                        <td>${{ number_format($item->subtotal, 2) }}</td>
                                        <td>{{ $item->product && $item->product->shipping_cost ? '$' . number_format($item->product->shipping_cost, 2) : 'N/A' }}</td>
                                        <td>
                                            @if($item->productBid)
                                                Bid by {{ $item->productBid->user ? $item->productBid->user->name : 'N/A' }}:
                                                ${{ number_format($item->productBid->amount, 2) }}
                                                @if($item->productBid->is_winner)
                                                    <span class="badge bg-success">Winner</span>
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->attributes)
                                                @foreach($item->attributes as $key => $value)
                                                    <span>{{ ucfirst($key) }}: {{ $value }}</span><br>
                                                @endforeach
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $item->product ? ucfirst($item->product->status) : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-12 mt-4">
                        <h4>Financial Summary</h4>
                        <table class="table table-bordered">
                            <tr>
                                <th>Subtotal (Items)</th>
                                <td>${{ number_format($order->orderItems->sum('subtotal'), 2) }}</td>
                            </tr>
                            <tr>
                                <th>Tax Amount</th>
                                <td>{{ $order->tax_amount ? '$' . number_format($order->tax_amount, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Shipping Amount</th>
                                <td>{{ $order->shipping_amount ? '$' . number_format($order->shipping_amount, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Platform Fee</th>
                                <td>{{ $order->platform_fee ? '$' . number_format($order->platform_fee, 2) : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Total Amount</th>
                                <td class="fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection