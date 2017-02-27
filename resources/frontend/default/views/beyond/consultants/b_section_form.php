
<form method="POST" class="form-horizontal" @submit.prevent="saveBSection">
    <table border="1" class="table table-bordered table-responsive">
        <tbody>
        <tr>
            <td>
                <div class="text-center"><h4 class=" text-center form-heading-top">Details</h4></div>
                <div v-if="errors">
                    <div v-for="(error,index) in errors">
                        <p v-if="error"> @{{ error[0] }}</p>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="form-group margin-top">
                    <label class="control-label col-md-3">Service Provider Type:</label>
                    <div class="col-md-9">
                        <select class="form-control" v-model="obj.service_provider">
                            <option value="">Select Service Provider Type</option>
                            <option value="consultant">Consultants</option>
                            <option value="professional">Professionals</option>
                            <option value="advisor">Advisors</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Name:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.name" name="Name" placeholder="Name:" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Designation:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.designation" name="Designation" placeholder="Designation:" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3">Regulatory Membership No/Code:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.regulatory_membership_number" name="Regulatory Membership No/Code" placeholder="Regulatory Membership No/Code:" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Firm/Organisation Name:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.organisation_name" name="Firm/Organisation Name" placeholder="Firm/Organisation Name:" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Office Address:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.office_address" name="Office Address" placeholder="Office Address:" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Mobile Phone No:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.mobile" name="Mobile Phone No" placeholder="Mobile Phone No:" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Fixed Landline No:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.landline" name="Fixed Landline No" placeholder="Fixed Landline No:" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Official Mail ID:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.office_email" name="Official Mail ID" placeholder="Official Mail ID:" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3">Personal Mail ID:</label>
                    <div class="col-md-9">
                        <input type="text" v-model="obj.personal_email" name="Personal Mail ID" placeholder="Personal Mail ID:" class="form-control">
                    </div>
                </div>
            </td>
        <tr>
            <td>

                <div class=" col-md-offset-3 col-md-3">
                    <div class="form-group margin-top">
                        <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                    </div></div>
            </td></tr>
        </tbody>
    </table>

</form>
