<fieldset>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="control-label col-md-3" for="borrowername">Borrower Name:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.loan_given.borrower_name" placeholder="Borrower Name:" class="form-control" id="borrowername" required>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="amountdue">Amount Due:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.loan_given.amount_due" placeholder="Amount Due:" class="form-control" id="amountdue">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="dateofgivingloan">Date of Giving Loan:</label>
                <div class="col-md-9">
                    <input type="date" v-model="model.loan_given.date_of_giving_loan" placeholder="Date of Giving Loan:" class="form-control datepicker" id="dateofgivingloan">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="witness">Rate of interest(%):</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.loan_given.rate_of_interest"  class="form-control" id="witness" placeholder="Rate of intrest:">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="rateofinterest">Rate of Interest:</label>
                <div class="col-md-9">
                    <label for="pa" class="radio-inline">
                    <input type="radio" v-model="model.loan_given.rate_pa_pm" value="pa" id="pa">
                        PA(per annum)
                    </label>
                    <label for="pm" class="radio-inline">
                    <input type="radio" v-model="model.loan_given.rate_pa_pm" value="pm" id="pm">
                        PM(per month)
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="interestcalculationmethod">Interest Calculation Method:</label>
                <div class="col-md-9">
                    <label for="simple" class="radio-inline">
                    <input type="radio" v-model="model.loan_given.interest_calculation_method" value="simple" id="simple">
                        Simple
                    </label>
                    <label for="compound" class="radio-inline">
                    <input type="radio" v-model="model.loan_given.interest_calculation_method" value="compounded"  id="compound">
                        Compounded
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-3" for="witness">Witness:</label>
                <div class="col-md-9">
                    <input type="text" v-model="model.loan_given.witness" placeholder="Witness:" class="form-control" id="witness">
                    <p>comma separated (,) names of loan witness in case of more than one</p>
                </div>
            </div>

            <!-----------   FILES   ----------->
            <div class="form-group">
                <label class="control-label col-md-3">Attachments:</label>
                <div class="col-md-9">
                    <div class="input-group">

                        <input ref="fileInput" type="file" multiple />
                    </div>
                </div>
            </div>
            <!-----------   FILES   ----------->
        </div>
    </div>
</fieldset>