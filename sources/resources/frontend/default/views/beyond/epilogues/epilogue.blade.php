
<style>

    table {
        font-size: 16px;
        border-collapse: collapse;
    }

    th{ height:50px; font-weight: bold;}
    td{ height: 40px;}

    table, td, th {
        border: 1px solid #ddd;
    }

.epologue-table{
    width:100%;
    border: 1px solid #ddd;
  tr{
    td{
      width: 50%;    border: 1px solid #ddd;
    }
  }
}

.epologue-finance-table{
    width:100%;
    border: 1px solid #ddd;

  tr{
    th{ width:25%}
    td{
      width: 25%;
      border-collapse:collapse;border: 1px solid #ddd;
    }
  }
}



    .epologue-table, .epologue-finance-table, .epologue-my-finance-table{

      tr{
        th{ width:16.5%}
        td{
          width: 16.5%;
          border-collapse:collapse;border: 1px solid #ddd;
        }
      }
    }
    .container-fluid.epilogue{padding: 0px;}
    .epilogue-cover{}

    .epilogue-heading{margin: auto;width: 100%; text-align: center;
      padding-top: 30px;
      //padding-top: 50px;
      padding-bottom: 25px;}
    .epilogue-description{width: 100%; text-align: center;

      p{
        font-size: 21px; color: #000011;padding-bottom: 0px;

      }

    }
    .epilogue-beyond-logo {
      text-align: center;

      img {
        //border: 1px solid #ddd;
        padding: 25px;
        padding-bottom: 15px;
        //padding: 25px;

      }

      h5 { margin-top: 0px;
        //margin-top: 20px;
        padding-bottom: 10px;
        //padding-bottom: 50px;
        a {
          color: #0561c1;
          text-decoration: underline;
        }

      }
    }

    .disclaimer{text-align: left;}
    .epilogue-copyright{text-align: left; padding-bottom: 30px;}
</style>


<?php

$date_format    =   'd/m/Y';
if(!function_exists('findNReturn'))
{
    function findNReturn($findIn,$key,$val,$need_val1='', $need_val2='')
    {
        if(!empty($findIn))
        {
            foreach($findIn as $find)
            {
                if($find[$key]==$val)
                {
                    return !empty($need_val2)?$find[$need_val1].' - '.$find[$need_val2]:$find[$need_val1] ;
                }
            }
        }

        return '';
    }
}

if(!function_exists('getNomineesString')) {
    function getNomineesString($nominees, $key)
    {
        $str = '';
        if (!empty($nominees)) {
            foreach ($nominees as $index => $nominee) {
                $str .= $index == (count($nominees) - 1) ? $nominee[$key] : $nominee[$key] . ', ';
            }
        }
        return $str;
    }
}

$my_finance_mode_physical_type=['financial_account'=>'Locker/Vault', 'consultant'=>'Service Provider Personnels', 'stored_other'=>'Other'];

$my_finance_mode_online_type=["demat_account"=>"Demat Account","mutual_fund"=>"Online Mutual Fund", "bank_account"=>"Bank Account"];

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

$investmentDatesOnly    =   array('date_of_maturity','maturity_date')

?>


@include('beyond.epilogues.the_epilogue_cover')

@include('beyond.epilogues.epilogue_table_of_content')

@include('beyond.epilogues.epilogue_my_profile')

@php

$index=0;

@endphp

@if (count($financials))
<!--<br/>-----------------Financial Info--------------------------<br/>-->
<a name="holdingaccounts">
<div class="holding-account">
    <div class="col-md-12">
        <h4 class="text-center">Holding Accounts</h4>
    </div>
</div>
</a>
<table class="table table-bordered table-responsive epologue-finance-table">
    <tr>
        <th>S. No.</th>
        <th>Institution Name</th>
        <th>Account Type</th>
        <th>Account Number</th>
    </tr>
    @foreach ($financials as $financial)
    @php
        $index+=1;
    @endphp
    <tr>
        <td><a href="#fin_<?php echo base64_encode($financial->financial_account_id) ?>">{{ $index }}</a></td>
        <td>{{ $financial->institution_name }}</td>
        <td>{{ $financialTypes[$financial->type] }}</td>
        <td>{{ $financial->account_number }}</td>
    </tr>
    @endforeach
