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
                                <th>Total Amount</th>
                                <td>${{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge {{ (function () use ($order) {
        return match (strtolower($order->status ?? 'unknown')) {
            'pending' => 'bg-warning text-dark',
            'processing' => 'bg-info text-dark',
            'shipped' => 'bg-primary',
            'delivered' => 'bg-success',
            'confirmed' => 'bg-success',
            'cancelled' => 'bg-danger',
            default => 'bg-secondary'
        };
    })() }}">{{ ucfirst($order->status ?? 'unknown') }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Ordered At</th>
                                <td>
                                    @if ($order->ordered_at)
                                        Date: {{ $order->ordered_at->format('d, F, Y (l)') }}<br>
                                        Time: {{ $order->ordered_at->setTimezone('America/New_York')->format('h:i A (T)') }}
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
                                <th>Notes</th>
                                <td>{{ $order->notes ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Payment Information</h4>
                        <table class="table table-bordered">
                            <tr>
                                <th>Payer</th>
                                <td>{{ $order->payment && $order->payment->user ? $order->payment->user->name : 'N/A' }}
                                </td>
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
                                    <span class="badge {{ (function () use ($order) {
        return match (strtolower($order->payment->status ?? 'unknown')) {
            'pending' => 'bg-warning text-dark',
            'completed' => 'bg-success',
            'failed' => 'bg-danger',
            'refunded' => 'bg-info text-dark',
            default => 'bg-secondary'
        };
    })() }}">{{ ucfirst($order->payment->status ?? 'unknown') }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12 mt-4">
                        <h4>Order Items</h4>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Subtotal</th>
                                    <th>Bid Info</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->product ? $item->product->title : 'N/A' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->unit_price, 2) }}</td>
                                        <td>${{ number_format($item->subtotal, 2) }}</td>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection