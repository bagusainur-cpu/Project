@extends('backend.layouts.template')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <h3 class="page-header">Dashboard</h3>
    </div>
</div>

<div class="row">
    <div class="col-lg-3">
        <div class="info-box blue-bg">
            <i class="fa fa-download"></i>
            <div class="count">6.674</div>
            <div class="title">Download</div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="info-box green-bg">
            <i class="fa fa-users"></i>
            <div class="count">1.200</div>
            <div class="title">Users</div>
        </div>
    </div>
</div>

@endsection