</table>


@if (count($financial_accounts_with_details['bank_account']))
<a href="#">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Bank Accounts</h4>
        </div>
    </div>
</a>

@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['bank_account'] as $account)
<a name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Bank Account #{{ $index+=1 }}</h4>
        </div>
    </div>
</a>
    <table class="table table-bordered table-responsive epologue-finance-table" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">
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
            <th>Account Type</th>
            <td>{{ $account->account_type?$account->account_type:'' }}</td>
        </tr>
        <tr>
            <th>Branch IFSC Code</th>
            <td>{{ $account->ifsc }}</td>
        </tr>
        <tr>
            <th>Joint Account Holders</th>
            <td>{{getNomineesString($account->joint_account_holders, 'name')}}</td>
        </tr>
        <tr>
            <th>Nominee Updated</th>
            <td>{{getNomineesString($account->nominees, 'name')}}</td>
        </tr>
    </table>
@endforeach
@endif

@if (count($financial_accounts_with_details['demat_account']))
<a href="#">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Demat Accounts</h4>
        </div>
    </div>
</a>

@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['demat_account'] as $account)
<a name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Demat Account #{{$index+=1}}</h4>
        </div>
    </div>
</a>
    <table class="table table-bordered table-responsive epologue-finance-table" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">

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
            <th>Joint Account Holders</th>
            <td>{{getNomineesString($account->joint_account_holders, 'name')}}</td>
        </tr>
        <tr>
            <th>Nominee Updated</th>
            <td>{{getNomineesString($account->nominees, 'name')}}</td>
        </tr>
    </table>
@endforeach
@endif

@if (count($financial_accounts_with_details['mutual_fund']))
<a href="#">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Mutual Funds</h4>
        </div>
    </div>
</a>
@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['mutual_fund'] as $account)
<a name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Mutual Fund #{{$index+=1}}</h4>
        </div>
    </div>
</a>
    <table class="table table-bordered table-responsive epologue-finance-table" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">
        <tr>
            <th>Name of the Organisation</th><td>{{ $account->organisation_name }}</td>
        </tr>
        <tr>
            <th>Folio No/ Investment Account No.</th><td>{{ $account->account_number }}</td>
        </tr>
        <tr>
            <th>Nominee Updated</th>
            <td>{{getNomineesString($account->nominees, 'name')}}</td>
        </tr>
    </table>
@endforeach
@endif

@if (count($financial_accounts_with_details['locker']))

<a href="">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Lockers</h4>
        </div>
    </div>
</a>
@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['locker'] as $account)
<a name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">Locker #{{$index+=1}}</h4>
        </div>
    </div>
</a>
    <table class="table table-bordered table-responsive epologue-finance-table" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">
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
            <th>Nominee Updated</th>
            <td>{{getNomineesString($account->nominees, 'name')}}</td>
        </tr>
    </table>
@endforeach
@endif
@endif

@if (count($consultants))
<!--<br/>-------------SERVICE PROVIDER PERSONNELS-----------------<br/>-->
<a name="serviceproviderpersonnels">
<div class="holding-account">
    <div class="col-md-12">
        <h4 class="text-center">SERVICE PROVIDER PERSONNEL</h4>
    </div>
</div>
    </a>
<table class="table table-bordered table-responsive epologue-finance-table ">
    <tr>
        <th>S. No.</th>
        <th>Service Provider Type</th>
        <th>Name</th>
        <th>Mobile</th>
    </tr>
    @php
    $index=0
    @endphp
    @foreach ($consultants as $consultant)
    <tr>
        <td><a href="#sp_<?php echo base64_encode($consultant->consultant_id) ?>">{{$index+=1}}</a></td>
        <td>{{ $consultantTypes[$consultant->service_provider] }}</td>
        <td>{{ $consultant->name }}</td>
        <td>{{ $consultant->mobile }}</td>
    </tr>
    @endforeach
</table>
@php
$index=0
@endphp
@foreach ($consultants as $consultant)
<a name="sp_<?php echo base64_encode($consultant->consultant_id) ?>">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">SERVICE PROVIDER PERSONNEL #{{$index+=1}}</h4>
        </div>
    </div>
