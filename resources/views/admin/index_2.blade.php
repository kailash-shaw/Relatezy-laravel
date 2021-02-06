@extends('admin.layout.blank')

@section('inline_css_cdn')
<!--:- page inline css cdn -:---->
@endsection


@push('inline_css')
<!--:- page inline css code -:---->
@endpush

@section('page_title')
  
<!--:- page browser tab title -:---->

Dashboard - SB Admin
@endsection

@section('page_heading')
<!--:- page bredcrumb  -:---->
<h1 class="mt-4">
    Dashboard
</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>
@endsection


@section('content')
<!--:- page content -:---->

@endsection

@section('inline_js_cdn')
<!--:- add extra js cdn  -:---->

@endsection


@push('inline_js')
<!--:- add js code -:---->

@endpush
