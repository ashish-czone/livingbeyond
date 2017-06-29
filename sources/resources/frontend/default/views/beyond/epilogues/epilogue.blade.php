
<style>
    div{margin:0;padding:0;}

.text-center{ text-align: center;}

    table {
        width: 100%;
        font-size: 16px;
        border-collapse: collapse;margin-bottom: 30px;
    }
    table th, td {
        border: 1px solid #ddd;
        width: 50%;
    }



.epologue-table th, .epologue-table td{
    width: 50%;
}
    .epologue-finance-table{ width: 100%;}

    .epologue-finance-table

.epologue-finance-table th, .epologue-finance-table td{
      width: 32%;
}
.epologue-my-finance-table th, .epologue-my-finance-table td{ width:16.5%;}

    .epilogue-description p{
        font-size: 21px; color: #000011;padding-bottom: 0px;
      }

</style>


<?php

$date_format    =   'd/m/Y';
if(!function_exists('findNReturn')) {
    function findNReturn($findIn, $key, $val)
    {
        if (!empty($findIn)) {
            foreach ($findIn as $find) {
                if ($find[$key] == $val) {

                    return $find;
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

$my_finance_mode_physical_type=['financial_account'=>'Locker/Vault', 'consultant'=>'Service Provider Personnel', 'stored_other'=>'Other'];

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


@include('beyond.epilogues.epilogue_table_of_content')

@include('beyond.epilogues.epilogue_my_profile')

@php

$index=0;

@endphp

@if (count($financials))
<div name="holdingaccounts"></div>
<table class="table epologue-finance-table testing">
    <tr>
        <th colspan="4" style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Holding Accounts</th>
    </tr>
    <tr>
        <th style="width: 25%;">S. No.</th>
        <th style="width: 25%;">Institution Name</th>
        <th style="width: 25%;">Account Type</th>
        <th style="width: 25%;">Account Number</th>
    </tr>
    @foreach ($financials as $financial)
    @php
        $index+=1;
    @endphp
    <tr>
        <td style="width: 25%;"><div >{{ $index }}</div></td>
        <td style="width: 25%;">{{ $financial->institution_name }}</td>
        <td style="width: 25%;">{{ $financialTypes[$financial->type] }}</td>
        <td style="width: 25%;">{{ $financial->account_number }}</td>
    </tr>
    @endforeach
</table>


@if (count($financial_accounts_with_details['bank_account']))
<div></div>
<table style="margin-top: 30px;">
    <tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Bank Accounts</th></tr>
</table>

@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['bank_account'] as $account)
<table style="width: 100%;" name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Bank Account #{{ $index+=1 }}</th></tr>
</table>
    <table style="width: 100%;" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">
        <tr>
            <th>Bank Name
            </th>
            <td>{{ $account->bank_account->name }}</td>
        </tr>
        <tr>
            <th>Branch Address</th>
            <td>{{ $account->bank_account->address }}, {{ $account->bank_account->city }}, {{ $account->bank_account->state }}, {{ $account->bank_account->pin }}</td>
        </tr>
        <tr>
            <th>Branch Contact No.</th>
            <td>{{ $account->bank_account->contact }}</td>
        </tr>
        <tr>
            <th>Branch Email ID</th>
            <td>{{ $account->bank_account->email }}</td>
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
            <td>{{ $account->bank_account->account_type?ucfirst($account->bank_account->account_type):'' }}</td>
        </tr>
        <tr>
            <th>Branch IFSC Code</th>
            <td>{{ $account->bank_account->ifsc }}</td>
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

<div></div>
@if (count($financial_accounts_with_details['demat_account']))
<table style="width: 100%;"><tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Demat Accounts</th></tr></table>

@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['demat_account'] as $account)
<table style="width: 100%;" name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <tr><th style="text-align: center; background-color:#F3F3F3; height: 30px; width: 100%;">Demat Account #{{$index+=1}}</th></tr></table>
    <table style="width: 100%;" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">

        <tr>
            <th>Depository</th> <td>{{$account->demat_account->depository}}</td>
        </tr>
        <tr>
            <th>Depository Participant Name</th><td>{{$account->demat_account->depository_participant}}</td>
        </tr>
        <tr>
            <th>Depository Participant ID</th><td>{{$account->demat_account->depository_participant_id}}</td>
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
<table style="width: 100%;" >
    <tr><th colspan="2" style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Mutual Funds</th></tr></table>
@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['mutual_fund'] as $account)
<table style="width: 100%" name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Mutual Fund #{{$index+=1}}</th></tr></table>
    <table width="100%;" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">
        <tr>
            <th>Name of the Organisation</th><td>{{ $account->mutual_fund->organisation_name }}</td>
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

<table><tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Lockers</th></tr></table>
@php
$index=0
@endphp
@foreach ($financial_accounts_with_details['locker'] as $account)
<table name="fin_<?php echo base64_encode($account->financial_account_id) ?>">
    <tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">Locker #{{$index+=1}}</th></tr></table>
    <table style="width: 100%;" id="fin_<?php echo base64_encode($account->financial_account_id) ?>">
        <tr>
            <th>Name of the Bank/ Vault Agency</th><td>{{ $account->locker->bank_locker_agency }}</td>
        </tr>
        <tr>
            <th>Locker/ Vault No.</th><td>{{ $account->account_number }}</td>
        </tr>
        <tr>
            <th>Address</th><td>{{ $account->locker->address }}, {{$account->locker->city}}, {{$account->locker->state}}, {{$account->locker->pin}}</td>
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

<div name="serviceproviderpersonnels">
<table class="table epologue-finance-table " style="width: 100%;">
    <tr><th colspan="4" style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">SERVICE PROVIDER PERSONNEL</th></tr>
    <tr>
        <th style="width: 25%;">S. No.</th>
        <th style="width: 25%;">Service Provider Type</th>
        <th style="width: 25%;">Name</th>
        <th style="width: 25%;">Mobile</th>
    </tr>
    @php
    $index=0
    @endphp
    @foreach ($consultants as $consultant)
    <tr>
        <td style="width: 25%;"><div >{{$index+=1}}</div></td>
        <td style="width: 25%;">{{ $consultantTypes[$consultant->service_provider] }}</td>
        <td style="width: 25%;">{{ $consultant->name }}</td>
        <td style="width: 25%;">{{ $consultant->mobile }}</td>
    </tr>
    @endforeach
</table>
    <div></div>
@php
$index=0
@endphp
@foreach ($consultants as $consultant)
<table style="width: 100%;" name="sp_<?php echo base64_encode($consultant->consultant_id) ?>">
    <tr><th colspan="2" style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">SERVICE PROVIDER PERSONNEL #{{$index+=1}}</th></tr></table>
    <table class="table epologue-finance-table" style="width: 100%;" id="sp_<?php echo base64_encode($consultant->consultant_id) ?>">
        <tr>
            <td style="width: 50%">Service Provider</td>
            <td style="width: 50%">{{ $consultantTypes[$consultant->service_provider] }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Name</td>
            <td style="width: 50%">{{ $consultant->name }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Designation</td>
            <td style="width: 50%">{{ $consultant->designation }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Regulatory Membership No./ Code</td>
            <td style="width: 50%">{{ $consultant->regulatory_membership_number }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Firm/ Organisation Name</td>
            <td style="width: 50%">{{ $consultant->organisation_name }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Office Address</td>
            <td style="width: 50%">{{ $consultant->office_address, $consultant->city, $consultant->state, $consultant->pin }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Mobile No.</td>
            <td style="width: 50%">{{ $consultant->mobile }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Fixed Landline No.</td>
            <td style="width: 50%">{{ $consultant->landline }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Official Mail ID</td>
            <td style="width: 50%">{{ $consultant->office_email }}</td>
        </tr>
        <tr>
            <td style="width: 50%">Personal Mail ID</td>
            <td style="width: 50%">{{ $consultant->personal_email }}</td>
        </tr>

    </table>
@endforeach
@endif
<div></div>
@if (count($investments))

    <table name="myfinance" style="width: 100%;">
        <tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">My Finance</th></tr></table>

@foreach ($investments as $key=>$investment)

@if(count($investment))
<table style="width: 100%;">
    <tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">{{ $investmentTypes[$key] }}</th></tr></table>

<table style="width: 100%;">
    <tr>
        <th style="width: {{100/(count($tableHeaders[$key])+1)}}%">S. No.</th>
        @foreach($tableHeaders[$key] as $header)
        <th style="width: {{100/(count($tableHeaders[$key])+1)}}%">{{ $header }}</th>
        @endforeach
    </tr>
    @php
    $ind=0
    @endphp
    @foreach($investment as $invest)
    <tr>
        <td style="width: {{100/(count($tableHeaders[$key])+1)}}%"><div >{{ $ind+=1 }}</div></td>
        @foreach($tableHeaders[$key] as $index=>$value)
            @if(in_array($index,$investmentDatesOnly) && !empty($invest[$index]))
                <td style="width: {{100/(count($tableHeaders[$key])+1)}}%">{{date_format(date_create($invest[$index]), $date_format)}}</td>
            @else
                <td style="width: {{100/(count($tableHeaders[$key])+1)}}%">{{$invest[$index]}}</td>
            @endif
        @endforeach
    </tr>
    @endforeach
</table>
@php
$ind=0
@endphp
@foreach($investmentsWithRelations[$key] as $invest)
<table style="width: 100%;" name="inv_<?php echo base64_encode($invest->investment_id) ?>">
    <tr><th style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">{{ $investmentTypes[$key] }} #{{$ind+=1}}</th></tr></table>
@if($key=='fixed_deposit')
<table style="width: 100%;">
    <tr>
        <td style="width: 50%;">Name of the Bank</td>
        <td style="width: 50%;">
            {{ $invest->fixed_deposit->bank_name?$invest->fixed_deposit->financial_account->bank_account->name.' - '.$invest->fixed_deposit->financial_account->account_number:$invest->fixed_deposit->other_bank }}
            </td>
    </tr>
    <tr>
        <td style="width: 50%;">Certificate/ Deposit No.</td>
        <td style="width: 50%;">{{$invest->fixed_deposit['deposit_number']}}</td>
    </tr>
    <tr>
        <td style="width: 50%;">Name of Deposit Holder</td>
        <td style="width: 50%;">{{$invest->fixed_deposit['holder_name']}}</td>
    </tr>
    <tr>
        <td style="width: 50%;">Date of Booking</td>
        <td>@if(!empty($invest->fixed_deposit['booking_date'])){{date_format(date_create($invest->fixed_deposit['booking_date']), $date_format)}}@endif</td>
    </tr>
    <tr>
        <td style="width: 50%;">Date of Maturity</td>
        <td style="width: 50%;">@if(!empty($invest->fixed_deposit['maturity_date'])){{date_format(date_create($invest->fixed_deposit['maturity_date']), $date_format)}}@endif</td>
    </tr>

    <tr>
        <td style="width: 50%;">Nominee Updated</td>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>

    <tr>
        <td style="width: 50%;">Amount</td>
        <td style="width: 50%;">{{$invest->fixed_deposit['amount']}}</td>
    </tr>

    <tr>
        <td style="width: 50%;">Mode</td>
        <td style="width: 50%;">{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <td style="width: 50%;">Mode Type</td>
        <td style="width: 50%;">{{array_key_exists($invest->mode['physical_account_type'], $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <td style="width: 50%;">Details</td>
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account']); if(!empty($variable)){ echo $variable->locker->bank_locker_agency.' - '.$variable->account_number; } else{echo '';} ?></td>
    </tr>
    @elseif($invest->mode['physical_account_type']=='consultant')
    <tr>
        <td style="width: 50%;">Details</td>
        <td style="width: 50%;"><?php $variable = findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name');
                    if(!empty($variable))
                    {
                        echo $variable->name;
                    }else{
                        echo '';
                    }
            ?>
            </td>
    </tr>
    @elseif($invest->mode['physical_account_type']=='stored_other')
    <tr>
        <td style="width: 50%;">Details</td>
        <td style="width: 50%;">{{$invest->mode['stored_other']}}</td>
    </tr>
    @endif

    @endif


    @foreach($invest->documents as $doc)
    <tr>
        <td style="width: 50%;">File Title</td>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <td style="width: 50%;">Notes</td>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='corporate_deposit')
<table  style="width: 100%;">


    <tr>
        <th>Mode</th>
        <td style="width: 50%;">{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td style="width: 50%;">{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account']); if(!empty($variable)){ echo $variable->locker->bank_locker_agency.' - '.$variable->account_number; } else{echo '';} ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name');
            if(!empty($variable))
            {
                echo $variable->name;
            }else{
                echo '';
            }
            ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td style="width: 50%;">{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif


    <tr>
        <th>Name of the Corporate</th>
        <td style="width: 50%;">{{$invest->corporate_deposit->corporate_name}}</td>
    </tr>
    <tr>
        <th>Certificate/ Deposit No.</th>
        <td style="width: 50%;">{{$invest->corporate_deposit->certificate_number}}</td>
    </tr>
    <tr>
        <th>Certificate Amount</th>
        <td style="width: 50%;">{{$invest->corporate_deposit->amount}}</td>
    </tr>
    <tr>
        <th>Name of Deposit Holder</th>
        <td style="width: 50%;">{{$invest->corporate_deposit->holder_name}}</td>
    </tr>
    <tr>
        <th>Date of Booking</th>
        <td style="width: 50%;">@if(!empty($invest->corporate_deposit->booking_date)){{ date_format(date_create($invest->corporate_deposit->booking_date), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td style="width: 50%;">@if(!empty($invest->corporate_deposit->maturity_date)){{date_format(date_create($invest->corporate_deposit->maturity_date), $date_format)}}@endif</td>
    </tr>


    <tr>
        <th>Nominee Updated</th>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>



    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='bond_debenture')
<table style="width: 100%;" >

    <tr>
        <th>Mode</th>
        <td style="width: 50%;">{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='online')
    <tr>
        <th>Demat</th>
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account);
            if(!empty($variable))
            {
                echo $variable->demat_account->depository_participant.' - '.$variable->account_number;
            }else{
                echo '';
            }
            ?></td>
    </tr>
    @endif
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td style="width: 50%;">{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account']); if(!empty($variable)){ echo $variable->locker->bank_locker_agency.' - '.$variable->account_number; } else{echo '';} ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name');
            if(!empty($variable))
            {
                echo $variable->name;
            }else{
                echo '';
            }
            ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td style="width: 50%;">{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif

    <tr>
        <th>Name of the Corporate</th>
        <td style="width: 50%;">{{$invest->bond_debenture->bond_debenture_name}}</td>
    </tr>
    <tr>
        <th>Certificate/Deposit No.</th>
        <td style="width: 50%;">{{$invest->bond_debenture->certificate_number}}</td>
    </tr>
    <tr>
        <th>Certificate Amount</th>
        <td style="width: 50%;">{{$invest->bond_debenture->amount}}</td>
    </tr>
    <tr>
        <th>Name of Deposit Holder</th>
        <td style="width: 50%;">{{$invest->bond_debenture->holder_name}}</td>
    </tr>
    <tr>
        <th>Date of Booking</th>
        <td style="width: 50%;">@if(!empty($invest->bond_debenture->booking_date)){{ date_format(date_create($invest->bond_debenture->booking_date), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td style="width: 50%;">@if(!empty($invest->bond_debenture->maturity_date)){{ date_format(date_create($invest->bond_debenture->maturity_date), $date_format) }}@endif</td>
    </tr>

    <tr>
        <th>Nominee Updated</th>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>


    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>


</table>
@elseif($key=='recurring_deposit')
<table style="width: 100%;" >
    <tr>
        <th>Name of the Bank</th>
        <td>{{ $invest->recurring_deposit->bank_name?$invest->recurring_deposit->financial_account->bank_account->name.' - '.$invest->recurring_deposit->financial_account->account_number:$invest->recurring_deposit->other_bank }}</td>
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
        <td >@if(!empty($invest->recurring_deposit->booking_date)){{ date_format(date_create($invest->recurring_deposit->booking_date), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td >@if(!empty($invest->recurring_deposit->maturity_date)){{ date_format(date_create($invest->recurring_deposit->maturity_date), $date_format) }}@endif</td>
    </tr>


    <tr>
        <th>Nominee Updated</th>
        <td>{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>


    <tr>
        <th>Amount</th>
        <td>{{$invest->recurring_deposit->amount}}</td>
    </tr>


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
        <td><?php $variable = findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account']); if(!empty($variable)){ echo $variable->locker->bank_locker_agency.' - '.$variable->account_number; } else{echo '';} ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td><?php $variable = findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name');
            if(!empty($variable))
            {
                echo $variable->name;
            }else{
                echo '';
            }
            ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td>{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif



    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='equity_shares_listed')
<table style="width: 100%;" >
    <tr>
        <th>Name of the Share</th>
        <td style="width: 50%;">{{$invest->equity_shares_listed->share_name}}</td>
    </tr>
    <tr>
        <th>No. of Shares held</th>
        <td style="width: 50%;">{{$invest->equity_shares_listed->number_of_shares_held}}</td>
    </tr>
    <tr>
        <th>Demat Account</th>
        <td style="width: 50%;">
            {{$invest->equity_shares_listed->demat_account_number?$invest->equity_shares_listed->financial_account->demat_account->depository_participant.' - '. $invest->equity_shares_listed->financial_account->account_number:$invest->equity_shares_listed->demat_account_number_other}}
        </td>
    </tr>

    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='equity_shares_unlisted')
<table style="width: 100%;" >
    <tr>
        <th>Name of the Company</th>
        <td style="width: 50%;">{{$invest->equity_shares_unlisted->company_name}}</td>
    </tr>
    <tr>
        <th>Corporate Identification No.</th>
        <td style="width: 50%;">{{$invest->equity_shares_unlisted->	corporate_identification_number}}</td>
    </tr>
    <tr>
        <th>No. of Shares Held</th>
        <td style="width: 50%;">{{$invest->equity_shares_unlisted->number_of_shares_held}}</td>
    </tr>
    <tr>
        <th>Share Certificate Nos</th>
        <td style="width: 50%;">{{$invest->equity_shares_unlisted->share_certificate_number}}</td>
    </tr>

    <tr>
        <th>Mode</th>
        <td style="width: 50%;">{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td style="width: 50%;">{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account']); if(!empty($variable)){ echo $variable->locker->bank_locker_agency.' - '.$variable->account_number; } else{echo '';} ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name');
            if(!empty($variable))
            {
                echo $variable->name;
            }else{
                echo '';
            }
            ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td style="width: 50%;">{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif



    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='mutual_fund')
<table style="width: 100%;" >
    <tr>
        <th>Name of Fund House</th>
        <td style="width: 50%;">{{$invest->mutual_fund->fund_house_name}}</td>
    </tr>
    <tr>
        <th>Name of the Scheme</th>
        <td style="width: 50%;">{{$invest->mutual_fund->scheme_name}}</td>
    </tr>
    <tr>
        <th>No. of Units Held</th>
        <td style="width: 50%;">{{$invest->mutual_fund->units_held}}</td>
    </tr>

    <tr>
        <th>Mode</th>
        <td style="width: 50%;">{{ ucfirst($invest->mode['mode_type']) }}</td>
    </tr>
    @if($invest->mode['mode_type']=='online')
    <tr>
        <th>Mode Type</th>
        <td style="width: 50%;">{{array_key_exists($invest->mode->online_account_type, $my_finance_mode_online_type)?$my_finance_mode_online_type[$invest->mode->online_account_type]:''}}</td>
    </tr>
    <tr>
        <th>Details</th>
        @if($invest->mode->online_account_type=='bank_account')
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account);
            if(!empty($variable))
            {
                echo $variable->bank_account->name.' - '.$variable->account_number;
            }else{
                echo '';
            }
            ?>
            </td>

        @elseif($invest->mode->online_account_type=='demat_account')
        <td style="width: 50%;">
            <?php $variable = findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account);
            if(!empty($variable))
            {
                echo $variable->demat_account->depository_participant.' - '.$variable->account_number;
                }else{
                echo '';
            }
            ?>
        </td>

        @elseif($invest->mode->online_account_type=='mutual_fund')
        <td style="width: 50%;">
            <?php
                    $variable = findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account);
                    if(!empty($variable))
                    {
                        echo $variable->mutual_fund->organisation_name;
                    }else{
                        echo '';
                    }
            ?>
        </td>
        @endif

    </tr>
    @endif
    @if($invest->mode['mode_type']=='physical')
    <tr>
        <th>Mode Type</th>
        <td style="width: 50%;">{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account']); if(!empty($variable)){ echo $variable->locker->bank_locker_agency.' - '.$variable->account_number; } else{echo '';} ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name');
            if(!empty($variable))
            {
                echo $variable->name;
            }else{
                echo '';
            }
            ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td style="width: 50%;">{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif
    <tr>
        <th>Nominee Updated</th>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>

    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='credit_card')
<table style="width: 100%;" >
    <tr>
        <th>Name of Issuer Bank</th>
        <td style="width: 50%;">{{$invest->credit_card->issuer_bank?$invest->credit_card->financial_account->bank_account->name.' - '.$invest->credit_card->financial_account->account_number:$invest->credit_card->issuer_other_bank}}</td>
    </tr>
    <tr>
        <th>Credit Card No.</th>
        <td style="width: 50%;">{{$invest->credit_card->credit_card_number}}</td>
    </tr>
    <tr>
        <th>Credit Card Type</th>
        <td style="width: 50%;">{{$invest->credit_card->card_type}}</td>
    </tr>

    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='loan_given')
<table style="width: 100%;">
    <tr>
        <th>Borrower Name</th>
        <td style="width: 50%;">{{$invest->loan_given->borrower_name}}</td>
    </tr>
    <tr>
        <th>Amount Due</th>
        <td style="width: 50%;">{{$invest->loan_given->amount_due}}</td>
    </tr>
    <tr>
        <th>Date of Giving Loan</th>
        <td style="width: 50%;">@if(!empty($invest->loan_given->date_of_giving_loan)){{date_format(date_create($invest->loan_given->date_of_giving_loan), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Rate of interest(%)</th>
        <td style="width: 50%;">{{$invest->loan_given->rate_of_interest}}</td>
    </tr>
    <tr>
        <th>Rate of Interest</th>
        <td style="width: 50%;">{{strtoupper($invest->loan_given->rate_pa_pm)}}</td>
    </tr>
    <tr>
        <th>Interest Calculation Method</th>
        <td style="width: 50%;">{{ucfirst($invest->loan_given->interest_calculation_method)}}</td>
    </tr>
    <tr>
        <th>Witness</th>
        <td style="width: 50%;">{{$invest->loan_given->witness}}</td>
    </tr>

    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>
</table>
@elseif($key=='loan_taken')
<table style="width: 100%;">
    <tr>
        <th>Borrower Name</th>
        <td style="width: 50%;">{{$invest->loan_taken->lender_name}}</td>
    </tr>
    <tr>
        <th>Amount Due</th>
        <td style="width: 50%;">{{$invest->loan_taken->amount_due}}</td>
    </tr>
    <tr>
        <th>Date of Giving Loan</th>
        <td style="width: 50%;">@if(!empty($invest->loan_taken->date_of_loan_start)){{date_format(date_create($invest->loan_taken->date_of_loan_start), $date_format) }}@endif</td>
    </tr>
    <tr>
        <th>Rate of interest(%)</th>
        <td style="width: 50%;">{{$invest->loan_taken->rate_of_interest}}</td>
    </tr>
    <tr>
        <th>Rate of Interest</th>
        <td style="width: 50%;">{{strtoupper($invest->loan_taken->rate_pa_pm)}}</td>
    </tr>
    <tr>
        <th>Interest Calculation Method</th>
        <td style="width: 50%;">{{ucfirst($invest->loan_taken->interest_calculation_method)}}</td>
    </tr>
    <tr>
        <th>Witness</th>
        <td style="width: 50%;">{{$invest->loan_taken->witness}}</td>
    </tr>

    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>
</table>

@elseif($key=='insurance_product')
<table style="width: 100%;">
    <tr>
        <th>Name of the Insurance Co.</th>
        <td style="width: 50%;">{{$invest->insurance_product->insurance_company_name}}</td>
    </tr>
    <tr>
        <th>Name of the Insured</th>
        <td style="width: 50%;">{{$invest->insurance_product->insured_name}}</td>
    </tr>
    <tr>
        <th>Policy Name</th>
        <td style="width: 50%;">{{$invest->insurance_product->policy_name}}</td>
    </tr>
    <tr>
        <th>Policy Type</th>
        <td style="width: 50%;">{{$invest->insurance_product->policy_type}}</td>
    </tr>
    <tr>
        <th>Policy No.</th>
        <td style="width: 50%;">{{$invest->insurance_product->policy_number}}</td>
    </tr>
    <tr>
        <th>Policy Commencement Date</th>
        <td style="width: 50%;">@if(!empty($invest->insurance_product->policy_commencement_date)){{date_format(date_create($invest->insurance_product->policy_commencement_date), $date_format)}}@endif </td>
    </tr>
    <tr>
        <th>Sum Assured</th>
        <td style="width: 50%;">{{$invest->insurance_product->sum_assured}}</td>
    </tr>
    <tr>
        <th>Issuing Branch Address</th>
        <td style="width: 50%;">{{$invest->insurance_product->issuing_branch_address, $invest->insurance_product->city, $invest->insurance_product->state, $invest->insurance_product->pin}}</td>
    </tr>
    <tr>
        <th>Service Provider Personnel</th>
        @if($invest->insurance_product->service_provider_personnel)
        <td style="width: 50%;">{{ $invest->insurance_product->consultant->name }}
        </td>
        @elseif($invest->insurance_product->service_provider_personnel=='0')
        <td style="width: 50%;">Agent Name:{{ $invest->insurance_product->agent_name }}, Code: {{$invest->insurance_product->agent_code}}, Contact: {{$invest->insurance_product->agent_contact}} {{ $invest->insurance_product->service_provider_personnel }}
        </td>
        @else
        <td style="width: 50%;"></td>
        @endif
    </tr>


    <tr>
        <th>Mode</th>
        <td style="width: 50%;">{{ ucfirst($invest->mode->mode_type) }}</td>
    </tr>
    @if($invest->mode->mode_type=='online')
    <tr>
        <th>Mode Type</th>
        <td style="width: 50%;">{{array_key_exists($invest->mode->online_account_type, $my_finance_mode_online_type)?$my_finance_mode_online_type[$invest->mode->online_account_type]:''}}</td>
    </tr>
    <tr>
        <th>Details</th>
        @if($invest->mode->online_account_type=='bank_account')
        <td style="width: 50%;">
            <?php $variable = findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account);
            if(!empty($variable))
            {
                echo $variable->bank_account->name.' - '.$variable->account_number;
            }else{
                echo '';
            }
            ?>

        </td>

        @elseif($invest->mode->online_account_type=='demat_account')
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account);
            if(!empty($variable))
            {
                echo $variable->demat_account->depository_participant.' - '.$variable->account_number;
            }else{
                echo '';
            }
            ?></td>

        @elseif($invest->mode->online_account_type=='mutual_fund')
        <td style="width: 50%;"><?php
            $variable = findNReturn($financial_accounts_with_details[$invest->mode->online_account_type],'financial_account_id', $invest->mode->financial_account);
            if(!empty($variable))
            {
                echo $variable->mutual_fund->organisation_name;
            }else{
                echo '';
            }

            ?></td>
        @endif

    </tr>
    @endif
    @if($invest->mode->mode_type=='physical')
    <tr>
        <th>Mode Type</th>
        <td style="width: 50%;">{{array_key_exists($invest->mode->physical_account_type, $my_finance_mode_physical_type)?$my_finance_mode_physical_type[$invest->mode->physical_account_type]:''}}</td>
    </tr>
    @if($invest->mode->physical_account_type=='financial_account')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($financial_accounts_with_details['locker'],'financial_account_id', $invest->mode['financial_account']); if(!empty($variable)){ echo $variable->locker->bank_locker_agency.' - '.$variable->account_number; } else{echo '';} ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='consultant')
    <tr>
        <th>Details</th>
        <td style="width: 50%;"><?php $variable = findNReturn($consultants,'consultant_id', $invest->mode['consultant'], 'name');
            if(!empty($variable))
            {
                echo $variable->name;
            }else{
                echo '';
            }
            ?></td>
    </tr>
    @elseif($invest->mode->physical_account_type=='stored_other')
    <tr>
        <th>Details</th>
        <td style="width: 50%;">{{$invest->mode->stored_other}}</td>
    </tr>
    @endif

    @endif



    <tr>
        <th>Nominee Updated</th>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>



    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='nsc')
<table style="width: 100%;">
    <tr>
        <th>Name of the Holder</th>
        <td style="width: 50%;">{{$invest->nsc->holder_name}}</td>
    </tr>
    <tr>
        <th>Certificate No.</th>
        <td style="width: 50%;">{{$invest->nsc->certificate_number}}</td>
    </tr>
    <tr>
        <th>Certificate Amount</th>
        <td style="width: 50%;">{{$invest->nsc->amount}}</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td style="width: 50%;">
            @if(!empty($invest->nsc->date_of_maturity)){{date_format(date_create($invest->nsc->date_of_maturity), $date_format)}}@endif
        </td>
    </tr>
    <tr>
        <th>Issuing Institution</th>
        <td style="width: 50%;">{{$invest->nsc->issuing_institution}}</td>
    </tr>
    <tr>
        <th>Issuing Institution Address</th>
        <td style="width: 50%;">{{$invest->nsc->issuing_institution_address, $invest->nsc->city, $invest->nsc->state, $invest->nsc->pin}}</td>
    </tr>


    <tr>
        <th>Nominee Updated</th>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>



    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='nps')
<table style="width: 100%;">
    <tr>
        <th>Name of the Account holder</th>
        <td style="width: 50%;">{{$invest->nps->holder_name}}</td>
    </tr>
    <tr>
        <th>Permanent Retirement Account No.(PRAN)</th>
        <td style="width: 50%;">{{$invest->nps->permanent_retirement_account_number}}</td>
    </tr>
    <tr>
        <th>Pension Fund Manager</th>
        <td style="width: 50%;">{{$invest->nps->pension_fund_manager}}</td>
    </tr>
    <tr>
        <th>Accumulated Balance</th>
        <td style="width: 50%;">{{$invest->nps->accumulated_balance}}</td>
    </tr>
    <tr>
        <th>As On Date</th>
        <td style="width: 50%;">@if(!empty($invest->nps->as_on_date)){{date_format(date_create($invest->nps->as_on_date), $date_format)}}@endif</td>
    </tr>


    <tr>
        <th>Nominee Updated</th>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>



    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='pf')
<table style="width: 100%;">
    <tr>
        <th>Type of PF</th>
        <td style="width: 50%;">{{$invest->pf->pf_type}}</td>
    </tr>
    <tr>
        <th>Name of Account Holder</th>
        <td style="width: 50%;">{{$invest->pf->holder_name}}</td>
    </tr>
    <tr>
        <th>PF Membership No.</th>
        <td style="width: 50%;">{{$invest->pf->pf_membership_number}}</td>
    </tr>
    <tr>
        <th>Date of Commencement of PF Membership</th>
        <td style="width: 50%;">@if(!empty($invest->pf->date_of_commencement_of_pf_membership)){{date_format(date_create($invest->pf->date_of_commencement_of_pf_membership), $date_format)}}@endif </td>
    </tr>
    <tr>
        <th>EPS Membership No.</th>
        <td style="width: 50%;">{{$invest->pf->eps_membership_number}}</td>
    </tr>
    <tr>
        <th>Universal Account No.</th>
        <td style="width: 50%;">{{$invest->pf->universal_account_number}}</td>
    </tr>
    <tr>
        <th>Accumulated Balance</th>
        <td style="width: 50%;">{{$invest->pf->accumulated_balance}}</td>
    </tr>
    <tr>
        <th>As On Date</th>
        <td style="width: 50%;"> @if(!empty($invest->pf->as_on_date)){{date_format(date_create($invest->pf->as_on_date), $date_format)}}@endif</td>
    </tr>

    <tr>
        <th>Nominee Updated</th>
        <td style="width: 50%;">{{getNomineesString($invest->nominees, 'name')}}</td>
    </tr>



    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@elseif($key=='other')
<table class="table table-bordered table-responsive" >
    <tr>
        <th>Type of Investment</th>
        <td style="width: 50%;">{{$invest->other->type_of_investment}}</td>
    </tr>
    <tr>
        <th>Investor Name</th>
        <td style="width: 50%;">{{$invest->other->investor_name}}</td>
    </tr>
    <tr>
        <th>Document No.</th>
        <td style="width: 50%;">{{$invest->other->document_number}}</td>
    </tr>
    <tr>
        <th>Investment Amount</th>
        <td style="width: 50%;">{{$invest->other->amount}}</td>
    </tr>
    <tr>
        <th>Date of Maturity</th>
        <td style="width: 50%;">@if(!empty($invest->other->date_of_maturity)){{date_format(date_create($invest->other->date_of_maturity), $date_format)}}@endif</td>
    </tr>

    @foreach($invest->documents as $doc)
    <tr>
        <th>File Title</th>
        <td style="width: 50%;">@php $path =   explode(DIRECTORY_SEPARATOR, $doc->media->file_path) @endphp {{$path[1]}}</td>
    </tr>


    @endforeach
    <tr>
        <th>Notes</th>
        <td style="width: 50%;">{{$invest->notes}}</td>
    </tr>

</table>
@endif
@endforeach

@endif
@endforeach
@endif

<div></div>
@if (count($documents))

<table style="width: 100%;">
    <tr><th colspan="3" style="width: 100%; text-align: center; background-color:#F3F3F3; height: 30px;">DOCUMENTS</th></tr>
    <tr>
        <th style="width: 12%;">S. No.</th>
        <th style="width: 34%;">Type</th>
        <th style="width: 54%;">Title</th>

    </tr>
    @php
    $index=0;
    @endphp
    @foreach ($documents as $document)

    <tr>
        <td style="width: 12%;"><div >{{ $index+=1 }}</div></td>
        <td style="width: 34%;">{{ isset($documentTypes[$document->type]) ? $documentTypes[$document->type] : $investmentsDocType[$document->type] }}
        </td>
        <td style="width: 54%;">@php $path =   explode(DIRECTORY_SEPARATOR, $document->media->file_path) @endphp {{$path[1]}}</td>

    </tr>
    @endforeach

</table>

@endif

    <!--------------documents----------------->

    <p style="margin-top: 50px; text-align: center">*****</p>