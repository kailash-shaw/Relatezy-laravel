@extends('patient.layout.blank')

@section('page_title')
Term & Condition
@endsection
@section('page_breadcrumb')
<div class="filterBar">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6">
                <h1 class="main-title">Term & Condition</h1>
            </div>
            <div class="col-12 col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="home.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Term & Condition</li>
                    </ol>
                </nav>
            </div>
        </div>

    </div>

</div>
@endsection

@section('page_content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="helpCont">
                {!! html_entity_decode($conetnt->description) !!}
                {{-- <div class="helpTopic">
                    <h2>It is a long established fact that a reader will be distracted.</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur accumsan volutpat ex.
                        Proin ex arcu, mollis nec mauris sed, fermentum vestibulum ligula. Maecenas lacinia elit
                        ultrices, molestie erat ut, tristique ligula. Donec pellentesque tellus erat,
                        non pulvinar enim elementum in. Pellentesque consectetur lorem sit amet magna accumsan
                        sodales. Curabitur rhoncus nulla neque, eget lobortis dolor dignissim malesuada. Vivamus
                        lacinia, libero iaculis scelerisque dictum,
                        libero dui molestie dolor, et tincidunt diam arcu non odio. Aenean at lectus et enim rutrum
                        consectetur. Nulla facilisi.
                    </p>
                </div>
                <div class="helpTopic">
                    <h2>It is a long established fact that a reader will be distracted.</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur accumsan volutpat ex.
                        Proin ex arcu, mollis nec mauris sed, fermentum vestibulum ligula. Maecenas lacinia elit
                        ultrices, molestie erat ut, tristique ligula. Donec pellentesque tellus erat,
                        non pulvinar enim elementum in. Pellentesque consectetur lorem sit amet magna accumsan
                        sodales. Curabitur rhoncus nulla neque, eget lobortis dolor dignissim malesuada. Vivamus
                        lacinia, libero iaculis scelerisque dictum,
                        libero dui molestie dolor, et tincidunt diam arcu non odio. Aenean at lectus et enim rutrum
                        consectetur. Nulla facilisi.
                    </p>
                </div>
                <div class="helpTopic">
                    <h2>It is a long established fact that a reader will be distracted.</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur accumsan volutpat ex.
                        Proin ex arcu, mollis nec mauris sed, fermentum vestibulum ligula. Maecenas lacinia elit
                        ultrices, molestie erat ut, tristique ligula. Donec pellentesque tellus erat,
                        non pulvinar enim elementum in. Pellentesque consectetur lorem sit amet magna accumsan
                        sodales. Curabitur rhoncus nulla neque, eget lobortis dolor dignissim malesuada. Vivamus
                        lacinia, libero iaculis scelerisque dictum,
                        libero dui molestie dolor, et tincidunt diam arcu non odio. Aenean at lectus et enim rutrum
                        consectetur. Nulla facilisi.
                    </p>
                </div>
                <div class="helpTopic">
                    <h2>It is a long established fact that a reader will be distracted.</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur accumsan volutpat ex.
                        Proin ex arcu, mollis nec mauris sed, fermentum vestibulum ligula. Maecenas lacinia elit
                        ultrices, molestie erat ut, tristique ligula. Donec pellentesque tellus erat,
                        non pulvinar enim elementum in. Pellentesque consectetur lorem sit amet magna accumsan
                        sodales. Curabitur rhoncus nulla neque, eget lobortis dolor dignissim malesuada. Vivamus
                        lacinia, libero iaculis scelerisque dictum,
                        libero dui molestie dolor, et tincidunt diam arcu non odio. Aenean at lectus et enim rutrum
                        consectetur. Nulla facilisi.
                    </p>
                </div> --}}
            </div>
        </div>

    </div>
</div>

@endsection


@section('extra_css_cdn')

@endsection

@push('inline_css')

@endpush


@section('extra_js_cdn')

@endsection
@push('inline_js')

@endpush
