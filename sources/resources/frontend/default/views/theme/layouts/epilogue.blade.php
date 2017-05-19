@extends('theme.layouts.default')
@section('content')
<style>
    header, footer, .copyright{
        display: none;
    }
</style>
<?php
$tableHeaders   = array(
    'fixed_deposit' => array('bank_name'=> 'Bank Name', 'deposit_number'=> "Deposit Number", 'amount'=> 'Amount', 'maturity_date'=> 'Maturity Date'
    ),
    'corporate_deposit'=> array('corporate_name'=> 'Company Name', 'certificate_number'=> 'Deposit No.', 'amount'=>'Amount',  'maturity_date'=> 'Maturity Date'
    ),
    'bond_debenture'=> array(
        'bond_debenture_name'=> 'Company Name', 'certificate_number'=> 'Deposit No.', 'amount'=>'Amount', 'maturity_date'=> 'Maturity Date'
    ),
    'recurring_deposit'=> array(
        'bank_name'=> 'Bank Name', 'deposit_number'=> "Deposit Number", 'amount'=> 'Amount'
    ),
    'equity_shares_listed'=> array(
        'depository_participant'=> 'DP Name', 'demat_account_no'=> 'Demat A/c No', 'share_name'=> 'Name Of Share', 'number_of_shares_held'=> 'No Of Shares Held'
    ),
    'equity_shares_unlisted'=> array(
        'company_name'=> 'Name of the Company', 'corporate_identification_number'=> 'Company CIN', 'number_of_shares_held'=>'No of Shares Held', 'share_certificate_number'=>'Share Certificate Nos'
    ),
    'mutual_fund'=> array(
        'fund_house_name'=>'Fund House Name', 'scheme_name'=> 'Scheme', 'units_held'=> 'Units Held'
    ),
    'credit_card'=> array(
        'bank_name'=>'Issuer Bank', 'credit_card_number'=> 'Card Number',  'card_type'=> 'Type'
    ),
    'loan_given'=> array(
        'borrower_name'=>'Borrower Name', 'amount_due'=>'Amount Due'
    ),
    'loan_taken' => array(
        'lender_name'=>'Lender Name', 'amount_due'=>'Amount Due'
    ),
    'insurance_product'=> array(
        'insurance_company_name'=> 'Name of the Insurance Co','policy_name'=> 'Policy Name', 'policy_number'=>'Policy Number', 'insured_name'=> 'Insured Name', 'sum_assured'=> 'Sum Assured'
    ),
    'nps'=> array('holder_name'=> 'Name Of Account Holder', 'permanent_retirement_account_number'=> 'PRAN' , 'accumulated_balance'=> 'Accumulated Balance'
    ),
    'pf'=> array(
        'holder_name'=> 'Name Of Account Holder', 'pf_membership_number'=> 'PF Membership No.', 	'universal_account_number'=>'Universal A/c No.', 'accumulated_balance'=> 'Accumulated Balance'
    ),
    'nsc'=> array( 'holder_name'=> 'Name Of Account Holder', 'certificate_number'=>'Certificate No.', 'amount'=> 'Amount', 'date_of_maturity'=> 'Maturity Date'
    ),
    'other'=> array('investor_name'=> 'Investor Name', 'type_of_investment'=> 'Investment Type', 'date_of_maturity'=> 'Maturity Date'
    ),
);

?>
@if (count($documents))

<div class="holding-account">
    <div class="col-md-10">
        <h4 class="text-center">DOCUMENTS</h4>
    </div>
</div>
<table class="table table-bordered table-responsive">
    <tr>
        <th>Type</th>
        <th>Title</th>
        <th>Image</th>
    </tr>
    @foreach ($documents as $document)
    <tr>
        <td>{{ isset($documentTypes[$document->type]) ? $documentTypes[$document->type] : $investmentsDocType[$document->type] }}</td>
        <td><a href="#doc_<?php echo base64_encode($document->document_id) ?>">{{ $document->title }}</a>
        
            <a href="file:///file.jpeg">file</a>
            <a href="file:\\\file.jpeg">file</a>
        </td>
        <td><?php

            $meta   =   json_decode($document->meta_data);
            if($meta->extension!='pdf'&&$document->thumbnails){ $thumb=json_decode($document->thumbnails, true); ?>
                <img width="100" src="{{asset("/storage")}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php }else{?>
                <img width="100" src="{{asset("/storage")}}/uploads/pdf_default.png" />
            <?php } ?></td>
    </tr>
    @endforeach

</table>
@endif

@if (count($consultants))
<!--<br/>-------------SERVICE PROVIDER PERSONNELS-----------------<br/>-->
<div class="holding-account">
    <div class="col-md-10">
        <h4 class="text-center">SERVICE PROVIDER PERSONNELS</h4>
    </div>
