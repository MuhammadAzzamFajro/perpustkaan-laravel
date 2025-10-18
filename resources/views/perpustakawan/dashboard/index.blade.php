@extends('components.layouts.app')

@section('content')
<div id="dashboard" class="mb-4">
    <h2>Ringkasan</h2>
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card primary">
                <div class="icon-container">
                    <span data-feather="users"></span>
                </div>
                <div class="info-container">
                    <h5 class="stat-title">290</h5>
                    <p class="stat-text">Member</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card success">
                <div class="icon-container">
                    <span data-feather="book"></span>
                </div>
                <div class="info-container">
                    <h5 class="stat-title">1000+</h5>
                    <p class="stat-text">Buku yang tersedia</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card warning">
                <div class="icon-container">
                    <span data-feather="file-text"></span>
                </div>
                <div class="info-container">
                    <h5 class="stat-title">300</h5>
                    <p class="stat-text">Buku yang dipinjamkan</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card danger">
                <div class="icon-container">
                    <span data-feather="clock"></span>
                </div>
                <div class="info-container">
                    <h5 class="stat-title">50</h5>
                    <p class="stat-text">Buku yang jatuh tempo</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
