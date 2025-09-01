<!DOCTYPE html>



<html lang="en">







<head>



    <meta charset="UTF-8">



    <meta name="viewport" content="width=device-width, initial-scale=1.0">



    <meta name="csrf-token" content="{{ csrf_token() }}">



    <title>New Contact</title>



    @include('includes.header_script')



    <link rel="stylesheet" href="{{ asset('css/style.css') }}">



</head>



<body>



    <div class="d-flex min-vh-100">



        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->



            @include('includes.sidebar')



        <!--</div>-->



        <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">



            @include('includes.header')



            <form id="contactForm" action="{{ route('contacts_store') }}" method="POST">



                <div class="sss d-flex flex-grow-1 w-100">



                    <div class="main-content w-100">



                        <div class="container-fluid pt-3">



                            <div class="fixed-top-bar d-flex align-items-center">



                                <span class="text-dark fs -5 fw-medium">Contact Details</span>



                                <div class="divider"></div>



                                <i class="bi bi-house fs-5 text-dark"></i>



                            </div>



                            <div class="custom-wrapper-create-contact">



                                <div class="row">



                                    <div class="col-md-7 mb-3">



                                        <label class="form-label fw-medium">Contact Type</label><br />



                                        <div class="form-check form-check-inline">



                                            <input class="form-check-input" type="radio" name="contactType"

                                                id="customer" value="1" checked />



                                            <label class="form-check-label" for="customer">Customer</label>



                                        </div>



                                        <div class="form-check form-check-inline">



                                            <input class="form-check-input" type="radio" name="contactType"

                                                id="supplier" value="2"  />



                                            <label class="form-check-label" for="supplier">Supplier/Vendor</label>



                                        </div>



                                        <!--<div class="form-check form-check-inline">-->



                                        <!--    <input class="form-check-input" type="radio" name="contactType"-->

                                        <!--        id="transport" value="3" />-->



                                        <!--    <label class="form-check-label" for="transport">Transport</label>-->



                                        <!--</div>-->



                                    </div>







                                    <div class="col-md-4 offset-md-1 mb-3">



                                        <label for="accountGroup" class="form-label fw-medium">Account Groups<span

                                                class="text-danger"></span></label>



                                        <select class="form-select select2-account-group" name="account_group_id" id="account_Group">



                                            <option disabled

                                                {{ old('account_group_id', $contact->account_group_id ?? '') == '' ? 'selected' : '' }}>

                                                Select Account Group</option>



                                            @foreach ($accountGroups as $group)

                                                <option value="{{ $group->id }}"

                                                    {{ old('account_group_id', $contact->account_group_id ?? '') == $group->id ? 'selected' : '' }}>



                                                    {{ $group->title }}



                                                </option>

                                            @endforeach



                                        </select>
                                        <script>
                                            $(document).ready(function() {
                                                $('.select2-account-group').select2();
                                            })
                                        </script>



                                    </div>



                                </div>



                            </div>



                            @csrf



                            <div class="custom-wrapper-create-contact mt-4">



                                <div class="text-blue mb-2">General Details</div>



                                <div class="row g-3 address-row align-items-end">



                                    <div class="col-md-2">



                                        <label class="form-label">Name<span class="text-danger">*</span></label>



                                        <input type="text" class="form-control required" name="first_name"

                                            placeholder="First Name"/>



                                    </div>



                                    <div class="col-md-2 ps-0">



                                        <label class="form-label d-block invisible">Last Name</label>



                                        <input type="text" class="form-control " placeholder="Last Name"

                                            style="margin-top: 6px" name="last_name" />



                                    </div>



                                    <div class="col-md-3">



                                        <label class="form-label">Company Name</label>



                                        <input type="text" class="form-control " name="company_name"

                                            placeholder="Company Name" />



                                    </div>



                                    <div class="col-md-1 ps-0">



                                        <label class="form-label">Code</label>



                                        <input type="text" class="form-control " name="code" placeholder="Code" />



                                    </div>



                                    <div class="col-md-2">



                                        <label class="form-label">Email</label>



                                        <input type="email" class="form-control " name="email" placeholder="Email" />



                                    </div>



                                    <div class="col-md-2">



                                        <label class="form-label">Mobile No.</label>



                                        <div class="d-flex mobile-input-group">



                                            <div class="country-code">+91</div>



                                            <input type="text" class="form-control mobile-input"

                                                name="mobile_no" placeholder="Mobile No." maxlength="10"

                                                pattern="\d{10}" />



                                        </div>



                                    </div>



                                </div>



                                <div class="row g-3 mt-2">



                                    <div class="col-md-4">



                                        <label class="form-label">Pan No.</label>



                                        <input type="text" class="form-control" name="pan_no"

                                            placeholder="Pan No." maxlength="12" />



                                    </div>



                                    <div class="col-md-2">



                                        <label class="form-label">Telephone No.</label>



                                        <input type="text" class="form-control" name="telephone_no"

                                            placeholder="Telephone No."  />



                                    </div>



                                    <div class="col-md-5">



                                        <label class="form-label">Remarks</label>



                                        <input type="text" class="form-control" name="remarks"

                                            placeholder="Remarks"  />



                                    </div>



                                </div>



                                <div class="row g-3 mt-2">



                                    <div class="col-md-4">



                                        <label class="form-label">Payment Mode</label>



                                        <select class="form-select" name="payment_mode">



                                            <option value="" selected hidden disabled>Select Payment Mode</option>



                                            <option value="1">Cash</option>



                                            <option value="2">Online</option>



                                            <option value="3">Cheque</option>



                                        </select>



                                    </div>



                                    <div class="col-md-4">



                                        <label class="form-label">Payment Term</label>



                                        <select class="form-select select2-payment-terms" name="payment_term" >



                                            <option value="" selected hidden disabled>Select Payment Term</option>



                                            @foreach ($paymentTerms as $term)

                                                <option value="{{ $term->id }}">{{ $term->payment_term }}

                                                </option>

                                            @endforeach



                                        </select>











                                    </div>



                                    <div class="col-md-3">



                                        <label class="form-label">Opening Balance</label>



                                        <div class="d-flex">



                                            <input type="text" class="form-control me-1"

                                                name="opening_balance_debit" placeholder="Debit Amount"

                                                value="{{ old('opening_balance_debit') }}" />



                                            <input type="text" class="form-control" name="opening_balance_credit"

                                                placeholder="Credit Amount"/>



                                        </div>



                                    </div>



                                </div>



                                <div id="general-fields">



                                    <div class="row g-3 mt-2">



                                        <div class="col-md-2">



                                            <label class="form-label">Whatsapp No.</label>



                                            <div class="d-flex mobile-input-group">



                                                <div class="country-code">+91</div>



                                                <input type="text" class="form-control mobile-input"

                                                    name="whatsapp_no" placeholder="Whatsapp No." maxlength="10"

                                                    pattern="\d{10}" />



                                            </div>



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label">Date of Birth</label>



                                            <input type="date" class="form-control" name="dob"

                                                placeholder="Date of Birth"  />



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label">Anniversary Date</label>



                                            <input type="date" class="form-control" name="anniversary"

                                                placeholder="Anniversary Date"  />



                                        </div>



                                        <div class="col-md-2" id="membership-col">



                                            <label class="form-label">MemberShip</label>



                                            <select class="form-select" name="membership">



                                                <option selected>Select MemberShip</option>



                                                <option value="1">Gold</option>



                                                <option value="2">Silver</option>



                                                <option value="3">Platinum</option>



                                            </select>



                                        </div>







                                        <!-- 4th column – shows ONLY for Supplier -->



                                        <div class="col-md-6 d-none" id="supplier-inline-type">



                                            <label class="form-label w-100">Type</label>



                                            <div class="d-flex flex-wrap align-items-center gap-3">



                                                <div class="form-check form-check-inline">



                                                    <input class="form-check-input" type="radio" name="supType"

                                                        id="manu" checked>



                                                    <label class="form-check-label"

                                                        for="manu">Manufacturer</label>



                                                </div>



                                                <div class="form-check form-check-inline">



                                                    <input class="form-check-input" type="radio" name="supType"

                                                        id="stock">



                                                    <label class="form-check-label" for="stock">Stockiest</label>



                                                </div>



                                                <div class="form-check form-check-inline">



                                                    <input class="form-check-input" type="radio" name="supType"

                                                        id="trader">



                                                    <label class="form-check-label" for="trader">Trader</label>



                                                </div>



                                                <div class="form-check form-check-inline">



                                                    <input class="form-check-input" type="radio" name="supType"

                                                        id="otherType">



                                                    <label class="form-check-label" for="otherType">Other</label>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                    <div class="row g-2 mt-2" id="type-row">



                                        <div class="col-12 col-md-8">



                                            <div class="d-flex flex-wrap align-items-center">



                                                <label class="form-label me-3 mb-2">Type</label>



                                                <div class="form-check form-check-inline me-3 mb-2">



                                                    <input class="form-check-input" type="radio" name="type"

                                                        id="retailer" value="1" checked />



                                                    <label class="form-check-label" for="retailer">Retailer</label>



                                                </div>



                                                <div class="form-check form-check-inline me-3 mb-2">



                                                    <input class="form-check-input" type="radio" name="type"

                                                        id="wholesaler" value="2" />



                                                    <label class="form-check-label"

                                                        for="wholesaler">Wholesaler</label>



                                                </div>







                                                <div class="form-check form-check-inline me-3 mb-2">



                                                    <input class="form-check-input" type="radio" name="type"

                                                        id="other" value="3" />



                                                    <label class="form-check-label" for="other">Other</label>



                                                </div>







                                                <div class="form-check form-check-inline mb-2">



                                                    <input class="form-check-input" type="radio" name="type"

                                                        id="merchant" value="4" />



                                                    <label class="form-check-label" for="merchant">Merchant</label>



                                                </div>



                                            </div>



                                        </div>



                                    </div>



                                </div>



                                <div id="transport-fields" class="d-none">



                                    <div class="row g-3 mt-2">



                                        <div class="col-md-2">



                                            <label class="form-label">Date of Birth</label>



                                            <input type="date" class="form-control" placeholder="Date of Birth" />



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label">Anniversary Date</label>



                                            <input type="date" class="form-control"

                                                placeholder="Anniversary Date" />



                                        </div>



                                        <div class="col-md-2">



                                            <label class="form-label">Transporter Id</label>



                                            <input type="text" class="form-control"

                                                placeholder="Transporter Id" />



                                        </div>



                                    </div>



                                </div>



                                <div id="bank-row" class="d-none">



                                    <div class="row g-3 mt-2">



                                        <div class="col-md-3">



                                            <label class="form-label">Bank IFSC Code</label>



                                            <input type="text" class="form-control" placeholder="IFSC Code" />



                                        </div>



                                        <div class="col-md-3">



                                            <label class="form-label">Bank Name</label>



                                            <input type="text" class="form-control" placeholder="Bank Name" />



                                        </div>



                                        <div class="col-md-3">



                                            <label class="form-label">Branch Name</label>



                                            <input type="text" class="form-control" placeholder="Branch Name" />



                                        </div>



                                        <div class="col-md-3">



                                            <label class="form-label">Account No.</label>



                                            <input type="text" class="form-control" placeholder="Account No." />



                                        </div>



                                    </div>



                                </div>







                            </div>



                            <div class="custom-wrapper-create-contact mt-4">



                                <div class="text-blue mb-2">Address Details</div>







                                <div class="form-fields-box" id="addressesContainer">



                                    <div class="address-block">



                                        <div class="row g-3 address-row"  id="address-row">



                                            <!-- Address fields here (same as your original) -->



                                            <div class="col-md-2">



                                                <label class="form-label">GST Type</label>



                                                <select class="form-select" name="gst_type[]" onchange="choosegsttype(this)"  id="gst_type1">



                                                    <option selected disabled>Select GST Type</option>

                                                    <option value="1">UnRegistered</option>

                                                    <option value="2">Registered Regular</option>

                                                    <option value="3">Registered Composition</option>



                                                </select>



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">GSTIN<span

                                                        class="text-danger">*</span></label>



                                                <input type="text" class="form-control" name="gstin[]" id="gstinInput"  placeholder="GSTIN"  />
                                                <!-- <input type="text" class="form-control" name="gstin[]" id="gstin1"  placeholder="GSTIN"  /> -->



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">Contact First Name</label>



                                                <input type="text" class="form-control"

                                                    name="contact_first_name[]" placeholder="Contact First Name" />



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">Contact Last Name</label>



                                                <input type="text" class="form-control" name="contact_last_name[]"

                                                    placeholder="Contact Last Name" />



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">Contact Company Name</label>



                                                <input type="text" class="form-control"

                                                    name="contact_company_name[]"

                                                    placeholder="Contact Company Name" />



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">Mobile No.</label>



                                                <div class="d-flex mobile-input-group">



                                                    <div class="country-code[]">+91</div>



                                                    <input type="text" class="form-control mobile-input"

                                                        name="contact_mobile_no[]" placeholder="Mobile No."

                                                        maxlength="10" pattern="\d{10}" />



                                                </div>



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">Contact Email</label>



                                                <input type="email" class="form-control" name="contact_email[]"

                                                    placeholder="Contact Email" />



                                            </div>



                                            <div class="col-md-4">



                                                <label class="form-label">Address Line 1</label>



                                                <input type="text" class="form-control" name="address_line1[]"

                                                    placeholder="Address Line 1" />



                                            </div>



                                            <div class="col-md-4">



                                                <label class="form-label">Address Line 2</label>



                                                <input type="text" class="form-control" name="address_line2[]"

                                                    placeholder="Address Line 2" />



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">Select Country<span

                                                        class="text-danger">*</span></label>



                                                <select name="country[]" class="form-select">



                                                    <option selected>India</option>



                                                    <option>USA</option>



                                                    <option>UK</option>



                                                </select>



                                            </div>



                                            <div class="w-100"></div>



                                            <!-- State Dropdown -->



                                            <div class="col-md-2">



                                                <label class="form-label">Select State</label>



                                                <select id="state-select" name="state[]" class="form-select">



                                                    <option value="">-- Select State --</option>



                                                    <option value="AndhraPradesh">Andhra Pradesh</option>



                                                    <option value="ArunachalPradesh">Arunachal Pradesh</option>



                                                    <option value="Assam">Assam</option>



                                                    <option value="Bihar">Bihar</option>



                                                    <option value="Chhattisgarh">Chhattisgarh</option>



                                                    <option value="Goa">Goa</option>



                                                    <option value="Gujarat">Gujarat</option>



                                                    <option value="Haryana">Haryana</option>



                                                    <option value="HimachalPradesh">Himachal Pradesh</option>



                                                    <option value="Jharkhand">Jharkhand</option>



                                                    <option value="Karnataka">Karnataka</option>



                                                    <option value="Kerala">Kerala</option>



                                                    <option value="MadhyaPradesh">Madhya Pradesh</option>



                                                    <option value="Maharashtra">Maharashtra</option>



                                                    <option value="Manipur">Manipur</option>



                                                    <option value="Meghalaya">Meghalaya</option>



                                                    <option value="Mizoram">Mizoram</option>



                                                    <option value="Nagaland">Nagaland</option>



                                                    <option value="Odisha">Odisha (Orissa)</option>



                                                    <option value="Punjab">Punjab</option>



                                                    <option value="Rajasthan">Rajasthan</option>



                                                    <option value="Sikkim">Sikkim</option>



                                                    <option value="TamilNadu">Tamil Nadu</option>



                                                    <option value="Telangana">Telangana</option>



                                                    <option value="Tripura">Tripura</option>



                                                    <option value="UttarPradesh">Uttar Pradesh</option>



                                                    <option value="Uttarakhand">Uttarakhand</option>



                                                    <option value="WestBengal">West Bengal</option>



                                                </select>



                                            </div>







                                            <!-- City Dropdown -->



                                            <div class="col-md-2">



                                                <label class="form-label">Select City</label>



                                                <select id="city-select" name="city[]" class="form-select">



                                                    <option value="">-- Select City --</option>



                                                </select>



                                            </div>



                                            <div class="col-md-2">



                                                <label class="form-label">Pincode</label>



                                                <input type="text" class="form-control" name="pincode[]"

                                                    placeholder="Zip/Postalcode" />



                                            </div>







                                        </div>



                                    </div>



                                </div>



                                <button type="submit" class="btn btn-success mt-4">Save Contact</button>



            </form>



            @if ($errors->any())

                <script>

                    let messages = @json($errors->all());



                    Swal.fire({



                        icon: 'error',



                        title: 'Validation Error',



                        html: messages.join('<br>'),



                    });

                </script>

            @endif







            @if (session('error'))

                <script>

                    Swal.fire({



                        icon: 'error',



                        title: 'Error',



                        text: "{{ session('error') }}",



                    });

                </script>

            @endif















        </div>







        <div class="add-address mt-3" id="addAddressBtn">



            <i class="bi bi-plus-circle me-1"></i>Add More Address



        </div>



    </div>



    </div>



    </div>

