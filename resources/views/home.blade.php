<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction for {{ $product->title ?? '' }}</title>
    @vite(['resources/js/echo.js'])
</head>

<body>
    <h2>Auction for Product: {{ $product->title ?? '' }}</h2>
    <div id="timer">Time remaining: <span id="countdown"></span></div>

    <h3>Current Bids:</h3>
    <ul id="bids-list">
        @forelse ($product->bids as $bid)
            <li>{{ $bid->user->name }} bid ${{ $bid->amount }} at {{ $bid->created_at }}</li>
        @empty
            <p>No bids yet.</p>
        @endforelse
    </ul>

    <form id="place-bid-form">
        <input type="number" id="bid-amount" placeholder="Enter your bid" required />
        <button type="submit">Place Bid</button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productId = {{ $product->id }};

            // Debug Echo initialization
            if (!window.Echo) {
                console.error('Echo is not defined. Check if echo.js is loaded correctly.');
                return;
            }

            // Subscribe to the public auction channel
            const channel = window.Echo.channel(`auction.${productId}.bids`);
            channel.subscribed(() => {
                console.log('Subscribed to auction channel: auction.' + productId + '.bids');
            }).listen('BidPlaced', (event) => {
                const bidsList = document.getElementById('bids-list');
                bidsList.innerHTML = ''; // Clear existing bids
                event.top_bids.forEach(bid => {
                    const newBid = document.createElement('li');
                    newBid.innerText = `${bid.user} bid $${bid.amount} at ${bid.timestamp}`;
                    bidsList.prepend(newBid);
                });
            });

            // Handle bid submission
            document.getElementById('place-bid-form').addEventListener('submit', function(e) {
                e.preventDefault();
                const bidAmount = parseFloat(document.getElementById('bid-amount').value);
                if (isNaN(bidAmount) || bidAmount <= 0) {
                    alert('Please enter a valid bid amount.');
                    return;
                }

                fetch(`/api/products/${productId}/bid`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': 'Bearer ' + localStorage.getItem('auth_token'),
                        },
                        body: JSON.stringify({
                            amount: bidAmount
                        })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Failed to place bid: ' + response
                            .statusText);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Bid placed:', data);
                        alert('Bid placed successfully!');
                    })
                    .catch(error => {
                        console.error('Error placing bid:', error);
                        alert('Failed to place bid: ' + error.message);
                    });
            });

            // Countdown timer
            function startTimer(endTime) {
                const timer = setInterval(() => {
                    const now = new Date();
                    const end = new Date(endTime);
                    const diff = end - now;
                    if (diff <= 0) {
                        clearInterval(timer);
                        document.getElementById('place-bid-form').style.display = 'none';
                        document.getElementById('countdown').innerText = 'Auction ended';
                        return;
                    }
                    const hours = Math.floor(diff / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                    document.getElementById('countdown').innerText = `${hours}h ${minutes}m ${seconds}s`;
                }, 1000);
            }
            startTimer('{{ $product->auction_end_at }}');

            // Disable form if auction has ended
            if (new Date('{{ $product->auction_end_at }}') < new Date()) {
                document.getElementById('place-bid-form').style.display = 'none';
                document.getElementById('countdown').innerText = 'Auction ended';
            }
        });
    </script>


</body>

</html>
