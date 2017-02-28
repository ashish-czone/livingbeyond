@extends('theme.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>
            <div class="col-md-9">
                <form method="POST" class="form-horizontal" @submit.prevent="">
                    <div class="row">
                        <div class="col-md-12"> <h3 class="heading">C-Third</h3>
                        </div>
                    </div>

                    <?php echo view('beyond.financialPortfolio.fixed_deposit'); ?>

                    <?php echo view('beyond.financialPortfolio.corporate_deposit'); ?>

                    <?php echo view('beyond.financialPortfolio.bonds_debentures'); ?>

                    <?php echo view('beyond.financialPortfolio.recurring_deposit'); ?>

                    <?php echo view('beyond.financialPortfolio.equity_shares_listed'); ?>

                    <?php echo view('beyond.financialPortfolio.equity_shares_unlisted'); ?>

                    <?php echo view('beyond.financialPortfolio.mutual_funds'); ?>

                    <?php echo view('beyond.financialPortfolio.credit_cards'); ?>

                    <?php echo view('beyond.financialPortfolio.loans_given'); ?>

                    <?php echo view('beyond.financialPortfolio.loans_taken'); ?>

                    <?php echo view('beyond.financialPortfolio.insurance_products'); ?>

                    <?php echo view('beyond.financialPortfolio.nsc'); ?>

                    <?php echo view('beyond.financialPortfolio.pf'); ?>

                    <?php echo view('beyond.financialPortfolio.nps'); ?>

                    <?php echo view('beyond.financialPortfolio.others'); ?>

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

    //# sourceURL=userpage.js
</script>

@stop
<!-----DOCUMENT END------>