</form>

    </div>



    </div>







    <div class="modal fade" id="addAccountGroupModal" tabindex="-1">



        <div class="modal-dialog">



            <form id="addAccountGroupForm">



                @csrf



                <div class="modal-content">



                    <div class="modal-header">



                        <h5 class="modal-title">Add Account Group</h5>



                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>



                    </div>



                    <div class="modal-body">



                        <input type="text" name="title" class="form-control" placeholder="Account Group Name" id="newAccountGroupInput">



                    </div>



                    <div class="modal-footer">



                        <button class="btn btn-primary" type="submit">Add</button>



                    </div>



                </div>



            </form>



        </div>



    </div>















    </div>



    </div>



    <!-- Add Payment Term Modal -->



    <div class="modal fade" id="addPaymentTermModal" tabindex="-1">



        <div class="modal-dialog">



            <form id="addPaymentTermForm">



                @csrf



                <div class="modal-content">



                    <div class="modal-header">



                        <h5 class="modal-title">Add Payment Term</h5>



                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>



                    </div>



                    <div class="modal-body">



                        <div class="mb-3">



                            <label for="newPaymentTermDayInput" class="form-label">Payment Term Days <span

                                    class="text-danger">*</span></label>



                            <input type="text" name="payment_term_day" class="form-control" placeholder="e.g. 30" id="newPaymentTermDayInput">



                        </div>



                        <div class="mb-3">



                            <label for="newPaymentTermInput" class="form-label">Payment Term Name <span

                                    class="text-danger">*</span></label>



                            <input type="text" name="payment_term" class="form-control" placeholder="e.g. Net 30" id="newPaymentTermInput">



                        </div>



                    </div>



                    <div class="modal-footer">



                        <button class="btn btn-primary" type="submit">Add</button>



                    </div>



                </div>



            </form>



        </div>



    </div>







    @include('includes.footer_script')







