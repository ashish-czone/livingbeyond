@extends('admin::layouts.default')
@section('content')

        <!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Unauthorised Action
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box">
        <?php echo $message; ?>
    </div>
</section>

@stop