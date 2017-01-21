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
        <td>{{$subscriptionType->title}}</td>
        <td>{{$subscriptionType->duration}} {{ $subscriptionType->duration_type }}</td>
        <td>Rs {{$subscriptionType->amount}}</td>
    </tr>

</table>
