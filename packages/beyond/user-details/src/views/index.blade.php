@extends('frontend::layouts.default')
@section('content')


<div class="container">
    <h3 class="heading">Details</h3>
    <div id="user-details-grid">

        <form method="POST" class="form-group form">
            <table border="1" class="table table-bordered table-responsive">
                <tbody>
                    <tr>
                        <td>
                            <div>Specify Re-visit Interval</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="7" v-model="userDetails.revisit_interval" />7 Days</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="15" v-model="userDetails.revisit_interval" />15 Days</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="30" v-model="userDetails.revisit_interval" />Monthly</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="90" v-model="userDetails.revisit_interval" />Quarterly</div>
                        </td>
                    </tr>
                <tr>
                    <td>
                        <div>Family Details</div>
                        <div>Spouse Name: <input type="text" name="spouse"></div>
                        <div>Child Name: <input type="text"  name="spouse"><button type="button">+ +</button></div>
                        <div>Father Name: <input type="text" name="father"></div>
                        <div>Mother Name: <input type="text" name="mother"></div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div>Confidants Details</div>
                        <div>Name: <input type="text" name="confidant_name"></div>
                        <div>Email: <input type="text" name="confidant_email"></div>
                        <div>Address: <input type="text" name="confidant_address"></div>
                        <div>Phone: <input type="text" name="confidant_phone"></div>
                        <div>Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                        <div><input type="radio" value="yes" name="notify_confidant">Yes <input type="radio" value="yes" name="notify_confidant">No</div>
                    </td>
                </tr>
                <tr><td><button type="submit" class="btn btn-primary btn-block btn-flat js-submit">Submit</button></td></tr>
                </tbody>
            </table>

        </form>

    </div>

</div>

@stop
@section('script')

<script>
    var app = new Vue({
        el:"#user-details-grid",
        data: {
                user: {},
                userDetails: {revisit_interval: <?php //echo $user['user'] ?>},
                children: {},
                confidants: {},
                errors: {},
                saveUrl: '{!! route("user.store") !!}',
                editUrl: '{!! route("user.edit", ["user_id"=>Auth::user()->id]) !!}',
                deleteUrl: '{!! route("user.delete", ["user_id"=>Auth::user()->id]) !!}',
                updateUrl: '{!! route("user.update", ["user_id"=>Auth::user()->id]) !!}'
        },
        methods: {

        }
    });
</script>

@stop
<!-----DOCUMENT END------>


