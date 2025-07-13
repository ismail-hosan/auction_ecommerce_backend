
@extends('backend.app')

@section('title', 'Contact Us')

@section('content')
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Get In Touch</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}"><i data-feather="home"></i></a></li>
                        <li class="breadcrumb-item"> Form Layout</li>
                        <li class="breadcrumb-item active">Get In Touch Section</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <h4>Get In Touch Section</h4>
                            </div>
                            <div class="card-body">
                                <form class="theme-form" action="{{route('cms.contact-page.get-in-touch.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf

                                    @method('PATCH')

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="title">Title :</label>
                                        <input type="text"
                                               class="form-control @error('title') is-invalid @enderror"
                                               placeholder="Title" name="title" value="{{ $data->title ?? "" }}">
                                        @error('title')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="description">Description :</label>
                                        <textarea name="description" id="description"
                                                  class="form-control @error('description') is-invalid @enderror"
                                                  placeholder="description"
                                                  cols="30" rows="10">{{ $data->description ?? "" }}</textarea>
                                        @error('description')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="title">Email :</label>
                                        <input type="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               placeholder="Enter your valid email" name="email" value="{{ $data->email ?? "" }}">
                                        @error('email')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="title">Phone :</label>
                                        <input type="number"
                                               class="form-control @error('phone') is-invalid @enderror"
                                               placeholder="Enter your phone number" name="phone" value="{{ $data->phone ?? "" }}">
                                        @error('phone')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

{{--                                    <div class="mb-3">--}}
{{--                                        <label class="col-form-label pt-0" for="description">Location :</label>--}}
{{--                                        <textarea name="location" id="location"--}}
{{--                                                  class="form-control @error('location') is-invalid @enderror"--}}
{{--                                                  placeholder="Enter your location"--}}
{{--                                                  cols="30" rows="10">{{ $data->location ?? "" }}</textarea>--}}
{{--                                        @error('location')--}}
{{--                                        <div style="color: red;">{{ $message }}</div>--}}
{{--                                        @enderror--}}
{{--                                    </div>--}}

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="location">Location :</label>
                                        <input type="text"
                                               class="form-control @error('location') is-invalid @enderror"
                                               placeholder="Enter your location" name="location" value="{{ $data->location ?? "" }}">
                                        @error('location')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="card-footer text-end">
                                        <button class="btn btn-primary">Submit</button>
                                        <a href="{{ route('cms.contact-page.get-in-touch') }}" class="btn btn-warning">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
@endsection

@push('scripts')
    <script>
        ClassicEditor
            .create(document.querySelector('#description'), {
                height: '500px'
            })
            .catch(error => {
                console.error(error);
            });
        ClassicEditor
            .create(document.querySelector('#location'), {
                height: '500px'
            })
            .catch(error => {
                console.error(error);
            });


        $('.dropify').dropify();



        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
@endpush