</a>
    <table class="table table-bordered table-responsive epologue-finance-table" id="sp_<?php echo base64_encode($consultant->consultant_id) ?>">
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
<!--
<br/>
{{json_encode($investments)}}
<br/>
<br/>
{{json_encode($investmentsWithRelations)}}
-->
@if (count($investments))
<!--<br/>--------------------My Finance--------------------------<br/>-->
<a name="myfinance">
<div class="holding-account">
    <div class="col-md-12">
        <h4 class="text-center">My Finance</h4>
    </div>
</div>
    </a>
@foreach ($investments as $key=>$investment)
<!--<br/>-----------------{{ $investmentTypes[$key] }}-----------<br/>-->
@if(count($investment))
<a href="#">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">{{ $investmentTypes[$key] }}</h4>
        </div>
    </div>
</a>

<table class="table table-bordered table-responsive epologue-my-finance-table">
    <tr>
        <th>S. No.</th>
        @foreach($tableHeaders[$key] as $header)
        <th>{{ $header }}</th>
        @endforeach
    </tr>
    @php
    $ind=0
    @endphp
    @foreach($investment as $invest)
    <tr>
        <td><a href="#inv_<?php echo base64_encode($invest->investment_id) ?>">{{ $ind+=1 }}</a></td>
        @foreach($tableHeaders[$key] as $index=>$value)
            @if(in_array($index,$investmentDatesOnly) && !empty($invest[$index]))
                <td>{{date_format(date_create($invest[$index]), $date_format)}}</td>
            @else
                <td>{{$invest[$index]}}</td>
            @endif
        @endforeach
    </tr>
    @endforeach
</table>
@php
$ind=0
@endphp
@foreach($investmentsWithRelations[$key] as $invest)
<a name="inv_<?php echo base64_encode($invest->investment_id) ?>">
    <div class="holding-account">
        <div class="col-md-12">
            <h4 class="text-center">{{ $investmentTypes[$key] }} #{{$ind+=1}}</h4>
        </div>
    </div>
</a>
@if($key=='fixed_deposit')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of the Bank</th>
        <td>{{ $invest->fixed_deposit['bank_name']?findNReturn($financial_accounts_with_details['bank_account'],'financial_account_id', $invest->fixed_deposit['bank_name'], 'name', 'account_number'):$invest->fixed_deposit['other_bank'] }}</td>
    </tr>
    <tr>
        <th>Certificate/ Deposit No.</th>
        <td>{{$invest->fixed_deposit['deposit_number']}}</td>
    </tr>
    <tr>
        <th>Name of Deposit Holder</th>
        <td>{{$invest->fixed_deposit['holder_name']}}</td>
    </tr>
    <tr>
        <th>Date of Booking</th>
        <td>@if(!empty($invest->fixed_deposit['booking_date'])){{date_format(date_create($invest->fixed_deposit['booking_date']), $date_format)}}@endif</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td>@if(!empty($invest->fixed_deposit['maturity_date'])){{date_format(date_create($invest->fixed_deposit['maturity_date']), $date_format)}}@endif</td>
    </tr>
    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->
    <tr>
        <th>Amount</th>
        <td>{{$invest->fixed_deposit['amount']}}</td>
    </tr>
    <!--------modes----------->
    <tr>
        <th>Mode</th>
        <td>{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode['physical_account_type'], $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account'], 'bank_locker_agency', 'account_number')}}</td>
    </tr>
    @elseif($invest->mode['physical_account_type']=='consultant')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name')}}</td>
    </tr>
    @elseif($invest->mode['physical_account_type']=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode['stored_other']}}</td>
    </tr>
    @endif

    @endif
    <!---------modes------------>
    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <!--<img width="100" src="{{--asset('/storage')--}}/{{-- $thumb['SMALL_IMAGE'] --}}" />--><?php /*}else{*/?>
    <!--<img width="100" src="{{--asset('/storage')--}}/uploads/pdf_default.png" />-->
    <?php /*} */?>
    <!--</td>
</tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='corporate_deposit')
<table class="table table-bordered table-responsive epologue-my-finance-table" >

    <!--------modes----------->
    <tr>
        <th>Mode</th>
        <td>{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode->financial_account, 'bank_locker_agency', 'account_number')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($consultants,'consultant_id', $invest->mode->consultant, 'name')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif
    <!---------modes------------>

    <tr>
        <th>Name of the Corporate</th>
        <td>{{$invest->corporate_deposit->corporate_name}}</td>
    </tr>
    <tr>
        <th>Certificate/ Deposit No.</th>
        <td>{{$invest->corporate_deposit->certificate_number}}</td>
    </tr>
    <tr>
        <th>Certificate Amount</th>
        <td>{{$invest->corporate_deposit->amount}}</td>
    </tr>
    <tr>
        <th>Name of Deposit Holder</th>
        <td>{{$invest->corporate_deposit->holder_name}}</td>
    </tr>
    <tr>
        <th>Date of Booking</th>
        <td>@if(!empty($invest->corporate_deposit->booking_date)){{ date_format(date_create($invest->corporate_deposit->booking_date), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td>@if(!empty($invest->corporate_deposit->maturity_date)){{date_format(date_create($invest->corporate_deposit->maturity_date), $date_format)}}@endif</td>
    </tr>

    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='bond_debenture')
<table class="table table-bordered table-responsive" >
    <!---------modes------------>
    <tr>
        <th>Mode</th>
        <td>{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='online')
    <tr>
        <th>Demat</th>
        <td>{{findNReturn($financial_accounts_with_details['demat'],'financial_account_id', $invest->mode->financial_account, 'depository_participant', 'account_number')}}</td>
    </tr>
    @endif
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode->financial_account, 'bank_locker_agency', 'account_number')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($consultants,'consultant_id', $invest->mode->consultant, 'name')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif
    <!---------modes------------>
    <tr>
        <th>Name of the Corporate</th>
        <td>{{$invest->bond_debenture->bond_debenture_name}}</td>
    </tr>
    <tr>
        <th>Certificate/Deposit No.</th>
        <td>{{$invest->bond_debenture->certificate_number}}</td>
    </tr>
    <tr>
        <th>Certificate Amount</th>
        <td>{{$invest->bond_debenture->amount}}</td>
    </tr>
    <tr>
        <th>Name of Deposit Holder</th>
        <td>{{$invest->bond_debenture->holder_name}}</td>
    </tr>
    <tr>
        <th>Date of Booking</th>
        <td>@if(!empty($invest->bond_debenture->booking_date)){{ date_format(date_create($invest->bond_debenture->booking_date), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td>@if(!empty($invest->bond_debenture->maturity_date)){{ date_format(date_create($invest->bond_debenture->maturity_date), $date_format) }}@endif</td>
    </tr>
    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->
    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <!--<img width="100" src="{{--asset('/storage')--}}/{{-- $thumb['SMALL_IMAGE'] --}}" />--><?php /*}else{*/?>
    <!--<img width="100" src="{{--asset('/storage')--}}/uploads/pdf_default.png" />-->
    <?php /*} */?>
    <!--</td>
</tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>


</table>
@elseif($key=='recurring_deposit')
<table class="table table-bordered table-responsive" >
    <tr>
        <th>Name of the Bank</th>
        <td>{{ $invest->recurring_deposit->bank_name?findNReturn($financial_accounts_with_details['bank_account'],'financial_account_id', $invest->recurring_deposit->bank_name, 'name', 'account_number'):$invest->recurring_deposit->other_bank }}</td>
    </tr>
    <tr>
        <th>Certificate/Deposit No.</th>
        <td>{{$invest->recurring_deposit->deposit_number}}</td>
    </tr>
    <tr>
        <th>Name of Deposit Holder</th>
        <td>{{$invest->recurring_deposit->holder_name}}</td>
    </tr>
    <tr>
        <th>Date of Booking</th>
        <td>@if(!empty($invest->recurring_deposit->booking_date)){{ date_format(date_create($invest->recurring_deposit->booking_date), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td>@if(!empty($invest->recurring_deposit->maturity_date)){{ date_format(date_create($invest->recurring_deposit->maturity_date), $date_format) }}@endif</td>
    </tr>

    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->

    <tr>
        <th>Amount</th>
        <td>{{$invest->recurring_deposit->amount}}</td>
    </tr>

    <!---------modes------------>
    <tr>
        <th>Mode</th>
        <td>{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode->financial_account, 'bank_locker_agency', 'account_number')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($consultants,'consultant_id', $invest->mode->consultant, 'name')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif
    <!---------modes------------>

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{--asset('/storage')--}}/{{-- $thumb['SMALL_IMAGE'] --}}" /><?php /*}else{*/?>
                <img width="100" src="{{--asset('/storage')--}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='equity_shares_listed')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of the Share</th>
        <td>{{$invest->equity_shares_listed->share_name}}</td>
    </tr>
    <tr>
        <th>No. of Shares held</th>
        <td>{{$invest->equity_shares_listed->number_of_shares_held}}</td>
    </tr>
    <tr>
        <th>Demat Account</th>
        <td>
            {{$invest->equity_shares_listed->demat_account_number?findNReturn($financial_accounts_with_details['demat_account'],'financial_account_id', $invest->equity_shares_listed->demat_account_number, 'depository_participant', 'account_number'):$invest->equity_shares_listed->demat_account_number_other}}
        </td>
    </tr>
    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='equity_shares_unlisted')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of the Company</th>
        <td>{{$invest->equity_shares_unlisted->company_name}}</td>
    </tr>
    <tr>
        <th>Corporate Identification No.</th>
        <td>{{$invest->equity_shares_unlisted->	corporate_identification_number}}</td>
    </tr>
    <tr>
        <th>No. of Shares Held</th>
        <td>{{$invest->equity_shares_unlisted->number_of_shares_held}}</td>
    </tr>
    <tr>
        <th>Share Certificate Nos</th>
        <td>{{$invest->equity_shares_unlisted->share_certificate_number}}</td>
    </tr>
    <!---------modes------------>
    <tr>
        <th>Mode</th>
        <td>{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode->financial_account, 'bank_locker_agency', 'account_number')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($consultants,'consultant_id', $invest->mode->consultant, 'name')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif
    <!---------modes------------>

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{--asset('/storage')--}}/{{-- $thumb['SMALL_IMAGE'] --}}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='mutual_fund')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of Fund House</th>
        <td>{{$invest->mutual_fund->fund_house_name}}</td>
    </tr>
    <tr>
        <th>Name of the Scheme</th>
        <td>{{$invest->mutual_fund->scheme_name}}</td>
    </tr>
    <tr>
        <th>No. of Units Held</th>
        <td>{{$invest->mutual_fund->units_held}}</td>
    </tr>
    <!---------modes------------>
    <tr>
        <th>Mode</th>
        <td>{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='online')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->online_account_type, $my_finance_mode_online_type)?$my_finance_mode_online_type[$invest->mode->online_account_type]:''}}</td>
    </tr>
    <tr>
        <th>Details</th>
        @if($invest->mode->online_account_type=='bank_account')
        <td>{{findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account, 'name', 'account_number')}}</td>
        @elseif($invest->mode->online_account_type=='demat_account')
        <td>{{findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account, 'depository_participant', 'account_number')}}</td>
        @elseif($invest->mode->online_account_type=='mutual_fund')
        <td>{{findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account, 'organisation_name')}}</td>
        @endif

    </tr>
    @endif
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode->financial_account, 'bank_locker_agency', 'account_number')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($consultants,'consultant_id', $invest->mode->consultant, 'name')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif
    <!---------modes------------>

    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='credit_card')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of Issuer Bank</th>
        <td>{{$invest->credit_card->issuer_bank?findNReturn($financial_accounts_with_details['bank_account'],'financial_account_id', $invest->credit_card->issuer_bank, 'name', 'account_number'):$invest->credit_card->issuer_other_bank}}</td>
    </tr>
    <tr>
        <th>Credit Card No.</th>
        <td>{{$invest->credit_card->credit_card_number}}</td>
    </tr>
    <tr>
        <th>Credit Card Type</th>
        <td>{{$invest->credit_card->card_type}}</td>
    </tr>
    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='loan_given')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Borrower Name</th>
        <td>{{$invest->loan_given->borrower_name}}</td>
    </tr>
    <tr>
        <th>Amount Due</th>
        <td>{{$invest->loan_given->amount_due}}</td>
    </tr>
    <tr>
        <th>Date of Giving Loan</th>
        <td>@if(!empty($invest->loan_given->date_of_giving_loan)){{date_format(date_create($invest->loan_given->date_of_giving_loan), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Rate of interest(%)</th>
        <td>{{$invest->loan_given->rate_of_interest}}</td>
    </tr>
    <tr>
        <th>Rate of Interest</th>
        <td>{{strtoupper($invest->loan_given->rate_pa_pm)}}</td>
    </tr>
    <tr>
        <th>Interest Calculation Method</th>
        <td>{{ucfirst($invest->loan_given->interest_calculation_method)}}</td>
    </tr>
    <tr>
        <th>Witness</th>
        <td>{{$invest->loan_given->witness}}</td>
    </tr>
    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='loan_taken')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Borrower Name</th>
        <td>{{$invest->loan_taken->lender_name}}</td>
    </tr>
    <tr>
        <th>Amount Due</th>
        <td>{{$invest->loan_taken->amount_due}}</td>
    </tr>
    <tr>
        <th>Date of Giving Loan</th>
        <td>@if(!empty($invest->loan_taken->date_of_loan_start)){{date_format(date_create($invest->loan_taken->date_of_loan_start), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Rate of interest(%)</th>
        <td>{{$invest->loan_taken->rate_of_interest}}</td>
    </tr>
    <tr>
        <th>Rate of Interest</th>
        <td>{{strtoupper($invest->loan_taken->rate_pa_pm)}}</td>
    </tr>
    <tr>
        <th>Interest Calculation Method</th>
        <td>{{ucfirst($invest->loan_taken->interest_calculation_method)}}</td>
    </tr>
    <tr>
        <th>Witness</th>
        <td>{{$invest->loan_taken->witness}}</td>
    </tr>
    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>
</table>

@elseif($key=='insurance_product')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of the Insurance Co.</th>
        <td>{{$invest->insurance_product->insurance_company_name}}</td>
    </tr>
    <tr>
        <th>Name of the Insured</th>
        <td>{{$invest->insurance_product->insured_name}}</td>
    </tr>
    <tr>
        <th>Policy Name</th>
        <td>{{$invest->insurance_product->policy_name}}</td>
    </tr>
    <tr>
        <th>Policy Type</th>
        <td>{{$invest->insurance_product->policy_type}}</td>
    </tr>
    <tr>
        <th>Policy No.</th>
        <td>{{$invest->insurance_product->policy_number}}</td>
    </tr>
    <tr>
        <th>Policy Commencement Date</th>
        <td>@if(!empty($invest->insurance_product->policy_commencement_date)){{date_format(date_create($invest->insurance_product->policy_commencement_date), $date_format)}}@endif </td>
    </tr>
    <tr>
        <th>Sum Assured</th>
        <td>{{$invest->insurance_product->sum_assured}}</td>
    </tr>
    <tr>
        <th>Issuing Branch Address</th>
        <td>{{$invest->insurance_product->issuing_branch_address, $invest->insurance_product->city, $invest->insurance_product->state, $invest->insurance_product->pin}}</td>
    </tr>
    <tr>
        <th>Service Provider Personnel</th>
        <td>{{$invest->insurance_product->service_provider_personnel ? findNReturn($consultants,'consultant_id', $invest->insurance_product->service_provider_personnel, 'name') : ''}}
        </td>
    </tr>

    <!---------modes------------>
    <tr>
        <th>Mode</th>
        <td>{{ ucfirst($invest->mode->mode_type) }}</td>
    </tr>
    @if($invest->mode->mode_type=='online')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->online_account_type, $my_finance_mode_online_type)?$my_finance_mode_online_type[$invest->mode->online_account_type]:''}}</td>
    </tr>
    <tr>
        <th>Details</th>
        @if($invest->mode->online_account_type=='bank_account')
        <td>{{findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account, 'name', 'account_number')}}</td>
        @elseif($invest->mode->online_account_type=='demat_account')
        <td>{{findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account, 'depository_participant', 'account_number')}}</td>
        @elseif($invest->mode->online_account_type=='mutual_fund')
        <td>{{findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account, 'organisation_name')}}</td>
        @endif

    </tr>
    @endif
    @if($invest->mode->mode_type=='physical')
    <tr>
        <th>Mode Type</th>
        <td>{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode->financial_account, 'bank_locker_agency', 'account_number')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td>{{findNReturn($consultants,'consultant_id', $invest->mode->consultant, 'name')}}</td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif
    <!---------modes------------>

    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='nsc')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of the Holder</th>
        <td>{{$invest->nsc->holder_name}}</td>
    </tr>
    <tr>
        <th>Certificate No.</th>
        <td>{{$invest->nsc->certificate_number}}</td>
    </tr>
    <tr>
        <th>Certificate Amount</th>
        <td>{{$invest->nsc->amount}}</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td>
            @if(!empty($invest->nsc->date_of_maturity)){{date_format(date_create($invest->nsc->date_of_maturity), $date_format)}}@endif
        </td>
    </tr>
    <tr>
        <th>Issuing Institution</th>
        <td>{{$invest->nsc->issuing_institution}}</td>
    </tr>
    <tr>
        <th>Issuing Institution Address</th>
        <td>{{$invest->nsc->issuing_institution_address, $invest->nsc->city, $invest->nsc->state, $invest->nsc->pin}}</td>
    </tr>

    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='nps')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Name of the Account holder</th>
        <td>{{$invest->nps->holder_name}}</td>
    </tr>
    <tr>
        <th>Permanent Retirement Account No.(PRAN)</th>
        <td>{{$invest->nps->permanent_retirement_account_number}}</td>
    </tr>
    <tr>
        <th>Pension Fund Manager</th>
        <td>{{$invest->nps->pension_fund_manager}}</td>
    </tr>
    <tr>
        <th>Accumulated Balance</th>
        <td>{{$invest->nps->accumulated_balance}}</td>
    </tr>
    <tr>
        <th>As On Date</th>
        <td>@if(!empty($invest->nps->as_on_date)){{date_format(date_create($invest->nps->as_on_date), $date_format)}}@endif</td>
    </tr>

    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='pf')
