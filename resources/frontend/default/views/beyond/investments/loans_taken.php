<fieldset>
    <div class="row">
        <div class="form-group">
            <label class="control-label col-md-3" for="borrowername">Lender Name:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.lender_name" placeholder="Borrower Name:" class="form-control" id="borrowername" required>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="amountdue">Amount Due:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.amount_due" placeholder="Amount Due:" class="form-control" id="amountdue">
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-3" for="dateofgivingloan">Date of Giving Loan:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.date_of_loan_start" placeholder="Date of Loan Start:" class="form-control" id="dateofgivingloan">
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-3" for="witness">Rate of intrest</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.rate_of_interest"  class="form-control" id="witness">%
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-3" for="rateofinterest">Rate of Interest ...... p.a./p.m.</label>
            <div class="col-md-9">
                <input type="radio" v-model="model.loan_taken.rate_pa_pm" value="pa" id="pa"><label for="pa">PA(per annum)</label>
                <input type="radio" v-model="model.loan_taken.rate_pa_pm" value="pm" id="pa"><label for="pm">PM(per month)</label>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="interestcalculationmethod">Interest Calculation Method:</label>
            <div class="col-md-9">
                <input type="radio" v-model="model.loan_taken.interest_calculation_method" value="simple" id="simple"><label for="simple">Simple</label>
                <input type="radio" v-model="model.loan_taken.interest_calculation_method" value="compounded"  id="compound"><label for="compound">Compounded</label>
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-3" for="witness">Witness:</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.witness" placeholder="Witness:" class="form-control" id="witness">
                <p>comma separated (,) names of loan witness in case of more than one</p>
            </div>
        </div>
    </div>
</fieldset>