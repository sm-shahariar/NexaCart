@extends('admins.layouts.app')

@section('content')
<div class="main-content">

    <!-- Dashboard Card -->
    <div class="row">
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm">
                <div class="card-body order">
                    <i class="bi bi-cart4 fs-3 rounded"></i>
                    <h6 class="card-title mt-3 text-muted">Total Order</h6>
                    <h4>1503</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm">
                <div class="card-body user">
                    <i class="bi bi-person fs-3 rounded"></i>
                    <h6 class="card-title mt-3 text-muted">
                        Total Users
                    </h6>
                    <h4>1503</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="card shadow-sm">
                <div class="card-body product">
                    <i class="bi bi-box fs-3 rounded"></i>
                    <h6 class="card-title mt-3 text-muted">
                        Available Product
                    </h6>
                    <h4>1503</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 mt-3">
            <div class="card shadow-sm">
                <div class="card-body amount">
                    <i class="bi bi-wallet2 fs-3 rounded"></i>
                    <h6 class="card-title mt-3 text-muted">
                        Total Amount
                    </h6>
                    <h4>1503</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 mt-3">
            <div class="card shadow-sm">
                <div class="card-body profit">
                    <i class="bi bi-graph-up-arrow rounded fs-3"></i>
                    <h6 class="card-title mt-3 text-muted">
                        Total Profit
                    </h6>
                    <h4>1503</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4 mt-3">
            <div class="card shadow-sm">
                <div class="card-body loss">
                    <i class="bi  bi-graph-down-arrow fs-3 rounded"></i>
                    <h6 class="card-title mt-3 text-muted">
                        Total Loss
                    </h6>
                    <h4>1503</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Linear graph -->
    <div class="mt-5">
        <canvas id="myChart"></canvas>
    </div>

    <!-- Recently order -->
    <div class="row">
        <div class="col-12">
            <h4 class="mt-5">Recently Order</h4>
            <table class="table table-hover mt-3">
                <thead>
                    <tr>
                        <th scope="col">Order ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Total</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                        <td>1500</td>
                        <td>Delivered</td>
                    </tr>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                        <td>1500</td>
                        <td>Delivered</td>
                    </tr>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                        <td>1500</td>
                        <td>Delivered</td>
                    </tr>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                        <td>1500</td>
                        <td>Delivered</td>
                    </tr>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                        <td>1500</td>
                        <td>Delivered</td>
                    </tr>
                    <tr>
                        <th scope="row">1</th>
                        <td>Mark</td>
                        <td>1500</td>
                        <td>Delivered</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

