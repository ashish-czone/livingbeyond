
<div class="col-md-9" id="finclosure">

    <div v-if="errors">
        <div v-for="(error,index) in errors">
            <p v-if="error"> {{ error[0] }}</p>
        </div>
    </div>

    <form method="POST" class="form-horizontal" @submit.prevent="saveFinclosure">
        <div class="col-md-12">
            <h3 class="heading">HOLDING ACCOUNTS</h3>
        </div>
        <div class="text-center col-md-3">
            <h4 class=" text-center form-heading-top">
                <input v-model="selected_account_type" type="radio" value="bank_account">&nbsp;Bank Accounts
</h4>
        </div>

        <div class="text-center col-md-3">
            <h4 class="form-heading-top">
                <input v-model="selected_account_type" type="radio" value="demat_account">&nbsp;DEMAT Account
</h4>
        </div>

        <div class="text-center col-md-3">
            <h4 class="form-heading-top">
                <input v-model="selected_account_type" type="radio" value="mutual_fund">&nbsp;Online Mutual Fund Investment Accounts
</h4>
        </div>

        <div class="text-center col-md-3">
            <h4 class="form-heading-top">
                <input v-model="selected_account_type" type="radio" value="locker">&nbsp;LOCKERS/VAULTS
</h4>
        </div>

        <?php echo view('beyond.finclosure.bank_accounts') ?>
        <?php echo view('beyond.finclosure.demat_accounts') ?>
        <?php echo view('beyond.finclosure.mutual_funds') ?>
        <?php echo view('beyond.finclosure.lockers') ?>

<div class="col-md-3">
    <div class="form-group">
        <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
    </div>
</div>
</form>

</div>