</div>
<table class="table table-bordered table-responsive">
    <tr>
        <th>Service Provider Type</th>
        <th>Name</th>
        <th>Mobile</th>
    </tr>
    @foreach ($consultants as $consultant)
    <tr>
        <td>{{ $consultantTypes[$consultant->service_provider] }}</td>
        <td><a href="#sp_<?php echo base64_encode($consultant->consultant_id) ?>">{{ $consultant->name }}</a></td>
        <td>{{ $consultant->mobile }}</td>
    </tr>
    @endforeach
</table>
@endif

@if (count($financials))
<!--<br/>-----------------Financial Info--------------------------<br/>-->
<div class="holding-account">
    <div class="col-md-10">
        <h4 class="text-center">Financial Info</h4>
    </div>
</div>
<table class="table table-bordered table-responsive">
    <tr>
        <th>Institution Name</th>
        <th>Account Type</th>
        <th>Account Number</th>
    </tr>
    @foreach ($financials as $financial)
    <tr>
        <td>{{ $financial->institution_name }}</td>
        <td>{{ $financialTypes[$financial->type] }}</td>
        <td><a href="#fin_<?php echo base64_encode($financial->financial_account_id) ?>"> {{ $financial->account_number }}</a></td>
    </tr>
    @endforeach
</table>
@endif


@if (count($investments))
<!--<br/>--------------------My Finance--------------------------<br/>-->
<div class="holding-account">
    <div class="col-md-10">
        <h4 class="text-center">My Finance</h4>
    </div>
</div>
@foreach ($investments as $key=>$investment)
<!--<br/>-----------------{{ $investmentTypes[$key] }}-----------<br/>-->
<div class="holding-account">
    <div class="col-md-10">
        <h4 class="text-center">{{ $investmentTypes[$key] }}</h4>
    </div>
</div>
<table class="table table-bordered table-responsive">
    <tr>
        @foreach($tableHeaders[$key] as $header)
        <th>{{ $header }}</th>
        @endforeach
    </tr>
    @foreach($investment as $invest)
    <tr>
        @foreach($tableHeaders[$key] as $index=>$value)
        <td>{{$invest[$index]}}</td>
        @endforeach
    </tr>
    @endforeach
</table>
@endforeach
@endif



@if (count($documents))
<br/>--------------DOCUMENTS----------------<br/>
@foreach ($documents as $document)
<a name="doc_<?php echo base64_encode($document->document_id) ?>">
    <table class="table table-bordered table-responsive" id="doc_<?php echo base64_encode($document->document_id) ?>">
        <tr>
            <th>Type</th>
            <td>{{ isset($documentTypes[$document->type]) ? $documentTypes[$document->type] : $investmentsDocType[$document->type] }}</td>
        </tr>
        <tr>
            <th>Title</th>
            <td>{{ $document->title }}</td>
        </tr>
        <tr>
            <th>Image</th>
            <td><?php
                $meta   =   json_decode($document->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$document->thumbnails){ $thumb=json_decode($document->thumbnails, true); ?>
                    <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php }else{?>
                    <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
                <?php } ?></td>
        </tr>
        <tr>
            <th>Epilogue</th>
            <td>{{ucfirst($document->epilogue)}}</td>
        </tr>
    </table>
</a>
@endforeach
@endif

<!--

@if (count($consultants))
<br/>-------------SERVICE PROVIDER PERSONNELS-----------------<br/>
@foreach ($consultants as $consultant)
<table class="table table-bordered table-responsive" id="sp_<?php //echo base64_encode($consultant->consultant_id) ?>">
    <tr>
        <th>Service Provider</th>
        <td>{{ $consultantTypes[$consultant->service_provider] }}</td>
    </tr>
    <tr>
        <th>Name</th>
        <td>{{ $consultant->name }}</td>
    </tr>
    <tr>
        <th>Designation</th>
        <td>{{ $consultant->designation }}</td>
    </tr>
    <tr>
        <th>Regulatory Membership No./ Code</th>
        <td>{{ $consultant->regulatory_membership_number }}</td>
    </tr>
    <tr>
        <th>Firm/ Organisation Name</th>
        <td>{{ $consultant->organisation_name }}</td>
    </tr>
    <tr>
        <th>Office Address</th>
        <td>{{ $consultant->office_address, $consultant->city, $consultant->state, $consultant->pin }}</td>
    </tr>
    <tr>
        <th>Mobile No.</th>
        <td>{{ $consultant->mobile }}</td>
    </tr>
    <tr>
        <th>Fixed Landline No.</th>
        <td>{{ $consultant->landline }}</td>
    </tr>
    <tr>
        <th>Official Mail ID</th>
        <td>{{ $consultant->office_email }}</td>
    </tr>
    <tr>
        <th>Personal Mail ID</th>
        <td>{{ $consultant->personal_email }}</td>
    </tr>

