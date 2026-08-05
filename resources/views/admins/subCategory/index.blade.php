@extends('admins.layouts.app')

@section('content')

<div class="page-wrapper">
    <div class="content">

        <!-- Sub Category List -->
         <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-muted mb-0 border-bottom pb-2">Sub Category List</h4>

                        <!-- Component add sub category table -->
                        <x-subCategory.table :subCategories="$subCategories" />

                    </div>
                </div>
            </div>
         </div>

        <!-- /Sub Category List -->

    </div>
</div>


@endsection