<table class="table table-bordered table-responsive epologue-my-finance-table" >
    <tr>
        <th>Type of PF</th>
        <td>{{$invest->pf->pf_type}}</td>
    </tr>
    <tr>
        <th>Name of Account Holder</th>
        <td>{{$invest->pf->holder_name}}</td>
    </tr>
    <tr>
        <th>PF Membership No.</th>
        <td>{{$invest->pf->pf_membership_number}}</td>
    </tr>
    <tr>
        <th>Date of Commencement of PF Membership</th>
        <td>@if(!empty($invest->pf->date_of_commencement_of_pf_membership)){{date_format(date_create($invest->pf->date_of_commencement_of_pf_membership), $date_format)}}@endif </td>
    </tr>
    <tr>
        <th>EPS Membership No.</th>
        <td>{{$invest->pf->eps_membership_number}}</td>
    </tr>
    <tr>
        <th>Universal Account No.</th>
        <td>{{$invest->pf->universal_account_number}}</td>
    </tr>
    <tr>
        <th>Accumulated Balance</th>
        <td>{{$invest->pf->accumulated_balance}}</td>
    </tr>
    <tr>
        <th>As On Date</th>
        <td> @if(!empty($invest->pf->as_on_date)){{date_format(date_create($invest->pf->as_on_date), $date_format)}}@endif</td>
    </tr>
    <!-----------nominees-------->
    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>
    <!-----------nominees-------->

    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='other')
