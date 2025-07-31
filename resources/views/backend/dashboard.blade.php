@extends('backend.app')

@section('title', 'Auction Dashboard')

@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <!-- <div class="content-header row">
                                                <div class="content-header-left col-md-9 col-12 mb-2">
                                                    <div class="row breadcrumbs-top">
                                                        <div class="col-12">
                                                            <h2 class="content-header-title float-left mb-0">Auction Dashboard</h2>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

            <div class="content-body">
                <!-- Stats Cards -->
                <div class="row">
                    <!-- Welcome Card -->
                    <div class="col-xl-4 col-md-6 col-12">
                        <div class="card card-congratulation-medal">
                            <div class="card-body">
                                <h5>Welcome {{ auth()->user()->name }}!</h5>
                                <p class="card-text font-small-3">Here's your platform overview</p>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Summary -->
                    <div class="col-xl-8 col-md-6 col-12">
                        <div class="row">
                            <!-- Users -->
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="card">
                                    <div class="card-header d-flex align-items-start pb-0">
                                        <div>
                                            <h2 class="text-bold-700 mb-0">{{ $stats['totalUsers'] }}</h2>
                                            <p>Total Users</p>
                                        </div>

                                        <div class="avatar bg-light-primary p-50 m-0">
                                            <div class="avatar-content">
                                                <i data-feather="users" class="avatar-icon font-medium-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Active Auctions -->
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="card">
                                    <div class="card-header d-flex align-items-start pb-0">
                                        <div>
                                            <h2 class="text-bold-700 mb-0">{{ $stats['activeAuctions'] }}</h2>
                                            <p>Active Auctions</p>
                                        </div>

                                        <div class="avatar bg-light-info p-50 m-0">
                                            <div class="avatar-content">
                                                <i data-feather="box" class="avatar-icon font-medium-5"></i>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <!-- Total Bids -->
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="card">
                                    <div class="card-header d-flex align-items-start pb-0">
                                        <div>
                                            <h2 class="text-bold-700 mb-0">{{ $stats['totalBids'] }}</h2>
                                            <p>Total Bids</p>
                                        </div>
                                        <div class="avatar bg-light-danger p-50 m-0">
                                            <div class="avatar-content">
                                                <i data-feather="award" class="avatar-icon font-medium-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Revenue -->
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="card">
                                    <div class="card-header d-flex align-items-start pb-0">
                                        <div>
                                            <h2 class="text-bold-700 mb-0">${{ number_format($stats['totalRevenue']) }}</h2>
                                            <p>Total Revenue</p>
                                        </div>
                                        <div class="avatar bg-light-success p-50 m-0">
                                            <div class="avatar-content">
                                                <i data-feather="dollar-sign" class="avatar-icon font-medium-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row match-height">
                    <!-- Bids Activity Chart -->
                    <div class="col-lg-8 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Bids Activity (Last 30 Days)</h4>
                            </div>
                            <div class="card-body">
                                <div id="bids-activity-chart"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Auction Status Chart -->
                    <div class="col-lg-4 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Auction Status</h4>
                            </div>
                            <div class="card-body">
                                <div id="auction-status-chart"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row match-height">
                    <!-- Auction Status Chart -->
                    <div class="col-lg-4 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Payment Status</h4>
                            </div>
                            <div class="card-body">
                                <div id="auction-status-chart1"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Bids Activity Chart -->
                    <div class="col-lg-8 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Order Activity (Last 30 Days)</h4>
                            </div>
                            <div class="card-body">
                                <div id="oreder-activity-charts"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Data -->
                <div class="row match-height">
                    <!-- Recent Products -->
                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Recent Products</h4>
                                <a href="{{ route('admin.product.index') }}" class="btn btn-sm btn-outline-primary">View
                                    All</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Type</th>
                                                <th>Price</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentData['products'] as $product)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar mr-1">
                                                                @php
                                                                    $images = is_array($product->images)
                                                                        ? $product->images
                                                                        : json_decode($product->images, true);
                                                                    $firstImage = !empty($images)
                                                                        ? asset($images[0])
                                                                        : asset(
                                                                            'backend/app-assets/images/elements/homepod.png',
                                                                        );
                                                                @endphp
                                                                <img src="{{ $firstImage }}" alt="Product"
                                                                    style="object-fit: cover" width="40"
                                                                    height="40" />
                                                            </div>
                                                            <div>
                                                                <div class="font-weight-bolder">
                                                                    {{ Str::limit($product->title, 20) }}
                                                                </div>
                                                                <div class="font-small-2 text-muted">
                                                                    {{ $product->category->title ?? 'N/A' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $product->type == 'auction' ? 'warning' : 'primary' }}">
                                                            {{ ucfirst($product->type) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($product->type == 'auction')
                                                            ${{ number_format($product->starting_price, 2) }}
                                                        @else
                                                            ${{ number_format($product->price, 2) }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $product->status == 'active' ? 'success' : 'secondary' }}">
                                                            {{ ucfirst($product->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Bids -->
                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Recent Bids</h4>
                            </div>
                            <div class="card-body">
                                <ul class="timeline">
                                    @foreach ($recentData['bids'] as $bid)
                                        <li class="timeline-item">
                                            <span class="timeline-point"></span>
                                            <div class="timeline-event">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <h6 class="mb-0">{{ $bid->user->name ?? '' }}</h6>
                                                    <span
                                                        class="text-muted">{{ $bid->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="mb-0">
                                                    Bid ${{ number_format($bid->amount, 2) }} on
                                                    <a href="#">{{ Str::limit($bid->product->title, 20) }}</a>
                                                </p>
                                                <span class="badge badge-{{ $bid->is_winner ? 'success' : 'primary' }}">
                                                    {{ $bid->is_winner ? 'Winning' : 'Active' }}
                                                </span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Row -->
                <div class="row match-height">
                    <!-- Top Auctions -->
                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Top Performing Auctions</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Bids</th>
                                                <th>Current Price</th>
                                                <th>Ends In</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($topAuctions as $auction)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar mr-1">
                                                                @php
                                                                    $images = is_array($auction->images)
                                                                        ? $auction->images
                                                                        : json_decode($auction->images, true);
                                                                    $firstImage = !empty($images)
                                                                        ? asset($images[0])
                                                                        : asset(
                                                                            'backend/app-assets/images/elements/homepod.png',
                                                                        );
                                                                @endphp
                                                                <img src="{{ $firstImage }}" alt="Auction"
                                                                    width="40">
                                                            </div>
                                                            <span>{{ Str::limit($auction->title, 20) }}</span>
                                                        </div>
                                                    </td>
                                                    <td>{{ $auction->bids_count }}</td>
                                                    <td>${{ number_format($auction->price) }}</td>
                                                    <td>
                                                        @if ($auction->auction_end_at > now())
                                                            {{ $auction->auction_end_at->diffForHumans() }}
                                                        @else
                                                            <span class="badge badge-secondary">Ended</span>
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

                    <!-- Distribution Charts -->
                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Platform Distribution</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="text-center mb-2">
                                            <h5>Product Types</h5>
                                            <div id="product-type-chart"></div>
                                            <div class="d-flex justify-content-around mt-1">
                                                <div>
                                                    <span class="badge badge-primary">Regular:
                                                        {{ $stats['regularProducts'] }}</span>
                                                </div>
                                                <div>
                                                    <span class="badge badge-warning">Auction:
                                                        {{ $stats['auctionProducts'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="text-center mb-2">
                                            <h5>User Types</h5>
                                            <div id="user-type-chart"></div>
                                            <div class="d-flex justify-content-around mt-1">
                                                <div>
                                                    <span class="badge badge-danger">Admins:
                                                        {{ $stats['adminCount'] }}</span>
                                                </div>
                                                <div>
                                                    <span class="badge badge-success">Users:
                                                        {{ $stats['regularUserCount'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Include ApexCharts -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> -->

    <script>
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {

            // Debugging - log the data we're working with
            console.log('Bids Data:', @json($bidsData));
            console.log('Dates:', @json($dates));
            console.log('Auction Status:', @json($auctionStatus));

            // Bids Activity Chart
            if (document.getElementById("bids-activity-chart")) {
                try {
                    const bidsOptions = {
                        chart: {
                            type: 'line',
                            height: 350,
                            toolbar: {
                                show: false
                            },
                            zoom: {
                                enabled: false
                            }
                        },
                        series: [{
                            name: 'Bids',
                            data: @json($bidsData)
                        }],
                        colors: ['#7367F0'],
                        dataLabels: {
                            enabled: false
                        },
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        markers: {
                            size: 5,
                            hover: {
                                size: 7
                            }
                        },
                        xaxis: {
                            categories: @json($dates),
                            labels: {
                                style: {
                                    colors: '#6E6B7B',
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            labels: {
                                style: {
                                    colors: '#6E6B7B',
                                    fontSize: '12px'
                                }
                            },
                            min: 0,
                            forceNiceScale: true
                        },
                        grid: {
                            borderColor: '#EBE9F1'
                        },
                        tooltip: {
                            enabled: true,
                            x: {
                                formatter: function(value) {
                                    return value; // Just show the date as is
                                }
                            }
                        }
                    };

                    const bidsChart = new ApexCharts(
                        document.querySelector("#bids-activity-chart"),
                        bidsOptions
                    );
                    bidsChart.render();

                    console.log('Bids chart rendered successfully');
                } catch (e) {
                    console.error('Error rendering bids chart:', e);
                }
            }

            // Auction Status Chart
            if (document.getElementById("auction-status-chart")) {
                try {
                    const statusOptions = {
                        chart: {
                            type: 'donut',
                            height: 350
                        },
                        labels: Object.keys(@json($auctionStatus)),
                        series: Object.values(@json($auctionStatus)),
                        colors: ['#28C76F', '#FF9F43', '#7367F0', '#EA5455'],
                        legend: {
                            position: 'bottom'
                        },
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200
                                },
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }],

                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        show: true,
                                        style: {
                                            fontSize: '10px',
                                            fontFamily: 'inherit',
                                            fontWeight: 'normal'
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total Auctions',
                                            style: {
                                                fontSize: '10px',
                                                fontFamily: 'inherit',
                                                fontWeight: 'bold'
                                            },
                                            formatter: function(w) {
                                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    };

                    const statusChart = new ApexCharts(
                        document.querySelector("#auction-status-chart"),
                        statusOptions
                    );
                    statusChart.render();

                    console.log('Auction status chart rendered successfully');
                } catch (e) {
                    console.error('Error rendering auction status chart:', e);
                }
            }

            // Payment Status Chart
            if (document.getElementById("auction-status-chart1")) {
                try {
                    const statusOptions = {
                        chart: {
                            type: 'donut',
                            height: 350
                        },
                        labels: Object.keys(@json($paymentStatus)),
                        series: Object.values(@json($paymentStatus)),
                        colors: ['#28C76F', '#FF9F43', '#7367F0', '#EA5455'],
                        legend: {
                            position: 'bottom'
                        },
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200
                                },
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }],

                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        show: true,
                                        style: {
                                            fontSize: '10px',
                                            fontFamily: 'inherit',
                                            fontWeight: 'normal'
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total Payment',
                                            style: {
                                                fontSize: '10px',
                                                fontFamily: 'inherit',
                                                fontWeight: 'bold'
                                            },
                                            formatter: function(w) {
                                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    };

                    const statusChart = new ApexCharts(
                        document.querySelector("#auction-status-chart1"),
                        statusOptions
                    );
                    statusChart.render();

                    console.log('Auction status chart rendered successfully');
                } catch (e) {
                    console.error('Error rendering auction status chart:', e);
                }
            }

            // Order Activity Chart

            if (document.getElementById("oreder-activity-charts")) {
                try {
                    const bidsOptions = {
                        chart: {
                            type: 'line',
                            height: 350,
                            toolbar: {
                                show: false
                            },
                            zoom: {
                                enabled: false
                            }
                        },
                        series: [{
                            name: 'Orders',
                            data: @json($orderData)
                        }],
                        colors: ['#7367F0'],
                        dataLabels: {
                            enabled: false
                        },
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        markers: {
                            size: 5,
                            hover: {
                                size: 7
                            }
                        },
                        xaxis: {
                            categories: @json($dates),
                            labels: {
                                style: {
                                    colors: '#6E6B7B',
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            labels: {
                                style: {
                                    colors: '#6E6B7B',
                                    fontSize: '12px'
                                }
                            },
                            min: 0,
                            forceNiceScale: true
                        },
                        grid: {
                            borderColor: '#EBE9F1'
                        },
                        tooltip: {
                            enabled: true,
                            x: {
                                formatter: function(value) {
                                    return value; // Just show the date as is
                                }
                            }
                        }
                    };

                    const bidsChart = new ApexCharts(
                        document.querySelector("#oreder-activity-charts"),
                        bidsOptions
                    );
                    bidsChart.render();

                    console.log('Bids chart rendered successfully');
                } catch (e) {
                    console.error('Error rendering bids chart:', e);
                }
            }

            // Product Type Chart
            if (document.getElementById("product-type-chart")) {
                try {
                    const productTypeOptions = {
                        chart: {
                            type: 'donut',
                            height: 250
                        },
                        labels: ['Regular', 'Auction'],
                        series: [@json($stats['regularProducts']), @json($stats['auctionProducts'])],
                        colors: ['#7367F0', '#FF9F43'],
                        legend: {
                            position: 'bottom'
                        },

                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        show: true,
                                        style: {
                                            fontSize: '10px', // Set your desired font size here
                                            fontFamily: 'inherit', // Optional: set font family
                                            fontWeight: 'normal' // Optional: set font weight
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total Products',
                                            style: {
                                                fontSize: '10px', // Larger font for total
                                                fontFamily: 'inherit',
                                                fontWeight: 'bold'
                                            },
                                            formatter: function(w) {
                                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    };

                    const productTypeChart = new ApexCharts(
                        document.querySelector("#product-type-chart"),
                        productTypeOptions
                    );
                    productTypeChart.render();
                } catch (e) {
                    console.error('Error rendering product type chart:', e);
                }
            }

            // User Type Chart
            if (document.getElementById("user-type-chart")) {
                try {
                    const userTypeOptions = {
                        chart: {
                            type: 'donut',
                            height: 250
                        },
                        labels: ['Admins', 'Users'],
                        series: [@json($stats['adminCount']), @json($stats['regularUserCount'])],
                        colors: ['#EA5455', '#28C76F'],
                        legend: {
                            position: 'bottom'
                        },
                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        show: true,
                                        style: {
                                            fontSize: '10px',
                                            fontFamily: 'inherit',
                                            fontWeight: 'normal'
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total Users',
                                            style: {
                                                fontSize: '10px',
                                                fontFamily: 'inherit',
                                                fontWeight: 'bold'
                                            },
                                            formatter: function(w) {
                                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    };

                    const userTypeChart = new ApexCharts(
                        document.querySelector("#user-type-chart"),
                        userTypeOptions
                    );
                    userTypeChart.render();
                } catch (e) {
                    console.error('Error rendering user type chart:', e);
                }
            }
        });
    </script>
@endsection
