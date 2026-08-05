@extends('admins.layouts.app')

@section('content')

<div class="page-wrapper">
    <div class="content">

        <!-- Category List -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-muted mb-0 border-bottom pb-2">Category List</h5>
                        <x-category.table :categories="$categories" />
                    </div>
                </div>
            </div>
        </div>

        <!-- /Category List -->
    </div>
</div>


@endsection