<table class="table table-bordered table-responsive" >
    <tr>
        <th>Type of Investment</th>
        <td>{{$invest->other->type_of_investment}}</td>
    </tr>
    <tr>
        <th>Investor Name</th>
        <td>{{$invest->other->investor_name}}</td>
    </tr>
    <tr>
        <th>Document No.</th>
        <td>{{$invest->other->document_number}}</td>
    </tr>
    <tr>
        <th>Investment Amount</th>
        <td>{{$invest->other->amount}}</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td>@if(!empty($invest->other->date_of_maturity)){{date_format(date_create($invest->other->date_of_maturity), $date_format)}}@endif</td>
    </tr>
    <!------files----->
    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>
    <!--<tr>
        <th>File</th>
        <td>
            <?php
    /*            $meta   =   json_decode($doc->media->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$doc->media->thumbnails){ $thumb=json_decode($doc->media->thumbnails, true); */?>
                <img width="100" src="{{asset('/storage')}}/{{ $thumb['SMALL_IMAGE'] }}" /><?php /*}else{*/?>
                <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
            <?php /*} */?>
        </td>
    </tr>-->
    <!------files----->
    @endforeach
    <tr>
        <th>Notes</th>
        <td>{{$invest->notes}}</td>
    </tr>

</table>
@endif
@endforeach

