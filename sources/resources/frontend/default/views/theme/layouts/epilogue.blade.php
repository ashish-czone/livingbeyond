
--------------DOCUMENTS----------------<br/>
<table border="1">
    <tr>
        <th>Type</th>
        <th>Title</th>
        <th>Image</th>
    </tr>
    @foreach ($documents as $document)
    <tr>
        <td>{{ $document->type }}</td>
        <td>{{ $document->title }}</td>
        <td><?php

            $meta   =   json_decode($document->meta_data);
            if($meta->extension!='pdf'&&$document->thumbnails){ $thumb=json_decode($document->thumbnails, true); ?>
                <img width="100" src="{{asset("/storage")}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php }else{?>
                <img width="100" src="{{asset("/storage")}}/uploads/pdf_default.png" />
            <?php } ?></td>
    </tr>
    @endforeach

</table>
<br/>-------------SERVICE PROVIDER PERSONNELS-----------------<br/>
<table border="1">
    <tr>
        <th>Service Provider</th>
        <th>Name</th>
        <th>Mobile</th>
    </tr>
    @foreach ($consultants as $consultant)
    <tr>
        <td>{{ $consultant->service_provider }}</td>
        <td>{{ $consultant->name }}</td>
        <td>{{ $consultant->mobile }}</td>
    </tr>
    @endforeach
</table>

<br/>-----------------Financial Info--------------------------<br/>
<table border="1">
    <tr>
        <th>Institution Name</th>
        <th>Account Type</th>
        <th>Account Number</th>
    </tr>
    @foreach ($financials as $financial)
    <tr>
        <td>{{ $financial->institution_name }}</td>
        <td>{{ $financial->type }}</td>
        <td>{{ $financial->account_number }}</td>
    </tr>
    @endforeach
</table>

<br/>--------------------My Finance--------------------------<br/>
<table border="1">
    @foreach ($investments as $key=>$investment)
    <tr><th>{{ $key }}</th></tr>
    @foreach($investment as $kkey=>$invest)
    <tr>
        <td>{{$invest->investment_id}}</td>
    </tr>
    @endforeach
    @endforeach
</table>


<br/>---------------------Documents----------------------------<br/>
@foreach ($documents as $document)
Document: {{ $document }}<br/>
@endforeach
<br/>-------------SERVICE PROVIDER PERSONNELS-----------------<br/>
@foreach ($consultants as $consultant)
SPP: {{ $consultant }}<br/>
@endforeach
<br/>-----------------Financial Info--------------------------<br/>
@foreach ($financials as $financial)
Financial: {{ $financial }}<br/>
@endforeach
<br/>--------------------My Finance--------------------------<br/>
@foreach ($investments as $investment)
Investment: {{ $investment }}<br/>
@endforeach