</body>



<script>

    // let gstType1 = document.querySelector("#gst_type1");
    // let gstin1 = document.querySelector("#gstin1");
    // toggleGstinReadonly(); // Run once
    // gstType1.addEventListener("change", toggleGstinReadonly1);
    // function toggleGstinReadonly() { 
    //     if (gstType1.value === "1") {
    //         console.log(`toggleGstinReadonly ${gstType1.value} equal`);
    //         gstin1.setAttribute("readonly", true);
    //     } else {
    //         console.log(`toggleGstinReadonly ${gstType1.value} not equal`);
    //         gstin1.removeAttribute("readonly");
    //     }
    // }




    console.log("this is the neww code");

    let addresslen = 1;

    document.getElementById("addAddressBtn").addEventListener("click", function() {
        const container = document.getElementById("addressesContainer");
        const firstAddress = container.querySelector(".address-block");

        if (!firstAddress) return;

        // Clone the first block
        const newAddress = firstAddress.cloneNode(true);
        addresslen++;

        // Update IDs for gst_type and gstin
        const gstType = newAddress.querySelector("#gst_type1");
        const gstin = newAddress.querySelector("#gstinInput");
        let address_row = newAddress.querySelector("#address-row")
        // console.log(newAddress);



        if (gstType) gstType.id = "gst_type" + addresslen;
        if (gstin) gstin.id = "gstin" + addresslen;
        console.log(gstin);
        console.log(gstType.value);
        
        

        // Clear input values
        newAddress.querySelectorAll("input").forEach((input) => (input.value = ""));
        newAddress.querySelectorAll("select").forEach((select) => (select.selectedIndex = 0));

        // Add remove button
        // const removeBtn = document.createElement("div");
        // removeBtn.className = "col-md-2 remove-address d-flex align-items-end";
        // removeBtn.innerHTML = '<i class="bi bi-trash me-1"></i>Remove';
        // removeBtn.addEventListener("click", function () {
        //     container.removeChild(divider);
        //     container.removeChild(newAddress);
        // });

        // address_row.appendChild(removeBtn);

        // Add divider
        const divider = document.createElement("div");
        divider.className = "dividerr";

        // GST type logic
        function toggleGstinReadonly() {
            
            
            if (gstType.value === "1") {
                console.log(`toggleGstinReadonly ${gstType.value} equal`);
                gstin.setAttribute("readonly", true);
            } else {
                console.log(`toggleGstinReadonly ${gstType.value} not equal`);
                gstin.removeAttribute("readonly");
            }
        }

        toggleGstinReadonly(); // Run once
        gstType.addEventListener("change", toggleGstinReadonly);

        // Append everything
        container.appendChild(divider);
        container.appendChild(newAddress);
    });
