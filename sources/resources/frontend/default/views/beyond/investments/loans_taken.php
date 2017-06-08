<fieldset>
    <div class="row">
        <div class="col-md-12 nopadding">
        <div class="form-group">
            <label class="control-label col-md-3" for="borrowername">Lender Name</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.lender_name" placeholder="Lender Name" class="form-control" id="borrowername">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="amountdue">Amount Due</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.amount_due" placeholder="Amount Due" class="form-control" id="amountdue">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="dateofgivingloan">Loan Start Date</label>
            <div class="col-md-9">
                <!--<input type="date" v-model="model.loan_taken.date_of_loan_start" class="form-control">-->
                <datepicker input-class="form-control" placeholder="Select Date" format="dd/MM/yyyy" v-model="model.loan_taken.date_of_loan_start"></datepicker>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="rate-of-intrest">Rate of interest(%)</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.rate_of_interest"  class="form-control" id="rate-of-intrest" placeholder="%">
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="rateofinterest">Rate of Interest</label>
            <div class="col-md-9">
                <label for="pa" class="radio-inline">
                <input type="radio" v-model="model.loan_taken.rate_pa_pm" value="pa" id="pa">
                    PA(per annum)
                </label>
                <label for="pm" class="radio-inline">
                <input type="radio" v-model="model.loan_taken.rate_pa_pm" value="pm" id="pm">
                    PM(per month)
                </label>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="interestcalculationmethod">Interest Calculation</label>
            <div class="col-md-9">
                <label for="simple" class="radio-inline">
                <input type="radio" v-model="model.loan_taken.interest_calculation_method" value="simple" id="simple">
                    Simple
                </label>
                <label for="compound" class="radio-inline">
                <input type="radio" v-model="model.loan_taken.interest_calculation_method" value="compounded"  id="compound">
                    Compounded
                </label>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="witness">Witness</label>
            <div class="col-md-9">
                <input type="text" v-model="model.loan_taken.witness" placeholder="Witness" class="form-control" id="witness">
                <p>comma separated (,) names of loan witness in case of more than one</p>
            </div>
        </div>

        </div>
    </div>
</fieldset>