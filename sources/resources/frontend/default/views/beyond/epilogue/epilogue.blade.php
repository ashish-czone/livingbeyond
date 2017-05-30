@extends('theme.layouts.default')
@section('content')
<style>
    header, footer, .copyright{
        display: none;
    }
</style>
<?php

$date_format    =   'd/m/Y';

function findNReturn($findIn,$key,$val,$need_val1='', $need_val2='')
{
    if(!empty($findIn))
    {
        foreach($findIn as $find)
        {
            if($find[$key]==$val)
            {
                return $need_val2!=''?$find[$need_val1].' - '.$find[$need_val2]:$find[$need_val1] ;
            }
        }
    }

    return '';
}

function getNomineesString($nominees, $key)
{
    $str='';
    if(!empty($nominees))
    {
        foreach($nominees as $index =>  $nominee)
        {
            $str.= $index==(count($nominees)-1)?$nominee[$key]:$nominee[$key].', ';
        }
    }
    return $str;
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

?>

@include('beyond.epilogue.the_epilogue_cover')

@include('beyond.epilogue.epilogue_table_of_content')

@include('beyond.epilogue.epilogue_my_profile');

@php

$index=0;

@endphp

@stop