</script>



<script>

    // document.getElementById("addAddressBtn").addEventListener("click", function() {



    //     const container = document.getElementById("addressesContainer");



    //     const firstAddress = container.querySelector(".address-block");



    //     if (!firstAddress) return;







    //     const newAddress = firstAddress.cloneNode(true);







    //     // Clear input/select values



    //     newAddress.querySelectorAll("input").forEach((input) => (input.value = ""));



    //     newAddress.querySelectorAll("select").forEach((select) => (select.selectedIndex = 0));







    //     // Add divider line



    //     const divider = document.createElement("div");



    //     divider.className = "dividerr";







    //     // Add remove button



    //     const removeBtn = document.createElement("div");



    //     removeBtn.className = "remove-address";



    //     removeBtn.innerHTML = '<i class="bi bi-trash me-1"></i>Remove';



    //     removeBtn.addEventListener("click", function() {



    //         container.removeChild(divider);



    //         container.removeChild(newAddress);



    //     });







    //     newAddress.appendChild(removeBtn);







    //     container.appendChild(divider);



    //     container.appendChild(newAddress);



    // });







    const stateCityMap = {



        AndhraPradesh: ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Rajahmundry', 'Tirupati',

            'Kadapa', 'Kakinada', 'Anantapur', 'Eluru', 'Ongole', 'Chittoor', 'Machilipatnam', 'Srikakulam',

            'Vizianagaram', 'Tenali', 'Adoni', 'Madanapalle', 'Nandyal', 'Proddatur', 'Hindupur', 'Bhimavaram',

            'Gudivada', 'Tadepalligudem', 'Narasaraopet', 'Dharmavaram', 'Guntakal', 'Tadipatri', 'Bapatla',

            'Samalkot', 'Amalapuram', 'Markapur', 'Jaggaiahpet', 'Tanuku', 'Ponnur', 'Chilakaluripet',

            'Rayachoti', 'Rajampet', 'Palacole', 'Repalle', 'Jammalamadugu', 'Vinukonda', 'Mangalagiri'

        ],



        HimachalPradesh: ['Shimla', 'Dharamshala', 'Mandi', 'Solan', 'Kullu', 'Chamba', 'Una', 'Hamirpur',

            'Bilaspur', 'Kangra', 'Palampur', 'Nahan', 'Sundernagar'

        ],



        Kerala: ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Kollam', 'Thrissur', 'Alappuzha', 'Kannur',

            'Palakkad', 'Malappuram', 'Wayand', 'Kottayam', 'Idukki', 'Pathanamthitta', 'Kasargod', 'Ernakulam'

        ],



        MadhyaPradesh: ['Indore', 'Bhopal', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Ratlam', 'Rewa', 'Satna',

            'Singrauli', 'Vidisha', 'Dewas', 'Chhindwara', 'Mandsaur', 'Morena', 'Sehore', 'Pithampur',

            'Hoshangabad', 'Burhanpur', 'Khandwa', 'Narsinghpur', 'Neemuch'

        ],



        Maharashtra: ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane', 'Aurangabad', 'Solapur', 'Kalyan-Dombivli',

            'Vasai-Virar', 'Kolhapur', 'Navi Mumbai', 'Ulhasnagar', 'Amravati', 'Nanded',

            'Sangli-Miraj & Kupwad', 'Malegaon', 'Jalgaon', 'Akola', 'Bhusawal', 'Latur', 'Chandrapur', 'Jalna',

            'Parbhani', 'Ahmednagar'

        ],



        Manipur: ['Imphal', 'Thoubal', 'Lilong', 'Mayang Imphal', 'Kakching', 'Jiribam', 'Moreh', 'Bishnupur',

            'Kangpokpi', 'Nongpok Sekmai'

        ],



        Meghalaya: ['Shillong', 'Tura', 'Jowai', 'Nongstoin'],



        Mizoram: ['Aizawl', 'Lunglei', 'Serchhip', 'Champhai', 'Kolasib', 'Mamit', 'Lawngtlai', 'Saitual', 'Siaha',

            'Hnahthial', 'Khawzawl'

        ],



        Nagaland: ['Kohima', 'Dimapur', 'Mokokchung', 'Tuensang', 'Wokha', 'Zunheboto', 'Mon', 'Phek', 'Longleng',

            'Kiphire', 'Noklak'

        ],



        Odisha: ['Cuttack', 'Bhubaneswar', 'Rourkela', 'Berhampur', 'Sambalpur', 'Puri', 'Balasore', 'Baripada',

            'Bhadrak', 'Jharsuguda', 'Jajpur', 'Keonjhar', 'Koraput', 'Dhenkanal', 'Nabarangpur', 'Malkangiri',

            'Sundargarh', 'Angul', 'Mayurbhanj'

        ],



        Rajasthan: ['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Bikaner', 'Ajmer', 'Alwar', 'Bharatpur', 'Sikar',

            'Bhilwara', 'Tonk', 'Chittorgarh', 'Barmer', 'Jhalawar', 'Pali', 'Dholpur', 'Hanumangarh',

            'Sawai Madhopur', 'Rajsamand', 'Nagaur', 'Banswara', 'Dungarpur'

        ],



        Sikkim: ['Gangtok', 'Namchi', 'Gyalshing', 'Mangan', 'Pakyong', 'Rangpo'],



        TamilNadu: ['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem', 'Erode', 'Tirunelveli',

            'Vellore', 'Thanjavur', 'Dindigul', 'Thoothukudi', 'Nagercoil', 'Karur', 'Ranipet', 'Tiruppur',

            'Nagapattinam', 'Cuddalore', 'Villupuram', 'Kanchipuram', 'Kumbakonam'

        ],



        Telangana: ['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Ramagundam', 'Khammam', 'Mahbubnagar',

            'Nalgonda', 'Suryapet', 'Adilabad', 'Jagtial', 'Kamareddy', 'Mancherial', 'Medak', 'Nagarkurnool',

            'Sangareddy', 'Vikarabad', 'Yadadri Bhuvanagiri'

        ],



        Tripura: ['Agartala', 'Udaipur', 'Dharmanagar', 'Kailashahar', 'Belonia', 'Ambassa', 'Dhalai', 'Teliamura'],



        UttarPradesh: ['Lucknow', 'Kanpur', 'Ghaziabad', 'Agra', 'Meerut', 'Varanasi', 'Allahabad (Prayagraj)',

            'Bareilly', 'Aligarh', 'Moradabad', 'Saharanpur', 'Jhansi', 'Firozabad', 'Noida', 'Gorakhpur',

            'Mathura', 'Muzaffarnagar', 'Shahjahanpur', 'Ayodhya', 'Rampur'

        ],



        Uttarakhand: ['Dehradun', 'Haridwar', 'Roorkee', 'Haldwani', 'Rishikesh', 'Nainital', 'Kashipur',

            'Rudrapur', 'Pithoragarh', 'Almora', 'Bageshwar', 'Chamoli', 'Tehri', 'Pauri', 'Uttarkashi'

        ],



        WestBengal: ['Kolkata', 'Howrah', 'Durgapur', 'Asansol', 'Siliguri', 'Haldia', 'Malda', 'Bardhaman',

            'Darjeeling', 'Kharagpur', 'Barrackpore', 'Jalpaiguri', 'Santipur', 'Balurghat', 'Krishnanagar',

            'North 24 Parganas', 'South 24 Parganas', 'Diamond Harbour'

        ],



        Jharkhand: ['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro Steel City', 'Deoghar', 'Hazaribagh', 'Giridih',

            'Ramgarh', 'Medininagar', 'Phusro', 'Bharno', 'Chaibasa', 'Jamtara', 'Lohardaga', 'Madhupur',

            'Manoharpur', 'Tatanagar'

        ],



        Karnataka: ['Bengaluru', 'Mysuru', 'Hubballi', 'Mangaluru', 'Belagavi', 'Davangere', 'Ballari',

            'Vijayapura', 'Raichur', 'Shivamogga', 'Udupi', 'Bidar', 'Gulbarga', 'Dharwad', 'Kalaburagi',

            'Kolar', 'Tumakuru', 'Chikkamagaluru', 'Hospet', 'Hassan', 'Mandya', 'Karwar', 'Shimoga'

        ],



        ArunachalPradesh: ['Itanagar', 'Tawang', 'Pasighat', 'Ziro', 'Naharlagun', 'Bomdila', 'Changlang',

            'Along (Aalo)', 'Khonsa', 'Seppa', 'Daporijo', 'Yingkiong', 'Tezu', 'Deomali'

        ],



        Chhattisgarh: ['Raipur', 'Bhilai', 'Durg', 'Bilaspur', 'Korba', 'Raigarh', 'Rajnandgaon', 'Jagdalpur',

            'Ambikapur', 'Dhamtari', 'Chirmiri', 'Mahasamund', 'Kanker', 'Durgukondal'

        ],



        Goa: ['Panaji', 'Margao', 'Vasco da Gama', 'Mapusa', 'Ponda', 'Bicholim', 'Curchorem', 'Sanquelim',

            'Valpoi', 'Canacona'

        ],



        Gujarat: ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Jamnagar', 'Gandhinagar', 'Junagadh',

            'Anand', 'Navsari', 'Morbi', 'Nadiad', 'Mehsana', 'Bharuch', 'Porbandar', 'Gondal', 'Veraval',

            'Godhra', 'Palanpur', 'Valsad'

        ],



        Bihar: ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Ara', 'Begusarai', 'Katihar',

            'Munger', 'Chhapra', 'Bettiah', 'Sasaram', 'Hajipur', 'Siwan', 'Motihari', 'Samastipur', 'Dehri',

            'Jehanabad', 'Nawada'

        ],



        Assam: ['Guwahati', 'Silchar', 'Dibrugarh', 'Jorhat', 'Nagaon', 'Tinsukia', 'Tezpur', 'Bongaigaon', 'Diphu',

            'Karimganj', 'Golaghat', 'Sivasagar', 'Lakhimpur', 'North Lakhimpur', 'Barpeta', 'Dhubri',

            'Goalpara', 'Hailakandi', 'Morigaon', 'Kokrajhar'

        ],



        Haryana: ['Gurugram', 'Faridabad', 'Panipat', 'Ambala', 'Yamunanagar', 'Rohtak', 'Hisar', 'Karnal',

            'Sonipat', 'Panchkula', 'Bahadurgarh', 'Rewari', 'Sirsa', 'Jind', 'Bhiwani', 'Kaithal', 'Palwal',

            'Kurukshetra', 'Jhajjar', 'Fatehabad', 'Charkhi Dadri', 'Mahendragarh', 'Nuh'

        ],



        Punjab: ['Amritsar', 'Ludhiana', 'Jalandhar', 'Patiala', 'Bathinda', 'Mohali', 'Hoshiarpur', 'Pathankot',

            'Moga', 'Barnala', 'Firozpur', 'Kapurthala', 'Faridkot', 'Rupnagar', 'Sangrur', 'Khanna',

            'Phagwara', 'Batala', 'Malerkotla', 'Tarn Taran', 'Fazilka', 'Gurdaspur', 'Nawanshahr', 'Muktsar'

        ]



    };







    document.getElementById('state-select').addEventListener('change', function() {



        const selectedState = this.value;



        const citySelect = document.getElementById('city-select');



        citySelect.innerHTML = '<option value="">-- Select City --</option>'; // Clear existing







        if (selectedState && stateCityMap[selectedState]) {



            stateCityMap[selectedState].forEach(function(city) {



                const option = document.createElement('option');



                option.value = city;



                option.text = city;



                citySelect.appendChild(option);



            });



        }



    });



    document.addEventListener('DOMContentLoaded', () => {



        const radios = document.querySelectorAll('input[name="contactType"]');



        const gen = document.getElementById('general-fields');



        const trans = document.getElementById('transport-fields');



        const bank = document.getElementById('bank-row');



        const typeRow = document.getElementById('type-row');



        const member = document.getElementById('membership-col');



        const supType = document.getElementById('supplier-inline-type');







        if (!gen || !trans || !bank || !typeRow || !member || !supType) return;







        const update = () => {



            const selected = document.querySelector('input[name="contactType"]:checked').id;



            const isTransport = selected === 'transport';



            const isSupplier = selected === 'supplier';







            gen.classList.toggle('d-none', isTransport);



            trans.classList.toggle('d-none', !isTransport);



            bank.classList.toggle('d-none', !isSupplier);



            typeRow.classList.toggle('d-none', isSupplier);











            member.classList.toggle('d-none', isSupplier);



            supType.classList.toggle('d-none', !isSupplier);



        };







        radios.forEach(r => r.addEventListener('change', update));



        update();



    });