@endif
@endforeach
@endif

<!--------------documents----------------->
@if (count($documents))
<a name="doxe">
<div class="holding-account">
    <div class="col-md-12">
        <h4 class="text-center">DOCUMENTS</h4>
    </div>
</div>
    </a>
<table class="table table-bordered table-responsive epologue-my-finance-table">
    <tr>
        <th>S. No.</th>
        <th>Type</th>
        <th>Title</th>
        <!--<th>Image</th>-->
    </tr>
    @php
    $index=0;
    @endphp
    @foreach ($documents as $document)
    @if($document->epilogue=='yes' || $document->type==Beyond\Investments\Services\InvestmentService::OnlyForInvestmentDocuments)

    <tr>
        <td><a href="#doc_<?php echo base64_encode($document->document_id) ?>">{{ $index+=1 }}</a></td>
        <td>{{ isset($documentTypes[$document->type]) ? $documentTypes[$document->type] : $investmentsDocType[$document->type] }}</td>
        <td>@php $path =   explode(DIRECTORY_SEPARATOR, $document->media->file_path) @endphp {{$path[1]}}</td>
       <!-- <td><?php
/*
            $meta   =   json_decode($document->meta_data);
            if($meta->extension!='pdf'&&$document->thumbnails){ $thumb=json_decode($document->thumbnails, true); */?>
                <img width="100" src="{{asset("/storage")}}/{{-- $thumb['SMALL_IMAGE'] --}}" /><?php /*}else{*/?>
                <img width="100" src="{{asset("/storage")}}/uploads/pdf_default.png" />
            <?php /*} */?></td>-->
    </tr>
    @endif
    @endforeach