</table>
@endforeach
@endif

@if (count($financials))
<br/>-----------------Financial Info--------------------------<br/>
@if (count($financial_accounts_with_details['bank_account']))
<br/>-----------------Bank Accounts----------------------<br/>
@foreach ($financial_accounts_with_details['bank_account'] as $account)
<table class="table table-bordered table-responsive" id="fin_<?php //echo base64_encode($account->financial_account_id) */*/?>">
    <tr>
        <th>Bank Name</th>
        <td>{{ $account->name }}</td>
    </tr>
    <tr>
        <th>Branch Address</th>
        <td>{{ $account->address }}, {{ $account->city }}, {{ $account->state }}, {{ $account->pin }}</td>
    </tr>
    <tr>
        <th>Branch Contact No.</th>
        <td>{{ $account->contact }}</td>
    </tr>
    <tr>
        <th>Branch Email ID</th>
        <td>{{ $account->email }}</td>
    </tr>
    <tr>
        <th>Account No.</th>
        <td>{{ $account->account_number }}</td>
    </tr>
    <tr>
        <th>Name of Account Holder</th>
        <td>{{ $account->holder_name }}</td>
    </tr>
    <tr>
        <th>Branch IFSC Code</th>
        <td>{{ $account->ifsc }}</td>
    </tr>
    <tr>
        <th>Account Type</th>
        <td>{{ $account->account_type?$account->account_type:'' }}</td>
    </tr>
    <tr>
        <th>Joint Account Holders</th>
        <td>joint holders</td>
    </tr>
        <th>Nominee Updated</th>
        <td>nominee</td>
    </tr>
</table>
@endforeach
@endif

@if (count($financial_accounts_with_details['demat_account']))
<br/>-----------------Demat Accounts----------------------<br/>
@foreach ($financial_accounts_with_details['demat_account'] as $account)
<table class="table table-bordered table-responsive" id="fin_<?php //echo base64_encode($account->financial_account_id) */*/?>">
    <tr>
        <th>Depository</th> <td>{{$account->depository}}</td>
    </tr>
    <tr>
        <th>Depository Participant Name</th><td>{{$account->depository_participant}}</td>
    </tr>
    <tr>
        <th>Depository Participant ID</th><td>{{$account->depository_participant_id}}</td>
    </tr>
    <tr>
        <th>Demat A/c No.</th><td>{{ $account->account_number }}</td>
    </tr>
    <tr>
        <th>Name of the Account Holder</th><td>{{ $account->holder_name }}</td>
    </tr>
    <tr>
        <th>Joint Account Holders</th> <td>joint holders</td>
    </tr>
    <tr>
        <th>Nominee Updated</th><td>nominee</td>
    </tr>
</table>
@endforeach
@endif

@if (count($financial_accounts_with_details['mutual_fund']))
    <br/>-----------------Mutual Funds----------------------<br/>
@foreach ($financial_accounts_with_details['demat_account'] as $account)
    <table class="table table-bordered table-responsive" id="fin_<?php //echo base64_encode($account->financial_account_id) */*/?>">
        <tr>
            <th>Name of the Organisation</th><td>{{ $account->account_number }}</td>
        </tr>
        <tr>
            <th>Folio No/ Investment Account No.</th><td>{{ $account->holder_name }}</td>
        </tr>
        <tr>
            <th>Nominee Updated</th><td>nominee</td>
        </tr>
    </table>
@endforeach
@endif

@if (count($financial_accounts_with_details['locker']))
    <br/>-----------------Lockers----------------------<br/>
    @foreach ($financial_accounts_with_details['locker'] as $account)
    <table class="table table-bordered table-responsive" id="fin_<?php //echo base64_encode($account->financial_account_id) */*/?>">
        <tr>
            <th>Name of the Bank/ Vault Agency</th><td>{{ $account->holder_name }}</td>
        </tr>
        <tr>
            <th>Locker/ Vault No.</th><td>{{ $account->account_number }}</td>
        </tr>
        <tr>
            <th>Address</th><td>{{ $account->address }}, {{$account->city}}, {{$account->state}}, {{$account->pin}}</td>
        </tr>
        <tr>
            <th>Nominee Updated</th><td>nominee</td>
        </tr>
    </table>
    @endforeach
    @endif
@endif

-->

<!--@if (count($investmentsWithRelations))
<br/>--------------------My Finance--------------------------<br/>
@foreach ($investmentsWithRelations as $key=>$investment)
<br/>-----------------{{ $investmentTypes[$key] }}-----------<br/>
@foreach($investment as $invest)
{{ $key }}
@endforeach
@endforeach
@endif-->


<!--<br/>---------------------Documents----------------------------<br/>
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
@endforeach-->

@stop