</script>



<script>  

    document.addEventListener("DOMContentLoaded", function() {







        const contactForm = document.getElementById('contactForm');



        if (contactForm) {



            contactForm.addEventListener('submit', function(e) {



                e.preventDefault();







                let hasError = false;



                let errorMessages = [];



                let firstErrorField = null;







                document.querySelectorAll('#contactForm .required').forEach(field => {



                    const fieldName = field.getAttribute('name');



                    const value = field.value.trim();







                    if (!value) {



                        const label = fieldName.replace(/_/g, ' ').replace(/\[\]/g, '');



                        errorMessages.push(

                            `${label.charAt(0).toUpperCase() + label.slice(1)} is required.`

                            );



                        field.classList.add('is-invalid');







                        if (!firstErrorField) firstErrorField = field;



                        hasError = true;



                    } else {



                        field.classList.remove('is-invalid');



                    }



                });







                if (hasError) {



                    firstErrorField.scrollIntoView({

                        behavior: 'smooth',

                        block: 'center'

                    });



                    firstErrorField.focus();







                    Swal.fire({



                        toast: true,



                        position: 'top-end',



                        icon: 'error',



                        title: 'Validation Error',



                        text: errorMessages.join(', '),



                        showConfirmButton: false,



                        timer: 5000,



                        timerProgressBar: true



                    });



                } else {



                    contactForm.submit();



                }



            });



        }







        // Auto-fill WhatsApp from Mobile



        const mobileInput = document.querySelector('input[name="mobile_no"]');



        const whatsappInput = document.querySelector('input[name="whatsapp_no"]');



        if (mobileInput && whatsappInput) {



            mobileInput.addEventListener('input', function() {



                whatsappInput.value = mobileInput.value;



            });



        }



    });

