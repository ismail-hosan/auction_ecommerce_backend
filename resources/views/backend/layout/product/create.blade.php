@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" />
@endpush
@section('title', 'Create Product')
@section('content')
    <div class="app-content content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Create Product</h3>
                <div>
                    <a href="{{ route('admin.product.index') }}" class="btn btn-primary" type="button">
                        <span>Product List</span>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form class="form" method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" id="title" class="form-control" value="{{ old('title') }}" 
                                    placeholder="Product Title" name="title" required>
                                @error('title')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Description <span class="text-danger">*</span></label>
                                <textarea id="description" class="form-control" rows="4" 
                                    placeholder="Product Description" name="description" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="category_id">Category <span class="text-danger">*</span></label>
                                <select id="category_id" class="form-control" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="user_id">User <span class="text-danger">*</span></label>
                                <select id="user_id" class="form-control" name="user_id" required>
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Images and Status -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="images">Images <span class="text-danger">*</span></label>
                                <input type="file" name="images[]" id="images" class="dropify" multiple required>
                                <small class="text-muted">You can upload multiple images</small>
                                @error('images')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                @error('images.*')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select id="status" class="form-control" name="status" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="type">Product Type <span class="text-danger">*</span></label>
                                <select id="type" class="form-control" name="type" required>
                                    <option value="regular" {{ old('type') == 'regular' ? 'selected' : '' }}>Regular</option>
                                    <option value="auction" {{ old('type') == 'auction' ? 'selected' : '' }}>Auction</option>
                                </select>
                                @error('type')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shipping_cost">Shipping Cost <span class="text-danger">*</span></label>
                                <input type="text" id="shipping_cost" class="form-control" value="{{ old('shipping_cost') }}" 
                                    placeholder="Shipping Cost" name="shipping_cost" required>
                                @error('shipping_cost')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Regular Product Fields -->
                            <div id="regularFields" style="display: {{ old('type') == 'regular' ? 'block' : 'none' }};">
                                <div class="form-group">
                                    <label for="price">Price <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" id="price" class="form-control" 
                                        value="{{ old('price') }}" placeholder="Product Price" name="price">
                                    @error('price')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Auction Product Fields -->
                            <div id="auctionFields" style="display: {{ old('type') == 'auction' ? 'block' : 'none' }};">
                                <div class="form-group">
                                    <label for="starting_price">Starting Price <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" id="starting_price" class="form-control" 
                                        value="{{ old('starting_price') }}" placeholder="Starting Price" name="starting_price">
                                    @error('starting_price')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="auction_end_at">Auction End Date/Time <span class="text-danger">*</span></label>
                                    <input type="text" id="auction_end_at" class="form-control datetimepicker" 
                                        value="{{ old('auction_end_at') }}" placeholder="Auction End Date/Time" name="auction_end_at">
                                    @error('auction_end_at')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Location Information -->
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="country">Country <span class="text-danger">*</span></label>
                                <input type="text" id="country" class="form-control" value="{{ old('country') }}" 
                                    placeholder="Country" name="country" required>
                                @error('country')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="city">City <span class="text-danger">*</span></label>
                                <input type="text" id="city" class="form-control" value="{{ old('city') }}" 
                                    placeholder="City" name="city" required>
                                @error('city')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="address">Address <span class="text-danger">*</span></label>
                                <input type="text" id="address" class="form-control" value="{{ old('address') }}" 
                                    placeholder="Address" name="address" required>
                                @error('address')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Stock and Shipping -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="stock">Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" id="stock" class="form-control" value="{{ old('stock', 1) }}" 
                                    placeholder="Stock Quantity" name="stock" min="0" required>
                                @error('stock')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="ship_within">Ships Within (Days) <span class="text-danger">*</span></label>
                                <input type="number" id="ship_within" class="form-control" value="{{ old('ship_within', 7) }}" 
                                    placeholder="Ships Within Days" name="ship_within" min="1" required>
                                @error('ship_within')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-primary mr-1">Submit</button>
                            <a href="{{ route('admin.product.index') }}" class="btn btn-outline-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

        <script>
            $(document).ready(function() {
                // Initialize dropify
                $('.dropify').dropify();

                // Initialize datetimepicker
                $('.datetimepicker').datetimepicker({
                    format: 'YYYY-MM-DD HH:mm',
                    sideBySide: true,
                    minDate: moment().add(1, 'days')
                });

                // Show/hide fields based on product type
                $('#type').change(function() {
                    if ($(this).val() === 'regular') {
                        $('#regularFields').show();
                        $('#auctionFields').hide();
                        $('#price').attr('required', true);
                        $('#starting_price').removeAttr('required');
                        $('#auction_end_at').removeAttr('required');
                    } else {
                        $('#regularFields').hide();
                        $('#auctionFields').show();
                        $('#price').removeAttr('required');
                        $('#starting_price').attr('required', true);
                        $('#auction_end_at').attr('required', true);
                    }
                });

                // Trigger change on page load if there's old input
                @if(old('type'))
                    $('#type').trigger('change');
                @endif
            });
        </script>
    @endpush
@endsection