</table>

<!------------single----->
@php
$index=0
@endphp
@foreach ($documents as $document)
@if($document->epilogue=='yes' || $document->type==Beyond\Investments\Services\InvestmentService::OnlyForInvestmentDocuments)
    <a name="doc_<?php echo base64_encode($document->document_id) ?>">
        <div class="holding-account">
            <div class="col-md-12">
                <h4 class="text-center">DOCUMENT #{{ $index+=1 }}</h4>
            </div>
        </div>
    </a>
    <table class="table table-bordered table-responsive epologue-my-finance-table" id="doc_<?php echo base64_encode($document->document_id) ?>">
        <tr>
            <th>Type</th>
            <td>{{ isset($documentTypes[$document->type]) ? $documentTypes[$document->type] : $investmentsDocType[$document->type] }}</td>
        </tr>
        <tr>
            <th>Title</th>
            <td>@php $path =   explode(DIRECTORY_SEPARATOR, $document->media->file_path) @endphp {{$path[1]}}</td>
        </tr>
        <!--<tr>
            <th>Image</th>
            <td><?php
/*                $meta   =   json_decode($document->meta_data);
                if(in_array($meta->extension, $supportedImageTypes)&&$document->thumbnails){ $thumb=json_decode($document->thumbnails, true); */?>
                    <img width="100" src="{{asset('/storage')}}/{{-- $thumb['SMALL_IMAGE'] --}}" /><?php /*}else{*/?>
                    <img width="100" src="{{asset('/storage')}}/uploads/pdf_default.png" />
                <?php /*} */?></td>
        </tr>-->
        <tr>
            <th>Epilogue</th>
            <td>{{ucfirst($document->epilogue)}}</td>
        </tr>
    </table>
@endif
@endforeach
<!------------single----->
@endif
<!--------------documents----------------->
