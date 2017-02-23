@extends('frontend.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('users.side_menu');
            //--
            ?>
            <div class="col-md-9">
                <form method="POST" class="form-horizontal" @submit.prevent="saveObject">
                    <fieldset>
                        <div class="row">
                            <div class="col-md-12"> <h3 class="heading">C-Third</h3>
                            </div>
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Fixed Deposits:</h4>
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="bank">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="bank">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificate">Certificate/Deposit No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="certificate" placeholder="Certificate/Deposit No:" class="form-control" id="certificate">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="depositeholder">Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="depositeholder" placeholder="Name of Deposit Holder" class="form-control" id="depositeholder">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="date">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" name="date" placeholder="Date of Maturity:" class="form-control" id="date">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nomineeupdate">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="amount">Amount:</label>
                                <div class="col-md-9">
                                    <input type="text" name="amount" placeholder="Amount:" class="form-control" id="amount">
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="nameofthebank">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="nameofthebank">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Corporate Deposits:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="mode">
                                    Mode:
                                </label>
                                <div class="col-md-9">
                                    <select class="form-control" id="mode">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofthecorporate">Name of the Corporate:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameofthecorporate" id="nameofthecorporate" placeholder="Name of the Corporate:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificatedeposit">
                                    Certificate/Deposit No:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="certificatedeposit"  id="certificatedeposit">
                                        </div>
                                        <input type="text" name="certificatedeposit" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificateamount">
                                    Certificate Amount:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="certificateamount" id="certificateamount">
                                        </div>
                                        <input type="text" name="certificateamount" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofdepositholder"> Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="'nameofdepositholder" id="nameofdepositholder" placeholder="Name of Deposit Holder:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofbooking">Date of Booking:</label>
                                <div class="col-md-9">
                                    <input type="text" id="dateofbooking" placeholder="Date of Booking:" name="dateofbooking" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" id="dateofmaturity" name="dateofmaturity" placeholder="Date of Maturity:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nomineeupdate">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Bonds/Debentures:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="mode">
                                    Mode:
                                </label>
                                <div class="col-md-9">
                                    <select class="form-control" id="mode">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofthecorporate">Name of the Corporate:</label>
                                <div class="col-md-9">
                                    <input type="text" id="nameofthecorporate" placeholder="Name of the Corporate:" class="form-control" name="nameofthecorporate">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificatedeposit">
                                    Certificate/Deposit No:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="certificatedeposit" value="certificatedeposit" id="Certificate/Deposit No">
                                        </div>
                                        <input type="text" name="certificatedeposit" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificateamount">
                                    Certificate Amount:
                                </label>
                                <div class="col-md-9">
                                    <div class="form-group multiple-form-group input-group">
                                        <div class="input-group-btn input-group-select">
                                            <input type="hidden" class="input-group-select-val" name="certificateamount"  id="certificateamount">
                                        </div>
                                        <input type="text" name="certificateamount" class="form-control">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success btn-add">+</button>
                        </span>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofdepositholder"> Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameofdepositholder" id="nameofdepositholder" placeholder="Name of Deposit Holder:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofbooking">Date of Booking:</label>
                                <div class="col-md-9">
                                    <input type="text" id="dateofbooking" placeholder="Date of Booking:" name="dateofbooking" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" id="dateofmaturity" name="dateofmaturity" placeholder="Date of Maturity:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Recurring Deposits:</h4>
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="nameofthebank">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="nameofthebank">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificatedepositno">Certificate/Deposit No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="certificatedepositno" id="certificatedepositno" placeholder="Certificate/Deposit No:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofdepositholder">Name of Deposit Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameofdepositholder" id="nameofdepositholder" placeholder="Name of Deposit Holder" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" name="dateofmaturity" id="dateofmaturity" placeholder="Date of Maturity:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nomineeupdate">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="amount">Amount:</label>
                                <div class="col-md-9">
                                    <input type="text" name="amount" id="amount" placeholder="Amount:" class="form-control">
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="nameofthebank">Name of the Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="nameofthebank">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Equity Shares – Listed:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameoftheshare">Name of the Share:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameoftheshare" placeholder="Name of the Share:" class="form-control" id="nameoftheshare">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="noofsharesheld">No of Shares held:</label>
                                <div class="col-md-9">
                                    <input type="text" name="noofsharesheld" placeholder="No of Shares held:" class="form-control" id="noofsharesheld">
                                </div>
                            </div>

                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="dematno">Demat A/c No:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="dematno">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Equity Shares – Privately held in Unlisted Companies</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofthecompany">Name of the Company:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameofthecompany" placeholder="Name of the Company:" class="form-control" id="nameofthecompany">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="corporateidentificationno">Corporate Identification No(CIN):</label>
                                <div class="col-md-9">
                                    <input type="text" name="corporateidentificationno" placeholder="Corporate Identification No(CIN)" class="form-control" id="corporateidentificationno">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="noofsharesheld">No of Shares Held:</label>
                                <div class="col-md-9">
                                    <input type="text" name="noofsharesheld" placeholder="No of Shares Held:" class="form-control" id="noofsharesheld">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="noofsharesheld">Share Certificate Nos:</label>
                                <div class="col-md-9">
                                    <input type="text" name="noofsharesheld" placeholder="Share Certificate Nos:" class="form-control" id="noofsharesheld">
                                </div>
                            </div>

                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="dematno">Stored At/With:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="dematno">
                                        <option>Select Service Provider Type:</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Mutual Funds</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameoffundhouse">Name of Fund House:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameoffundhouse" placeholder="Name of Fund House:" class="form-control" id="nameoffundhouse">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofthescheme">Name of the Scheme:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameofthescheme" placeholder="Name of the Scheme:" class="form-control" id="nameofthescheme">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="noofunitsheld">No of Units Held:</label>
                                <div class="col-md-9">
                                    <input type="text" name="noofunitsheld" placeholder="No of Units Held:" class="form-control" id="noofunitsheld">
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="nameofissuerbank">Name of Issuer Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="nameofissuerbank">
                                        <option>Select Online/Demat/Physical</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nomineeupdated">Nominee Updated</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Credit Cards:</h4>
                                </div>
                            </div>
                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="nameofissuerbank">Name of Issuer Bank:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="nameofissuerbank">
                                        <option>Select Online/Demat/Physical</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="creditcardno">Credit Card No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="creditcardno" placeholder="Credit Card No:" class="form-control" id="creditcardno">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="creditcardtype">Credit Card Type:</label>
                                <div class="col-md-9">
                                    <input type="text" name="creditcardtype" placeholder="Credit Card Type:" class="form-control" id="creditcardtype">
                                </div>
                            </div>

                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Loans Given:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="borrowername">Borrower Name:</label>
                                <div class="col-md-9">
                                    <input type="text" name="borrowername" placeholder="Borrower Name:" class="form-control" id="borrowername">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="amountdue">Amount Due:</label>
                                <div class="col-md-9">
                                    <input type="text" name="amountdue" placeholder="Amount Due:" class="form-control" id="amountdue">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofgivingloan">Date of Giving Loan:</label>
                                <div class="col-md-9">
                                    <input type="text" name="dateofgivingloan" placeholder="Date of Giving Loan:" class="form-control" id="dateofgivingloan">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="rateofinterest">Rate of Interest ...... p.a./p.m.</label>
                                <div class="col-md-9">
                                    <input type="text" name="rateofinterest" placeholder="Rate of Interest ...... p.a./p.m" class="form-control" id="rateofinterest">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="interestcalculationmethod">Interest Calculation Method:</label>
                                <div class="col-md-9">
                                    <input type="text" name="interestcalculationmethod" placeholder="Interest Calculation Method:" class="form-control" id="interestcalculationmethod">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="witness">Witness:</label>
                                <div class="col-md-9">
                                    <input type="text" name="witness" placeholder="Witness:" class="form-control" id="witness">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Loans	Taken:</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameoflender">Name of Lender</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameoflender" placeholder="Name of Lender:" class="form-control" id="nameoflender">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="amountdue">Date of Loan Start:</label>
                                <div class="col-md-9">
                                    <input type="text" name="amountdue" placeholder="Date of Loan Start:" class="form-control" id="amountdue">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="rateofinterest">Rate of Interest:</label>
                                <div class="col-md-9">
                                    <input type="text" name="rateofinterest" placeholder="Rate of Interest:" class="form-control" id="rateofinterest">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="interestcalculationmethod">Interest Calculation Method:</label>
                                <div class="col-md-9">
                                    <input type="text" name="interestcalculationmethod" placeholder="Interest Calculation Method:" class="form-control" id="interestcalculationmethod">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="witness">Witness:</label>
                                <div class="col-md-9">
                                    <input type="text" name="witness" placeholder="Witness:" class="form-control" id="witness">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class=" text-center form-heading-top">Insurance	Products</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameoftheinsuranceco">Name of the Insurance Co:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameoftheinsuranceco" placeholder="Name of the Insurance Co:" class="form-control" id="nameoftheinsuranceco">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameoftheinsured">Name of the Insured:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameoftheinsured" placeholder="Name of the Insured:" class="form-control" id="nameoftheinsured">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="policytype">Policy Type:</label>
                                <div class="col-md-9">
                                    <input type="text" name="policytype" placeholder="Policy Type:" class="form-control" id="policytype">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="policyno">Policy No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="policyno" placeholder="Policy No:" class="form-control" id="policyno">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="policycommencementdate">Policy Commencement Date:</label>
                                <div class="col-md-9">
                                    <input type="text" name="policycommencementdate" placeholder="Policy Commencement Date:" class="form-control" id="policycommencementdate">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="sumassured">Sum Assured:</label>
                                <div class="col-md-9">
                                    <input type="text" name="sumassured" placeholder="Sum Assured:" class="form-control" id="sumassured">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="issuingbranchaddress">Issuing Branch Address:</label>
                                <div class="col-md-9">
                                    <input type="text" name="issuingbranchaddress" placeholder="Issuing Branch Address:" class="form-control" id="issuingbranchaddress">
                                </div>
                            </div>

                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="serviceproviderpersonnel">Service Provider Personnel:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="serviceproviderpersonnel">
                                        <option>Select Service Provider Personnel</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="nominee">Nominee:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nominee" placeholder="Nominee:" class="form-control" id="nominee">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="mode">Mode:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="mode">
                                        <option>Select Online/Demat/Physical</option>
                                        <option>Savings</option>
                                        <option>Current</option>
                                        <option>Overdraft</option>
                                        <option>Cash Credit</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </fieldset>
                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class="text-center form-heading-top">National Savings Certificates (NSC’s)</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameoftheholder">Name of the Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameoftheholder" placeholder="Name of the Holder:" class="form-control" id="nameoftheholder">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificateno">Certificate No.:</label>
                                <div class="col-md-9">
                                    <input type="text" name="certificateno" placeholder="Certificate No.:" class="form-control" id="certificateno">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="certificateamount">Certificate Amount:</label>
                                <div class="col-md-9">
                                    <input type="text" name="certificateamount" placeholder="Certificate Amount:" class="form-control" id="certificateamount">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity:</label>
                                <div class="col-md-9">
                                    <input type="text" name="dateofmaturity" placeholder="Date of Maturity:" class="form-control" id="dateofmaturity">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="issuinginstitution">Issuing Institution:</label>
                                <div class="col-md-9">
                                    <input type="text" name="issuinginstitution" placeholder="Issuing Institution:" class="form-control" id="issuinginstitution">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="sumassured">Issuing Institution Address:</label>
                                <div class="col-md-9">
                                    <input type="text" name="sumassured" placeholder="Issuing Institution Address:" class="form-control" id="sumassured">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="nominee Updated">Nominee Updated:</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>


                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class="text-center form-heading-top">Provident Fund:</h4>
                                </div>
                            </div>

                            <div class="form-group margin-top">
                                <label class="control-label col-md-3" for="typeofpf">Type of PF:</label>
                                <div class="col-md-9">
                                    <select class="form-control" id="typeofpf">
                                        <option>Select Type of PF</option>
                                        <option>EPF</option>
                                        <option>PPF</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="nameofaccountholder">Name of Account Holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="nameofaccountholder" placeholder="Name of Account Holder:" class="form-control" id="nameofaccountholder">
                                </div>
                            </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="pfmembershipno">PF Membership No:</label>
                            <div class="col-md-9">
                                <input type="text" name="pfmembershipno" placeholder="Name of Account Holder:" class="form-control" id="pfmembershipno">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="nameofaccountholder">PF Membership No:</label>
                            <div class="col-md-9">
                                <input type="text" name="nameofaccountholder" placeholder="Name of Account Holder:" class="form-control" id="nameofaccountholder">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="dateofcommencement">Date of Commencement of PF Membership:</label>
                            <div class="col-md-9">
                                <input type="text" name="dateofcommencement" placeholder="Date of Commencement of PF Membership:" class="form-control" id="dateofcommencement">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="epsmembershipno">EPS Membership No:</label>
                            <div class="col-md-9">
                                <input type="text" name="epsmembershipno" placeholder="EPS Membership No:" class="form-control" id="epsmembershipno">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="universalaccountno">Universal Account No:</label>
                            <div class="col-md-9">
                                <input type="text" name="universalaccountno" placeholder="Universal Account No:" class="form-control" id="universalaccountno">
                            </div>
                        </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="Nominee Updated">Nominee Updated:</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>


                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class="text-center form-heading-top">National Pension Scheme(NPS):</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="accountholder">Name	of the Account holder:</label>
                                <div class="col-md-9">
                                    <input type="text" name="accountholder" placeholder="Nameof Account Holder:" class="form-control" id="accountholder">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="permanentretirement">Permanent Retirement Account No(PRAN):</label>
                                <div class="col-md-9">
                                    <input type="text" name="permanent" placeholder="Name of Account Holder:" class="form-control" id="permanentretirement">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="pfmembershipno">PF Membership No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="pfmembershipno" placeholder="Name of Account Holder:" class="form-control" id="pfmembershipno">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="pensionfundmanager">Pension Fund Manager:</label>
                                <div class="col-md-9">
                                    <input type="text" name="pensionfundmanager" placeholder="Pension Fund Manager:" class="form-control" id="pensionfundmanager">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="Nominee Updated">Nominee Updated:</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>


                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class="text-center form-heading-top">Others</h4>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="typeofinvestment">Type of Investment:</label>
                                <div class="col-md-9">
                                    <input type="text" name="typeofinvestment" placeholder="Nameof Account Holder:" class="form-control" id="typeofinvestment">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="investorname">Investor Name:</label>
                                <div class="col-md-9">
                                    <input type="text" name="investorname" placeholder="Investor Name:" class="form-control" id="investorname">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="documentno">Document No:</label>
                                <div class="col-md-9">
                                    <input type="text" name="documentno" placeholder="Document No:" class="form-control" id="documentno">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="investmentamount">Investment Amount:</label>
                                <div class="col-md-9">
                                    <input type="text" name="investmentamount" placeholder="Investment Amount:" class="form-control" id="investmentamount">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofmaturity">Date of Maturity, if any:</label>
                                <div class="col-md-9">
                                    <input type="text" name="dateofmaturity" placeholder="Date of Maturity, if any:" class="form-control" id="dateofmaturity">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="Nominee Updated">Nominee Updated:</label>
                                <div class="col-md-9">
                                    <label class="checkbox-inline" for="yes"><input type="checkbox" id="yes"> YES</label>
                                    <label class="checkbox-inline" for="no"><input type="checkbox" id="no"> NO</label>
                                </div>
                            </div>


                        </div>
                    </fieldset>

                    <div class=" col-md-offset-3 col-md-3">
                        <div class="form-group margin-top">
                            <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                        </div></div>

                </form>
            </div>

        </div>
    </div>
</section>

@stop
@section('script')

<script>
    var app = new Vue({
        el:"#user-details-grid",
        data: {
            user: {!! $user !!},
    children: {!! $user->children !!},
    confidants: {!! $user->confidants !!},
    confidant: {name:'',email:'',address:'',phone:'',notify_confidant:'no'},
    errors: {child:false,confidant:false,father:'',mother:'',spouse:'',deliver_info_post_death:'',revist_interval:''},
    saveUrl: '{!! route("user.store") !!}',
        deleteUrl: '{!! route("user.delete") !!}',
        addChild: '',

    },
    methods: {
        add_child: function(){
            this.errors.child = false;
            if(this.addChild)
            {
                var child = {user_id: {!! $user->id !!},child: this.addChild}
        this.children.push(child);
        this.addChild = '';
        return 0;
    }
    this.errors.child = true;
    }, // end of add child

    add_confidant: function(){
        this.confidants.push(this.confidant);

    }, // end of add confidant method

    saveObject: function(){
        this.user.confidants = this.confidants;
        this.user.children = this.children;

        if(!this.user.confidants.length)
        {
            // atleast one confidant is required
            return false;
        }

        this.$http.post(this.saveUrl, this.user).then(function(response){
            // SUCCESS
            console.log("success= ", response);

            if(response.body.success==1)
            {
                this.user = response.body.user;
                this.confidants = response.body.user.confidants;
                this.children = response.body.user.children;
                this.clearAll();
            }

        }, function(response){
            // FAILUARE
            console.log("failed= ", response);
            this.errors = response.body;

        });
    }, // end of saveObject

    removeChild: function(id, index){
        //console.log(id, '-----', index);
        var data = {id: id, user_id: {!! $user->id !!}, delete: 'child'}
    this.$http.post(this.deleteUrl, data).then(function(response){
        console.log(response);
        if(response.body.success == 1)
        {
            this.children.splice(index, 1);
        }
    }, function(response){
        console.log("Error: ", response);
    });

    }, //end of removeChild

    removeConfidant: function(id, index){

        //console.log(id, '-----', index);
        var data = {id: id, user_id: {!! $user->id !!}, delete: 'confidant'}
    this.$http.post(this.deleteUrl, data).then(function(response){
        console.log(response);
        if(response.body.success == 1)
        {
            this.confidants.splice(index, 1);
        }
    }, function(response){
        console.log("Error: ", response);
    });

    }, // removeConfidant

    clearAll: function(){
        this.confidant.name = ''
        this.confidant.email = ''
        this.confidant.address = ''
        this.confidant.phone = ''
        this.confidant.notify_confidant = 'no'
        this.addChild = ''
        this.errors = {child: false,confidant: false,father: '',mother: '',spouse: '',deliver_info_post_death: '',revist_interval: ''}

    } // end of clearAll

    }// end of methods of vue instance
    });
    //# sourceURL=userpage.js
</script>

@stop
<!-----DOCUMENT END------>