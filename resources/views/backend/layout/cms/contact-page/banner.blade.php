
@extends('backend.app')

@section('title', 'Contact Us')

@section('content')
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Hero Banner</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}"><i data-feather="home"></i></a></li>
                        <li class="breadcrumb-item"> Form Layout</li>
                        <li class="breadcrumb-item active">Banner Section</li>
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
                                <h4>Banner Section</h4>
                            </div>
                            <div class="card-body">
                                <form class="theme-form" action="{{route('cms.contact-page.banner.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf

                                    @method('PATCH')


                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="title">Main Text :</label>
                                        <input type="text"
                                               class="form-control @error('main_text') is-invalid @enderror"
                                               placeholder="Text" name="main_text" value="{{ $data->main_text ?? "" }}">
                                        @error('main_text')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="col-form-label pt-0" for="sub_text">Sub Text :</label>
                                        <textarea id="description" class="form-control @error('sub_text') is-invalid @enderror" placeholder="Text" name="sub_text">{{ $data->sub_text ?? "" }}</textarea>
                                        @error('sub_text')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>

{{--                                    <div class="mb-3">--}}
{{--                                        <label class="col-form-label pt-0">Button Text :</label>--}}
{{--                                        <input type="text"--}}
{{--                                               class="form-control @error('button_text') is-invalid @enderror"--}}
{{--                                               placeholder="Button Text" name="button_text" value="{{ $data->button_text ?? "" }}">--}}
{{--                                        @error('button_text')--}}
{{--                                        <div style="color: red;">{{ $message }}</div>--}}
{{--                                        @enderror--}}
{{--                                    </div>--}}

                                    <div class="card-footer text-end">
                                        <button class="btn btn-primary">Submit</button>
                                        <a href="{{ route('cms.contact-page.banner') }}" class="btn btn-warning">Cancel</a>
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
            .create(document.querySelector('#description1'), {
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



