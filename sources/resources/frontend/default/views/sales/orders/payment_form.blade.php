@extends('theme.layouts.inner_layout')
@section('content')
<section id="login">
        <div class="container">

                <div class="row" id="subscription-grid">
                        <?php
                        //-- including common side menu
                        echo view('core.users.side_menu');
                        //--
                        ?>
                    <div class="col-md-9">
                        @if (count($errors) > 0)
                        <div class="validation-errors alert alert-danger" role="alert" transition="fade">
                            <button type="button" class="close" @click="remove()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                                @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                                @endforeach
                        </div>
                        @endif
                        <div class="holding-account">
                            <div class="col-md-10">
                                <h4 class="text-center">Payment</h4>
                            </div>
                        </div>
{{--do not use Form::open because we don't want the hidden token field --}}

                    <form class="form-horizontal"  method="post" action="{{route('payment.postForm')}}" name="frmTransaction" id="frmTransaction" >
                        <table class="table table-bordered table-responsive document">
                            <tr>
                                <th colspan="2">Transaction Details</th>
                            </tr>
                            <tr style="display: none">
                                <td class="fieldName"><span class="error"></span> Channel</td>
                                <td align="left"><!--<select name="channel" >
                                        <option value="10">Standard</option>
                                    </select>-->
                                <input type="hidden" name="channel" value="10">
                                </td>
                            </tr>

                            <tr style="display: none">
                                <td class="fieldName" width="50%"><span class="error"></span> Account Id</td>
                                <td  align="left" width="50%"> <!--<input name="account_id" type="text" value=""/><br><span><font color="red"> Please Enter your Account ID provided.</font></span> -->
                                    <input type="hidden" name="account_id" value="24723">

                                </td>
                            </tr>
                            <tr style="display:none">
                                <td class="fieldName" width="50%"><span class="error"></span> Secret Key</td>
                                <td  align="left" width="50%"> <!--<input name="secretkey" type="hidden" value="" size="35"/>--><br><span><font color="red"> Please Enter your Secret Key provided.</font></span></td>
                            </tr>
                            <tr>
                                <td class="fieldName" width="50%"><span class="error"></span> Order No</td>

                                <td  align="left" width="50%">
                                    {{ $order->getOrderId() }}
                                    <input name="reference_no" type="hidden" value="{{ $order->getOrderId() }}" />

                                </td>
                            </tr>
                            <tr>
                                <td class="fieldName" width="50%"><span class="error"></span>Amount</td>
                                <td  align="left" width="50%">
                                    {{$order->getAmount()}}
                                    <input name="amount" type="hidden" value="{{$order->getAmount()}}" />
                                    <input name="currency" type="hidden" value="INR" >
                                </td>
                            </tr>
                            <tr>
                                <td class="fieldName"><span class="error"></span> Description</td>
                                <td align="left">
                                    {{ $order->getDescription() }}
                                    <input name="description" type="hidden" value="{{ $order->getDescription() }}" /></td>
                            </tr>
                            <tr style="display: none;">
                                <td class="fieldName"><span class="error"></span> Return Url</td>
                                <td align="left"><input name="return_url" type="hidden" size="60" value="{{route('payment.response')}}" /></td>
                            </tr>
                            <tr style="display: none">
                                <td class="fieldName"><span class="error"></span> Mode</td>
                                <td align="left"><select name="mode" >
                                        <option value="LIVE" selected>LIVE</option>
                                    </select></td>
                            </tr>
                            <tr>
                                <th colspan="2">Billing Address</th>
                            </tr>

                            <tr>
                                <td class="fieldName"><span class="error"></span> Name</td>
                                <td align="left">
                                    <input required name="name" class="form-control" type="text" value="{{ \Auth::user()->name }}" /></td>
                            </tr>

                            <tr>

                                <td class="fieldName"><span class="error"></span>Address</td>
                                <td align="left">
                                    <textarea class="form-control" required name="address">{{ \Auth::user()->address }}</textarea>            </td>
                            </tr>

                            <tr>
                                <td class="fieldName"><span class="error"></span>City</td>

                                <td align="left">
                                    <input class="form-control" required name="city" type="text" value="{{ \Auth::user()->city }}" />            </td>
                            </tr>

                            <tr>
                                <td class="fieldName">State/Province</td>
                                <td align="left">
                                    <input class="form-control" required name="state" type="text" value="{{ \Auth::user()->state }}" />            </td>
                            </tr>

                            <tr>
                                <td class="fieldName"><span class="error"></span>ZIP/Postal Code</td>
                                <td align="left">
                                    <input class="form-control" required name="postal_code" type="text" value="{{ \Auth::user()->pin }}" />            </td>
                            </tr>

                            <tr>
                                <td class="fieldName"><span class="error"></span>Country</td>
                                <td align="left">

                                    <input class="form-control"  required name="country" type="text" value="IND" /> </td>
                            </tr>

                            <tr>
                                <td class="fieldName"><span class="error"></span>Email</td>
                                <td align="left">
                                    <input class="form-control" required name="email" type="text" value="{{ \Auth::user()->email }}" />            </td>
                            </tr>

                            <tr>

                                <td class="fieldName"><span class="error"></span>Telephone</td>
                                <td align="left"><input class="form-control" required name="phone" type="text" value="{{ \Auth::user()->mobile }}" /></td>
                            </tr>

                            <!--<tr>
                                <th colspan="2">Delivery Address</th>
                            </tr>

                            <tr>

                                <td class="fieldName"> Name</td>
                                <td align="left">
                                    <input name="ship_name" type="text" value="Test Name" /></td>
                            </tr>

                            <tr>
                                <td class="fieldName">Address</td>
                                <td align="left">

                                    <input name="ship_address" type="text" value="Test Address" />            </td>
                            </tr>

                            <tr>
                                <td class="fieldName">City</td>
                                <td align="left">
                                    <input name="ship_city" type="text" value="Mumbai" />            </td>
                            </tr>

                            <tr>
                                <td class="fieldName">State/Province</td>
                                <td align="left">
                                    <input name="ship_state" type="text" value="MH" />            </td>
                            </tr>

                            <tr>
                                <td class="fieldName">ZIP/Postal Code</td>
                                <td align="left">
                                    <input name="ship_postal_code" type="text" value="400069" />            </td>
                            </tr>

                            <tr>
                                <td class="fieldName">Country</td>

                                <td align="left"><input name="ship_country" type="text" value="IND" /></td>
                            </tr>


                            <tr>
                                <td class="fieldName">Telephone</td>
                                <td align="left"><input name="ship_phone" type="text" value="2211112222" /></td>
                            </tr>
-->
                            <tr>

                                <td valign="top" align="center" colspan="2">
                                    <input class="btn btn-default" name="submitted" value="Submit" type="submit" />&nbsp;

                                    <input class="btn btn-default cancle-button" value="Reset" type="reset" />                            </td>
                            </tr>

                        </table>
                    </form>
                        </div>
                </div>
        </section>
</div>

@stop