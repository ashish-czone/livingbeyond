<h1><small>Invoice</small></h1>

<table id="ticketList" class="table table-bordered table-striped">
    <thead>
    <tr>
        <th>Subscription</th>
        <th>Duration</th>
        <th>Amount</th>
    </tr>
    </thead>
    <tbody>

    <tr>
        <td>{{$title}}</td>
        <td>{{$duration}} {{ $duration_type }}</td>
        <td>Rs {{$amount}}</td>
    </tr>

</table>