</script>







<script>

    $(document).ready(function() {







        $.ajaxSetup({



            headers: {



                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



            }



        });







        // Select2: Account Group



        $('.select2-account-group').select2({



            placeholder: "Select or Add Account Group",



            width: '100%',



            tags: true,



            createTag: function(params) {



                const term = $.trim(params.term);



                if (!term) return null;



                return {



                    id: '__add__:' + term,



                    text: '+ Add "' + term + '"',



                    newOption: true



                };



            },



            templateResult: function(data) {



                if (data.newOption) {



                    return $('<span><i class="bi bi-plus-circle me-1"></i>' + data.text +

                    '</span>');



                }



                return data.text;



            },



            language: {



                noResults: function(params) {



                    const term = params.term || '';



                    return `<button class="btn btn-sm btn-outline-primary w-100 mt-2" id="add-account-group-btn">+ Add "${term}"</button>`;



                }



            },



            escapeMarkup: function(markup) {

                return markup;

            }



        });







        // Open modal on +Add Account Group



        $('.select2-account-group').on('select2:select', function(e) {



            const selectedId = e.params.data.id;



            if (selectedId.startsWith('__add__:')) {



                const name = selectedId.replace('__add__:', '');



                $(this).val(null).trigger('change');



                $('#addAccountGroupModal').modal('show');



                $('#newAccountGroupInput').val(name).focus();



            }



        });







        // Manual add via button



        $(document).on('click', '#add-account-group-btn', function() {



            const term = $(this).text().replace('+ Add "', '').replace('"', '');



            $('#addAccountGroupModal').modal('show');



            $('#newAccountGroupInput').val(term).focus();



        });







        // Save new Account Group



        $('#addAccountGroupForm').submit(function(e) {



            e.preventDefault();



            const groupName = $('#newAccountGroupInput').val().trim();



            if (!groupName) return;







            $.post('{{ route('account-group_store') }}', {

                title: groupName

            }, function(res) {



                if (res.success) {



                    const newOption = new Option(res.title, res.id, true, true);



                    $('.select2-account-group').append(newOption).trigger('change');



                    $('#addAccountGroupModal').modal('hide');



                    $('#newAccountGroupInput').val('');



                } else {



                    alert(res.message || 'Error adding Account Group.');



                }



            }).fail(function() {



                alert('Server error.');



            });



        });







        // Select2: Payment Terms



        $('.select2-payment-terms').select2({



            placeholder: "Select or Add Payment Term",



            width: '100%',



            tags: true,



            createTag: function(params) {



                const term = $.trim(params.term);



                if (!term) return null;



                return {



                    id: '__add__:' + term,



                    text: '+ Add "' + term + '"',



                    newOption: true



                };



            },



            templateResult: function(data) {



                if (data.newOption) {



                    return $('<span><i class="bi bi-plus-circle me-1"></i>' + data.text +

                    '</span>');



                }



                return data.text;



            },



            escapeMarkup: markup => markup



        });







        $('.select2-payment-terms').on('select2:select', function(e) {



            const selectedId = e.params.data.id;



            if (selectedId.startsWith('__add__:')) {



                const term = selectedId.replace('__add__:', '');



                $(this).val(null).trigger('change');



                $('#addPaymentTermModal').modal('show');



                $('#newPaymentTermInput').val(term).focus();



            }



        });







        $('#addPaymentTermForm').submit(function(e) {



            e.preventDefault();







            const term = $('#newPaymentTermInput').val().trim();



            const days = $('#newPaymentTermDayInput').val().trim();







            if (!term || !days) return;







            $.post('{{ route('payment-term_store') }}', {



                payment_term: term,



                payment_term_day: days



            }, function(res) {



                if (res.success) {



                    const newOption = new Option(res.payment_term, res.id, true, true);



                    $('.select2-payment-terms').append(newOption).trigger('change');



                    $('#newPaymentTermInput').val('');



                    $('#newPaymentTermDayInput').val('');



                    $('#addPaymentTermModal').modal('hide');



                } else {



                    alert(res.message || 'Failed to add.');



                }



            }).fail(() => {



                alert('Server error');



            });



        });



    });

    

     function choosegsttype(gstid){

        const input = document.getElementById("gstinInput");

        input.readOnly = (gstid.value === "1");

        if (input.readOnly) {

            input.value = "";

            // input.style.backgroundColor = '#e9ecef';

            // input.style.pointerEvents = 'none';

        }else{

            // input.style.backgroundColor = '';

            // input.style.pointerEvents = 'auto';

        }

    }

</script>



</html>

