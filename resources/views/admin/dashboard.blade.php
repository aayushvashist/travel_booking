@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-3">
            <x-adminlte-small-box title="Hotels" text="Total Hotels" icon="fas fa-hotel" theme="primary" url="{{ route('admin.hotels.index') }}" url-text="View" />
        </div>

        <div class="col-md-3">
            <x-adminlte-small-box title="Bookings" text="Total Bookings" icon="fas fa-book" theme="success" url="{{ route('admin.bookings.index') }}" url-text="View" />
        </div>

        <div class="col-md-3">
            <x-adminlte-small-box title="Users" text="Total Users" icon="fas fa-users" theme="warning" url="#" />
        </div>

        <div class="col-md-3">
            <x-adminlte-small-box title="Payments" text="Total Payments" icon="fas fa-credit-card" theme="danger" url="{{ route('admin.payments.index') }}" />
        </div>
    </div>
@stop
