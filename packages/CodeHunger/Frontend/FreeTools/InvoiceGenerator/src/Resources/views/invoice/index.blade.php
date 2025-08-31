@extends('layouts.app')
@inject('adService', 'App\Services\AdService')
@push('styles')
    <style>
        .section-title {
            text-align: center;
            max-width: 50%;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 55px;
        }

        @media only screen and (max-width: 500px) {
            .section-title {
                max-width: 100%;
            }
        }

        .section-title .sub-title {
            color: #dc133b;
            display: block;
            text-transform: uppercase;
            margin-bottom: 8px;
            font-size: 15px;
            font-weight: 600;
        }

        /* steps */
        .single-featured-box {
            height: 85%;
        }

        /* end steps */
        .card {
            border: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .invoice-header {
            margin-top: 20px;
        }

        .invoice-title {
            font-size: 2em;
        }

        /* upload logo */
        .invoice-logo {
            border: 1px solid #ddd;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            color: #ccc;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .invoice-logo img {
            max-width: 100%;
            max-height: 100%;
            display: block;
            width: auto;
            height: auto;
        }

        .invoice-logo input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .remove-logo {
            position: absolute;
            top: 10px;
            right: 10px;
            background: black;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.5em;
            line-height: 1;
            z-index: 10;
            opacity: 0;
            padding: 0px;
        }

        .invoice-logo:hover .remove-logo {
            opacity: 1;
            color: black;
            background: white;
        }

        /* end upload logo */

        .form-control-plaintext {
            border: 1px solid #ddd;
            padding: 5px;
        }

        /* item table */

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
            color: white;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            box-sizing: border-box;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 3px;
        }

        button:hover {
            background-color: #218838;
        }

        #total-amount {
            margin-top: 10px;
            font-size: 1.2em;
            font-weight: bold;
        }

        /* end item table */


        .container-t {
            display: flex;
            justify-content: space-between;
            margin: 20px;
        }

        .left,
        .right {
            width: 48%;
        }

        .right {
            text-align: left;
        }

        textarea {
            width: 100%;
            height: 80px;
            margin-bottom: 20px;
        }

        .input-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .input-group input {
            width: 70px;
            text-align: right;
        }

        .input-group label {
            flex: 1;
            text-align: left;
            margin-right: 10px;
        }

        .total {
            font-weight: bold;
        }

        .hide-borders input,
        .hide-borders textarea {
            border: none !important;
        }

        .hidden {
            display: none !important;
        }

        .invoiceHeading {
            font-size: 2em;
            font-weight: bold;
            border: none;
            background-color: transparent;
            text-align: right;
            margin-top: 20px;
        }

        .card-one {
            border: 1px solid #e3e6f0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header-one {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        .tooltipinfo {
            position: relative;
        }

        .tooltipinfo:after,
        .tooltipinfo:before {
            opacity: 0;
            pointer-events: none;
            bottom: 100%;
            left: 50%;
            position: absolute;
            z-index: 10;
            transform: translate(-50%, 10px);
            transform-origin: top;
            transition: all 0.18s ease-out 0.18s;
        }

        .tooltipinfo:after {
            background-color: #f5f5f5;
            box-shadow: 0 0 3px #ddd;
            content: attr(data-tooltipinfo);
            padding: 10px;
            white-space: nowrap;
            margin-bottom: 11px;
        }

        .tooltipinfo:before {
            width: 0;
            height: 0;
            content: "";
            margin-bottom: 6px;
        }

        .tooltipinfo:hover:before,
        .tooltipinfo:hover:after {
            opacity: 1;
            pointer-events: auto;
            transform: translate(-50%, 0);
        }

        [data-tooltipinfo-pos="up"]:before {
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid #f5f5f5;
            margin-bottom: 6px;
        }

        [data-tooltipinfo-length="medium"]:after {
            width: 150px;
        }

        /* bank details */
        .bank-details {
            background-color: #ffe9e9;
            border-radius: 15px;
        }

        .bank-details-title {
            color: #f13232;
            font-weight: 500;
            font-size: 22px;
        }

        .bank-details p {
            font-size: 16px;
            line-height: 1.0;
            color: #271e1e;
            margin-bottom: 15px;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .bank-form-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .bank-form-group label {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.0;
            color: #271e1e;
            flex: 0 0 120px;
            margin-right: 10px;
        }

        .bank-form-group input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* bank details end */
        /* upi qr code */
        #upi-input {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        #upi-qrcode {
            display: flex;
            flex-direction: row;
            justify-content: center;
        }

        #upi-id-show {
            display: flex;
            flex-direction: row;
            justify-content: center;
            margin-top: 10px;
        }

        /* upi qr code end */

        /* upload Authorized Signatory */
        .authorized-signatory {
            border: 1px solid #ddd;
            width: 30%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            color: #ccc;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .authorized-signatory img {
            max-width: 100%;
            max-height: 100%;
            display: block;
            width: auto;
            height: auto;
        }

        .authorized-signatory input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .remove-signatory {
            position: absolute;
            top: 10px;
            right: 10px;
            background: black;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.5em;
            line-height: 1;
            z-index: 10;
            opacity: 0;
            padding: 0px;
        }

        .authorized-signatory:hover .remove-signatory {
            opacity: 1;
            color: black;
            background: white;
        }

        .authorized-signatory-parent {
            display: flex;
            flex-wrap: wrap;
            flex-direction: column;
            align-content: center;
        }

        /* end upload Authorized Signatory */
    </style>
@endpush
@section('content')
    @include('layouts.title')


    <div class="container my-2">
        <!-- Loading Spinner -->
        <div class="modal fade show" id="loadingSpinner" tabindex="-1" role="dialog" aria-labelledby="emailModalLabel"
            aria-hidden="true" style="background: #00000026;display: none;">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="d-flex align-items-center">
                            <strong>Sending...</strong>
                            <div class="spinner-border ms-auto" role="status" aria-hidden="true"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade show" id="LoadSpinner" tabindex="-1" role="dialog" aria-labelledby="emailModalLabel"
            aria-hidden="true" style="background: #00000026;display: none;">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="d-flex align-items-center">
                            <strong>Loading...</strong>
                            <div class="spinner-border ms-auto" role="status" aria-hidden="true"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('components.ads.default_tools_ads')
        {{-- currency selecte is required --}}
        @if (isset($currency))
            <h1 class="d-flex justify-content-center">Invoice Generator</h1>

            <!-- Email Modal -->
            <div class="modal fade show" id="emailModal" tabindex="-1" role="dialog" aria-labelledby="emailModalLabel"
                aria-hidden="true" style="background: #00000026;">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="emailModalLabel">Send Invoice Email</h5>
                            <button type="button" class="btn-close" id="closeemailModal" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="emailForm">
                                <div class="form-group my-1">
                                    <label for="senderEmail">Sender Email <span class="text-danger"> *</span>
                                        <span class="tooltipinfo d-inline-block"
                                            data-tooltipinfo="Enter the email address from which the invoice will be sent."
                                            data-tooltipinfo-pos="right" data-tooltip-length="medium"><img
                                                src="{{ asset('assets/image/info.png') }}" style="height: 15px" /></span>
                                    </label>
                                    <input type="email" class="form-control" placeholder="example@gmail.com"
                                        id="senderEmail">
                                </div>
                                <div class="form-group my-1">
                                    <label for="recipientEmail">Receiver Email <span class="text-danger"> *</span>
                                        <span class="tooltipinfo d-inline-block"
                                            data-tooltipinfo="Enter the email address of the recipient who will receive the invoice."
                                            data-tooltipinfo-pos="right" data-tooltip-length="medium"><img
                                                src="{{ asset('assets/image/info.png') }}" style="height: 15px" /></span>
                                    </label>
                                    <input type="email" class="form-control" placeholder="example@gmail.com"
                                        id="recipientEmail">
                                </div>
                                <div class="form-group my-1">
                                    <label for="SubjectEmail">Subject <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" id="subjectEmail">
                                </div>
                                <div class="form-group my-1">
                                    <label for="emailMessage">Message</label>
                                    <textarea class="form-control" id="emailMessage" rows="3"></textarea>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" id="submitButton" class="btn btn-primary">Send Email</button>
                            <button type="button" class="btn btn-secondary" id="btncloseemailModal"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- end email model --}}


            <!-- Success Modal -->
            <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="successModalLabel">Email Sent Successfully</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-success" id="successMessageEmail"></p>
                            <p id="senderEmailMess"></p>
                            <p id="recipientEmailMess"></p>
                            <p id="subjectMess"></p>
                            <p id="emailMessageMess"></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end my-2">
                <button id="downloadInvoice" class="btn-danger btn me-2">Download PDF</button>
                <button id="sendEmailButton" class="btn-primary btn ml-2">Send Invoice Email</button>
            </div>

            <div id="ErrorMessage">
            </div>

            <div class="card container " id="invoice">

                <div class="row invoice-header">
                    <div class="col-md-6">
                        <div class="col-md-3">
                            <div class="invoice-logo">
                                <span>+ Add Your Logo</span>
                                <input type="file" id="logoInput" accept="image/*">
                                <img id="logoImage" alt="Logo" style="display: none;">
                                <button id="removeLogo" class="remove-logo" style="display: none;"
                                    aria-label="Remove Logo">&times;</button>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label class="col-md-6 text-right d-flex align-items-center"><b>From :- </b><span
                                        class="text-danger hide-t"> *</span></label>
                                <div>
                                    <textarea class="parent-hide form-control from-write" id="from" placeholder="Who is this from?"></textarea>
                                    <label class="d-flex justify-content-start from-show mb-2"></label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="col-md-6 text-right d-flex align-items-center"><b>Bill To
                                        :-</b><span class="text-danger hide-t"> *</span></label>
                                <div>
                                    <textarea class="parent-hide form-control biil-to-write" id="billTo" placeholder="Who is this to?(Bill To)"></textarea>
                                    <label class="d-flex justify-content-start biil-to-show mb-2"></label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="col-md-6 text-right d-flex align-items-center"><b>Ship To
                                        :-</b></label>
                                <div>
                                    <textarea class="parent-hide form-control ship-to-write" id="shipTo" placeholder="Ship To (optional)"></textarea>
                                    <label class="d-flex justify-content-start ship-to-show mb-2"></label>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6 row">
                        <div class="form-group">
                            <input type="text" class="form-control invoiceHeading text-danger mb-2"
                                placeholder="Invoice Heading">
                            <h1 class="invoice-title d-flex justify-content-end my-1 text-danger"></h1>
                        </div>
                        <div class="col-md-3">
                        </div>
                        <div class="col-md-9">
                            <div class="form-group row ">
                                <label class="col-md-6 text-right">ID :-</label>
                                <div class="col-md-6">
                                    <input type="text" class="parent-hide form-control-plaintext form-control"
                                        value="101">
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label class="col-md-6 text-right">Date :-</label>
                                <div class="col-md-6">
                                    <input type="date" class="parent-hide form-control-plaintext form-control">
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label class="col-md-6 text-right">Payment Terms :-</label>
                                <div class="col-md-6">
                                    <input type="text" class="parent-hide form-control-plaintext form-control"
                                        placeholder="Payment Terms">
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label class="col-md-6 text-right">Due Date :-</label>
                                <div class="col-md-6">
                                    <input type="date" class="parent-hide form-control-plaintext form-control">
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label class="col-md-6 text-right">PO Number :-</label>
                                <div class="col-md-6">
                                    <input type="text" class="parent-hide form-control-plaintext form-control"
                                        placeholder="PO Number">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- table --}}
                <div class="container">
                    <table>
                        @if ($template == 'quantity')
                            <thead>
                                <tr>
                                    <th style="width: 50%">Item/Service</th>
                                    <th style="width: 10%">Quantity</th>
                                    <th style="width: 10%">Rate</th>
                                    <th style="width: 20%">Amount</th>
                                    <th class="hide-t" style="width: 10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="invoice-items">
                                <tr>
                                    <td><input type="text" placeholder="Description of item/service..."></td>
                                    <td><input type="number" value="0" oninput="calculateAmount(this)"></td>
                                    <td><input type="number" value="0" oninput="calculateAmount(this)"></td>
                                    <td class="amount"></td>
                                    <td class="hide-t"><button onclick="removeLineItem(this)">Remove</button></td>
                                </tr>
                            </tbody>
                        @endif

                        @if ($template == 'hours')
                            <thead>
                                <tr>
                                    <th style="width: 50%">Item/Service</th>
                                    <th style="width: 10%">Hours</th>
                                    <th style="width: 10%">Rate</th>
                                    <th style="width: 20%">Amount</th>
                                    <th class="hide-t" style="width: 10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="invoice-items">
                                <tr>
                                    <td><input type="text" placeholder="Description of item/service..."></td>
                                    <td><input type="number" value="0" oninput="calculateAmount(this)"></td>
                                    <td><input type="number" value="0" oninput="calculateAmount(this)"></td>
                                    <td class="amount"></td>
                                    <td class="hide-t"><button onclick="removeLineItem(this)">Remove</button></td>
                                </tr>
                            </tbody>
                        @endif

                        @if ($template == 'amounts-only')
                            <thead>
                                <tr>
                                    <th style="width: 60%">Item/Service</th>
                                    <th style="width: 30%">Amount</th>
                                    <th class="hide-t" style="width: 10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="invoice-items">
                                <tr>
                                    <td><input type="text" placeholder="Description of item/service..."></td>
                                    <td><input type="number" class="amount" value="0"
                                            oninput="calculateTotalOnlyAmount()"></td>
                                    <td class="hide-t"><button onclick="removeLineItem(this)">Remove</button></td>
                                </tr>
                            </tbody>
                        @endif


                    </table>
                    <button class="hide-t" onclick="addLineItem()">+ Line Item</button>
                </div>
                {{-- table end --}}

                <div class="container-t">
                    <div class="left">
                        <div>
                            <label for="notes" class="d-flex justify-content-start"><b>Notes :-</b></label>
                            <textarea id="notes" class="form-control note-write"
                                placeholder="Notes - any relevant information not already covered"></textarea>
                            <label class="d-flex justify-content-start note-show"></label>
                        </div>
                        <div>
                            <label for="terms" class="d-flex justify-content-start "><b>Terms :-</b></label>
                            <textarea id="terms" class="form-control term-write"
                                placeholder="Terms and conditions - late fees, payment methods, delivery schedule"></textarea>
                            <label class="d-flex justify-content-start term-show"></label>
                        </div>
                    </div>
                    <div class="right">
                        <div class="input-group">
                            <label for="subtotal">Subtotal</label>
                            <span id="subtotal"></span>
                        </div>
                        <div class="input-group">
                            <label for="discount">Discount</label>
                            <input style="width: 100px;" type="number" id="discount" value="0" min="0"
                                max="100" oninput="calculateInvoice()">%
                        </div>
                        <div class="input-group">
                            <label for="tax">Tax</label>
                            <input style="width: 100px;" type="number" id="tax" value="0" min="0"
                                max="100" oninput="calculateInvoice()">%
                        </div>
                        <div class="input-group">
                            <label for="shipping">Shipping</label>
                            <input style="width: 100px;" type="number" id="shipping" value="0" min="0"
                                oninput="calculateInvoice()"><span class="sy"></span>
                        </div>
                        <div class="input-group total">
                            <label for="total">Total</label>
                            <span id="total"></span>
                        </div>
                        <div class="input-group">
                            <label for="amount-paid">Amount Paid</label>
                            <input style="width: 100px;" type="number" id="amount-paid" value="0" min="0"
                                oninput="calculateInvoice()"><span class="sya"></span>
                        </div>
                        <div class="input-group total">
                            <label for="balance-due">Balance Due</label>
                            <span id="balance-due"></span>
                        </div>
                    </div>

                </div>


                {{-- Bank Details,UPI QR code --}}
                <div class="container">
                    <div class="row my-4">
                        {{-- bank details show --}}
                        <div class="col-4 hidden" id="bank-show">
                            <div class="bank-details p-3">
                                <h6 class="bank-details-title">Bank Details</h6>
                                <p><strong>Account Name: </strong>CodeHunger Private Limited</p>
                                <p><strong>Account Number: </strong>124531</p>
                                <p><strong>IFSC: </strong>82H</p>
                                <p><strong>Account Type: </strong>Current</p>
                                <p><strong>Bank: </strong>ICICI</p>
                            </div>
                        </div>
                        {{-- bank details show end --}}
                        {{-- bank details user input --}}
                        <div class="col-4" id="bank-input">
                            <div class="bank-details p-3">
                                <h6 class="bank-details-title">Bank Details</h6>
                                <div class="bank-form-group">
                                    <label for="accountName" class="">Account Name : </label>
                                    <input type="text" id="accountName" placeholder="Enter Account Name">
                                </div>
                                <div class="bank-form-group">
                                    <label for="accountNumber" class="">Account Number : </label>
                                    <input type="text" id="accountNumber" placeholder="Enter Account Number">
                                </div>
                                <div class="bank-form-group">
                                    <label for="ifsc" class="">IFSC : </label>
                                    <input type="text" id="ifsc" placeholder="Enter IFSC">
                                </div>
                                <div class="bank-form-group">
                                    <label for="accountType" class="">Account Type : </label>
                                    <input type="text" id="accountType" placeholder="Enter Account Type">
                                </div>
                                <div class="bank-form-group">
                                    <label for="bank" class="">Bank : </label>
                                    <input type="text" id="bank" placeholder="Enter Bank Name">
                                </div>
                            </div>
                        </div>
                        {{-- bank details user input end --}}

                        {{-- UPI QR code --}}
                        <div class="col-4 ">
                            <div class="mt-3" id="upi-input">
                                <label for="upi-id">Enter UPI ID:</label>
                                <input type="text" id="upi-id" placeholder="example@upi">
                            </div>
                            <div class="hidden mt-3" id="upi-show">
                                <h6 class="text-center">UPI - Scan to Pay</h6>
                                <div id="upi-qrcode"></div>
                                <div id="upi-id-show">
                                    <p><strong>codehunger@2132</strong></p>
                                </div>
                            </div>
                        </div>
                        {{-- UPI QR code End --}}
                        <div class="col-4 mt-5">
                            <div class="authorized-signatory-parent">
                                <div class="authorized-signatory">
                                    <span class="mx-3">+ Add Authorized Signatory (Upload Image)</span>
                                    <input type="file" id="signatoryInput" accept="image/*">
                                    <img id="signatoryImage" alt="Authorized Signatory" style="display: none;">
                                    <button id="removeSignatory" class="remove-signatory" style="display: none;"
                                        aria-label="Remove Signatory">&times;</button>
                                </div>
                                <p class="text-center" id="Authorized-Text">Authorized Signatory</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Bank Details,UPI QR code --}}

            </div>
        @else
            @php
                $currency = "$";
                $template = 'quantity';
            @endphp

            <div class="section-title mt-3">
                <h1>Commercial Invoice Generator: Create Professional Bills in Minutes</h1>
                <p>Generate polished, mobile-friendly invoices instantly with our free commercial invoice generator. Perfect
                    for businesses, freelancers, and professionals who need to create and send bills quickly. Customize
                    templates, add payment details, and download invoices in PDF.</p>
            </div>

            @include('components.ads.default_tools_ads')

            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-sm-12 col-md-12 my-2">
                        <h1>Advanced Commercial Invoice Generator</h1>
                        <p>Our tool helps you create professional invoices with these key features:</p>

                        <h5>Mobile Invoicing</h5>
                        <p>Generate and send invoices from any device, perfect for on-the-go professionals.</p>

                        <h5>Commercial-Grade Templates</h5>
                        <p>Professional designs that make your bills look polished and credible.</p>

                        <h5>Instant Bill Generation</h5>
                        <p>Create complete invoices in seconds with our automated system.</p>

                        <div class="example-features my-3">
                            <h5>Key Benefits for Your Business:</h5>
                            <ul class="list-unstyled">
                                <li><strong>Time-Saving:</strong> Generate bills 10x faster than manual methods</li>
                                <li><strong>Brand Consistency:</strong> Add your logo and brand colors</li>
                                <li><strong>Mobile Access:</strong> Create invoices from anywhere</li>
                                <li><strong>Payment Tracking:</strong> Monitor paid and unpaid invoices</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12 col-md-12 d-flex justify-content-end my-2">
                        <img src="{{ asset('assets/image/freetool/Invoice/invoice-banner.webp') }}" alt="Invoice Image">
                    </div>

                </div>

                @include('components.ads.default_tools_ads')

                <!-- Start Steps Area -->
                <section class="featured-services-area ptb-100 pt-0">
                    <div class="container">
                        <div class="section-title">
                            <h3>How to Use the Invoice Generator</h3>
                        </div>

                        <div class="row">
                            <div class="col-lg-3 col-sm-12 col-md-6">
                                <div class="single-featured-box">
                                    <div class="icon">
                                        <img class="p-1 mb-2" style="height: 50px;"
                                            src="{{ asset('assets/image/freetool/Invoice/s-1-currencies.png') }}" />
                                    </div>
                                    <h5>1.Select Currency</h5>
                                    <p>Choose your currency from the dropdown menu.</p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-12 col-md-6">
                                <div class="single-featured-box">
                                    <div class="icon">
                                        <img class="p-1 mb-2" style="height: 50px;"
                                            src="{{ asset('assets/image/freetool/Invoice/s-2-tap.png') }}" />
                                    </div>
                                    <h5>2.Choose Template</h5>
                                    <p>Pick a template from the list (e.g., Amounts Only, Hours, Quantity). The image and
                                        description
                                        will update accordingly.</p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-12 col-md-6 ">
                                <div class="single-featured-box">
                                    <div class="icon">
                                        <img class="p-2 mb-2" style="height: 50px;"
                                            src="{{ asset('assets/image/freetool/Invoice/s-3-information.png') }}" />
                                    </div>
                                    <h5>3.Template Information</h5>
                                    <p><strong>Amounts Only:</strong> Ideal for invoices that list only the amounts.</p>

                                    <p><strong>Hours:</strong> Suitable for invoicing based on hours worked.</p>

                                    <p><strong>Quantity:</strong> Best for invoices specifying the quantity of items.</p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-12 col-md-6 ">
                                <div class="single-featured-box">
                                    <div class="icon">
                                        <img class="p-2 mb-2" style="height: 50px;"
                                            src="{{ asset('assets/image/freetool/Invoice/s-4-submit.png') }}" />
                                    </div>
                                    <h5 id="Invoice-Calculator">4.Submit</h5>
                                    <p>Click the "Process" button to generate your invoice.</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>
                <!-- End Steps Area -->

                @include('components.ads.default_tools_ads')

                <div class="card-one p-5">
                    <div class="card-body-one">
                        <h1 class="d-flex justify-content-center my-3">Invoice Generator</h1>
                        <form method="POST" action="{{ route('invoice-generator-currency') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="m-2">Select Currency :-</label>
                                <select id="currency" class="form-control" name="currency">
                                    <option value="$">USD ($)</option>
                                    <option value="€">EUR (€)</option>
                                    <option value="¥">JPY (¥)</option>
                                    <option value="£">GBP (£)</option>
                                    <option value="A$">AUD (A$)</option>
                                    <option value="C$">CAD (C$)</option>
                                    <option value="CHF">CHF (₣)</option>
                                    <option value="CNY">CNY (¥)</option>
                                    <option value="₩">KRW (₩)</option>
                                    <option value="₹">INR (₹)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="m-2">Select Template :-</label>
                                <select id="template" class="form-control" name="template"
                                    onchange="updateTemplateImage()">
                                    <option value="amounts-only">Amounts Only</option>
                                    <option value="hours">Hours</option>
                                    <option value="quantity" selected>Quantity</option>
                                </select>
                                <button type="submit" class="btn btn-warning w-100 my-2">Process</button>

                            </div>
                            <!-- Dynamic Message Display -->
                            <div id="templateMessage" class="mb-3" style="font-style: italic; color: #555;">
                                You have selected the "Quantity" template. This template is best suited for invoices where
                                you
                                need
                                to specify the quantity of items.
                            </div>
                            <div>
                                <img id="templateImage"
                                    src="{{ asset('assets/image/freetool/Invoice/amounts-only.png') }}"
                                    alt="Template Image" />
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endif
    </div>

    @include('components.ads.default_tools_ads')

    <section class="why-choose-area my-5">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Invoice Generator</span>
                <h2>Frequently Asked Questions About Commercial Invoicing</h2>
            </div>
            <div class="services-details-overview mt-2">
                <div class="services-details-image wow animate__ animate__fadeInUp animated"
                    style="visibility: visible; animation-name: fadeInUp;">
                    <img src="{{ asset('assets/image/freetool/Invoice/invoice-faq.png') }}" alt="image">
                </div>

                <div class="services-details-desc">
                    <h2>Professional Billing & Invoicing Solutions</h2>
                    <p>Get answers to common questions about generating commercial invoices for your business or freelance
                        work.</p>
                    <div class="services-details-accordion">
                        <ul class="accordion">
                            <li class="accordion-item">
                                <a class="accordion-title active" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    How quickly can I generate an invoice with this tool?
                                </a>
                                <p class="accordion-content show">Our commercial invoice generator creates professional
                                    bills in under 60 seconds. Just fill in your details, customize if needed, and download.
                                </p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I use this for mobile invoicing?
                                </a>
                                <p class="accordion-content">Yes! Our tool is fully responsive and works perfectly on
                                    smartphones and tablets, allowing you to generate invoices from anywhere.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    What makes this a commercial invoice generator?
                                </a>
                                <p class="accordion-content">Unlike basic tools, ours includes commercial features like tax
                                    calculations, payment terms, professional templates, and branding options suitable for
                                    business use.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Can I generate recurring bills for regular clients?
                                </a>
                                <p class="accordion-content">Yes, our tool allows you to save client templates and generate
                                    recurring invoices with just a few clicks, perfect for ongoing contracts.</p>
                            </li>

                            <li class="accordion-item">
                                <a class="accordion-title" href="javascript:void(0)">
                                    <i class="fas fa-plus"></i>
                                    Is there a limit to how many invoices I can generate?
                                </a>
                                <p class="accordion-content">No! Our free commercial invoice generator allows unlimited
                                    invoice creation with no hidden fees or watermarks.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('pages.freetools.carousel')

@endsection

@push('scripts')
    @include('invoicegenerator::invoice.schema-js')

    {{-- src use pdf download --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    {{-- upi qr code create --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>


    <script>
        //select currency
        $(document).ready(function() {
            var currencySelect = document.getElementById('currency');
            currencySelect.style.display = 'block';
            var templateSelect = document.getElementById('template');
            templateSelect.style.display = 'block';
            document.querySelectorAll('.nice-select').forEach(function(element) {
                element.style.display = 'none';
            });
            $.get("https://ipapi.co/json/", function(data) {
                let countryCode = data.country_code;
                let currency;
                switch (countryCode) {
                    case 'US':
                        currency = '$';
                        break;
                    case 'EU':
                        currency = '€';
                        break;
                    case 'JP':
                        currency = '¥';
                        break;
                    case 'GB':
                        currency = '£';
                        break;
                    case 'AU':
                        currency = 'A$';
                        break;
                    case 'CA':
                        currency = 'C$';
                        break;
                    case 'CH':
                        currency = 'CHF';
                        break;
                    case 'CN':
                        currency = 'CNY';
                        break;
                    case 'KR':
                        currency = '₩';
                        break;
                    case 'IN':
                        currency = '₹';
                        break;
                    default:
                        currency = '$';
                }
                $("#currency").val(currency);
                $("#currency").trigger('change');
            }, "json");
        });
        //end select currency

        // TemplateImage
        function updateTemplateImage() {
            const templateSelect = document.getElementById('template');
            const templateImage = document.getElementById('templateImage');
            const templateMessage = document.getElementById('templateMessage');

            const templates = {
                'amounts-only': {
                    image: "{{ asset('assets/image/freetool/Invoice/amounts-only.png') }}",
                    message: 'You have selected the "Amounts Only" template. This template is best for invoices where you only need to specify the total amounts without details like hours or quantity.'
                },
                'hours': {
                    image: "{{ asset('assets/image/freetool/Invoice/hours.png') }}",
                    message: 'You have selected the "Hours" template. This template is ideal for invoicing based on hours worked.'
                },
                'quantity': {
                    image: "{{ asset('assets/image/freetool/Invoice/quantity.png') }}",
                    message: 'You have selected the "Quantity" template. This template is best suited for invoices where you need to specify the quantity of items.'
                }
            };

            // Update the image source based on the selected template
            templateImage.src = templates[templateSelect.value].image;

            // Update the message based on the selected template
            templateMessage.textContent = templates[templateSelect.value].message;
        }

        document.addEventListener('DOMContentLoaded', updateTemplateImage);

        // currency set
        var currencySymbol = "<?php echo $currency; ?>";
        document.querySelector('.amount').textContent = currencySymbol + '00.00';
        document.querySelector('.amount').textContent = currencySymbol + '00.00';
        document.querySelector('#subtotal').textContent = currencySymbol + '00.00';
        document.querySelector('#total').textContent = currencySymbol + '00.00';
        document.querySelector('#balance-due').textContent = currencySymbol + '00.00';
        document.querySelector('.sy').textContent = currencySymbol;
        document.querySelector('.sya').textContent = currencySymbol;


        //upload logo
        document.getElementById('logoInput').addEventListener('change', function(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const logoImage = document.getElementById('logoImage');
                    logoImage.src = e.target.result;
                    logoImage.style.display = 'block';
                    document.querySelector('.invoice-logo span').style.display = 'none';
                    document.getElementById('logoInput').style.display = 'none';
                    document.getElementById('removeLogo').style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        });

        document.getElementById('removeLogo').addEventListener('click', function() {
            document.getElementById('logoImage').style.display = 'none';
            document.querySelector('.invoice-logo span').style.display = 'block';
            document.getElementById('logoInput').style.display = 'block';
            this.style.display = 'none';
            document.getElementById('logoInput').value = '';
        });
        //end upload logo


        // item table update in row amount
        function calculateAmount(element) {
            const row = element.parentElement.parentElement;
            const quantity = row.querySelectorAll('input[type="number"]')[0].value;
            const rate = row.querySelectorAll('input[type="number"]')[1].value;
            const amount = row.querySelector('.amount');
            const total = quantity * rate;
            amount.textContent = currencySymbol + total.toFixed(2);
            calculateTotalAmount();
        }


        var template = "<?php echo $template; ?>";


        //add item line
        function addLineItem() {
            const table = document.getElementById('invoice-items');
            const newRow = document.createElement('tr');

            if (template == 'hours' || template == 'quantity') {
                newRow.innerHTML = `
            <td><input type="text" placeholder="Description of item/service..."></td>
            <td><input type="number" value="0" oninput="calculateAmount(this)"></td>
            <td><input type="number" value="0" oninput="calculateAmount(this)"></td>
            <td class="amount">${currencySymbol}00.00</td>
            <td class="hide-t"><button onclick="removeLineItem(this)">Remove</button></td>
            `;
            }
            if (template == 'amounts-only') {
                newRow.innerHTML = `
            <td><input type="text" placeholder="Description of item/service..."></td>
            <td><input type="number" class="amount" value="0" oninput="calculateTotalOnlyAmount()"></td>
            <td class="hide-t"><button onclick="removeLineItem(this)">Remove</button></td>
            `;
            }

            table.appendChild(newRow);
        }

        //remove item line
        function removeLineItem(button) {
            const row = button.parentElement.parentElement;
            row.remove();


            if (template == 'hours' || template == 'quantity') {
                calculateTotalAmount();
            }
            if (template == 'amounts-only') {
                calculateTotalOnlyAmount();
            }
        }

        if (template == 'hours' || template == 'quantity') {
            document.addEventListener('DOMContentLoaded', calculateTotalAmount);
        }
        if (template == 'amounts-only') {
            document.addEventListener('DOMContentLoaded', calculateTotalOnlyAmount);
        }


        //item subtotal count
        function calculateTotalAmount() {
            const amounts = document.querySelectorAll('.amount');
            let totalAmount = 0;
            amounts.forEach(amount => {
                totalAmount += parseFloat(amount.textContent.replace(currencySymbol, ''));
            });
            document.getElementById('subtotal').textContent = currencySymbol + totalAmount.toFixed(2);
            calculateInvoice();
        }

        function calculateTotalOnlyAmount() {
            const amounts = document.querySelectorAll('.amount');
            var totalAmount = 0;
            amounts.forEach(amount => {
                totalAmount += parseFloat(amount.value)
            });

            document.getElementById('subtotal').textContent = currencySymbol + totalAmount;
            calculateInvoice();
        }
        // total calculate
        function calculateInvoice() {

            let subtotalText = document.getElementById('subtotal').textContent;
            let amountValue = parseFloat(subtotalText.replace(currencySymbol, ""));
            const subtotal = amountValue;
            const discountInput = document.getElementById('discount');
            const taxInput = document.getElementById('tax');
            const shippingInput = document.getElementById('shipping');
            const amountPaidInput = document.getElementById('amount-paid');
            const totalSpan = document.getElementById('total');
            const balanceDueSpan = document.getElementById('balance-due');


            const discount = (subtotal * (discountInput.value / 100));
            const tax = (subtotal * (taxInput.value / 100));
            const shipping = parseFloat(shippingInput.value);
            const amountPaid = parseFloat(amountPaidInput.value);

            const total = subtotal - discount + tax + shipping;
            const balanceDue = total - amountPaid;

            totalSpan.textContent = currencySymbol + total.toFixed(2);
            balanceDueSpan.textContent = currencySymbol + balanceDue.toFixed(2);

        }
        //end calculate
        //this function use enter filed in text this store in p tag
        function updateContent(inputSelector, outputSelector) {
            document.querySelectorAll(inputSelector).forEach(function(element) {
                element.addEventListener('input', function() {
                    document.querySelector(outputSelector).textContent = this.value;
                });
            });
        }
        updateContent('.note-write', '.note-show');
        updateContent('.term-write', '.term-show');
        updateContent('.from-write', '.from-show');
        updateContent('.biil-to-write', '.biil-to-show');
        updateContent('.ship-to-write', '.ship-to-show');
        updateContent('.invoiceHeading', '.invoice-title');
        //this use enter filed in text this store in p tag.this p tag hide on invoice
        document.querySelectorAll('.invoice-title,.note-show,.term-show,.from-show,.biil-to-show,.ship-to-show').forEach(
            function(element) {
                element.classList.add('hidden');
            });

        // this print time is hide(show on user download or pdf time)
        function hideEmptyFields() {

            inputHideBankDetails();
            inputHideUPIQrCode();
            inputHideAuthorized();

            document.getElementById('invoice').classList.add('hide-borders');
            //this function use enter filed in text this store in p tag is hide

            document.getElementById('invoice').classList.remove('card');


            document.querySelectorAll('.invoiceHeading,.note-write,.term-write,.from-write,.biil-to-write,.ship-to-write')
                .forEach(function(element) {
                    element.classList.add('hidden');
                });

            //this use enter filed in text this store in p tag.this p tag show in pdf on invoice
            document.querySelectorAll('.invoice-title,.note-show,.term-show,.from-show,.biil-to-show,.ship-to-show')
                .forEach(function(element) {
                    element.classList.remove('hidden');
                });

            const inputs = document.querySelectorAll('#invoice input, #invoice textarea');
            const inputparent = document.querySelectorAll('.parent-hide');
            const hideTElements = document.querySelectorAll('.hide-t');

            inputs.forEach(input => {
                if (!input.value) {
                    input.parentElement.style.display = 'none';
                }
            });
            inputparent.forEach(input => {
                if (!input.value) {
                    input.parentElement.parentElement.style.display = 'none';
                }
            });
            hideTElements.forEach(element => {
                element.style.display = 'none';
            });

        }

        // this print after show (input filed)
        function showHiddenFields() {

            inputShowBankDetails();
            inputShowUPIQrCode();
            inputShowAuthorized();

            document.getElementById('invoice').classList.remove('hide-borders');
            document.getElementById('invoice').classList.add('card');


            document.querySelectorAll('.invoiceHeading,.note-write,.term-write,.from-write,.biil-to-write,.ship-to-write')
                .forEach(function(element) {
                    element.classList.remove('hidden');
                });
            document.querySelectorAll('.invoice-title,.note-show,.term-show,.from-show,.biil-to-show,.ship-to-show')
                .forEach(function(element) {
                    element.classList.add('hidden');
                });

            const inputs = document.querySelectorAll('#invoice input, #invoice textarea');
            const inputparent = document.querySelectorAll('.parent-hide');
            const hideTElements = document.querySelectorAll('.hide-t');

            inputs.forEach(input => {
                input.parentElement.style.display = '';
            });
            inputparent.forEach(input => {
                if (!input.value) {
                    input.parentElement.parentElement.style.display = '';
                }
            });
            hideTElements.forEach(element => {
                element.style.display = '';
            });
        }

        //require this filed
        function validateFields() {
            const items = document.querySelectorAll('#invoice-items tr');
            const fromField = document.getElementById('from');
            const billToField = document.getElementById('billTo');
            const from = fromField.value.trim();
            const billTo = billToField.value.trim();

            let isValid = true;
            let errorMessage = '';

            var descriptionOneMess = 1;
            var quantityOneMess = rateOneMess = 1
            var amountOneMess = 1;




            items.forEach(item => {
                const descriptionField = item.querySelector('td input[type="text"]');
                const description = descriptionField.value.trim();

                //Description of item/service Filed
                if (!description) {
                    isValid = false;
                    descriptionField.style.border = '2px solid red';
                    if (descriptionOneMess === 1) {
                        errorMessage +=
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">Description of item/service is required.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                        descriptionOneMess = 0;
                    }
                } else {
                    descriptionField.style.border = '';
                }

                //hours or quantity filed
                if (template == 'hours' || template == 'quantity') {
                    const quantityField = item.querySelector('td input[type="number"]');
                    const rateField = item.querySelectorAll('td input[type="number"]')[1];

                    const quantity = quantityField.value.trim();
                    const rate = rateField.value.trim();


                    if (!quantity) {
                        isValid = false;
                        quantityField.style.border = '2px solid red';


                        var erroStrHQ = (template == 'hours') ? 'Hours' : 'Quantity';

                        if (quantityOneMess === 1) {
                            errorMessage +=
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                erroStrHQ +
                                ' is required.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                            quantityOneMess = 0;
                        }
                    } else {
                        quantityField.style.border = '';
                    }

                    if (!rate) {
                        isValid = false;
                        rateField.style.border = '2px solid red';
                        if (rateOneMess === 1) {
                            errorMessage +=
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">Rate is required.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                            rateOneMess = 0;
                        }
                    } else {
                        rateField.style.border = '';
                    }

                }
                //amounts-only filed
                if (template == 'amounts-only') {
                    const amountField = item.querySelector('td input[type="number"]');
                    const amount = amountField.value.trim();

                    if (!amount) {
                        isValid = false;
                        amountField.style.border = '2px solid red';
                        if (amountOneMess === 1) {
                            errorMessage +=
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">Amount is required.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                            amountOneMess = 0;
                        }
                    } else {
                        amountField.style.border = '';
                    }
                }
            });

            if (!from) {
                isValid = false;
                fromField.style.border = '2px solid red';
                errorMessage +=
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">From field is required.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } else {
                fromField.style.border = '';
            }

            if (!billTo) {
                isValid = false;
                billToField.style.border = '2px solid red';
                errorMessage +=
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">Bill To field is required.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } else {
                billToField.style.border = '';
            }

            const errorMessageDiv = document.getElementById('ErrorMessage');
            errorMessageDiv.innerHTML = errorMessage;

            return isValid;
        }


        // Function to download PDF
        async function downloadPDF() {
            if (!validateFields()) {
                return;
            }

            document.getElementById('LoadSpinner').style.display = 'block';
            document.body.style.background = '#eee';
            document.body.style.cursor = 'not-allowed';

            hideEmptyFields();
            const invoice = document.getElementById('invoice');
            const canvas = await html2canvas(invoice);
            const imgData = canvas.toDataURL('image/png');

            const {
                jsPDF
            } = window.jspdf;
            const pdf = new jsPDF('p', 'pt', 'a4');
            const imgProps = pdf.getImageProperties(imgData);
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

            pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
            pdf.save('invoice.pdf');

            document.getElementById('LoadSpinner').style.display = 'none';
            document.body.style.background = '';
            document.body.style.cursor = '';

            showHiddenFields();
        }
        document.getElementById('downloadInvoice').addEventListener('click', downloadPDF);

        document.getElementById('sendEmailButton').addEventListener('click', function() {
            document.getElementById('emailModal').style.display = 'block';
        });
        document.getElementById('closeemailModal').addEventListener('click', function() {
            document.getElementById('emailModal').style.display = 'none';
        });
        document.getElementById('btncloseemailModal').addEventListener('click', function() {
            document.getElementById('emailModal').style.display = 'none';
        });




        document.getElementById('emailForm').addEventListener('submit', function(event) {
            document.getElementById('emailModal').style.display = 'none';

            event.preventDefault();

            const senderEmailField = document.getElementById('senderEmail');
            const senderEmail = senderEmailField.value;
            const existingAlertsenderEmail = senderEmailField.nextElementSibling;
            if (existingAlertsenderEmail) {
                existingAlertsenderEmail.remove();
                senderEmailField.style.border = '1px solid #eeeeee';
            }

            const recipientEmailField = document.getElementById('recipientEmail');
            const recipientEmail = recipientEmailField.value;
            const existingAlertrecipientEmail = recipientEmailField.nextElementSibling;
            if (existingAlertrecipientEmail) {
                existingAlertrecipientEmail.remove();
                recipientEmailField.style.border = '1px solid #eeeeee';
            }

            const subjectEmailField = document.getElementById('subjectEmail');
            const subjectEmail = subjectEmailField.value;
            const existingAlertsubjectEmail = subjectEmailField.nextElementSibling;
            if (existingAlertsubjectEmail) {
                existingAlertsubjectEmail.remove();
                subjectEmailField.style.border = '1px solid #eeeeee';
            }

            const emailMessageField = document.getElementById('emailMessage');
            const emailMessage = emailMessageField.value;

            if (!senderEmail || !recipientEmail || !subjectEmail) {
                document.getElementById('emailModal').style.display = 'block';


                if (!senderEmail) {
                    const existingAlert = senderEmailField.nextElementSibling;
                    if (existingAlert) {
                        existingAlert.remove();
                    }
                    if (existingAlert && existingAlert.classList.contains('alert')) {
                        existingAlert.remove();
                    }
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'text-danger m-1';
                    alertDiv.innerHTML = 'Sender Email To field is required.';
                    senderEmailField.parentNode.insertBefore(alertDiv, senderEmailField.nextSibling);
                    senderEmailField.style.border = '2px solid red';
                }

                if (!recipientEmail) {
                    const existingAlert = recipientEmailField.nextElementSibling;
                    if (existingAlert) {
                        existingAlert.remove();
                    }
                    if (existingAlert && existingAlert.classList.contains('alert')) {
                        existingAlert.remove();
                    }
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'text-danger m-1';
                    alertDiv.innerHTML = 'Recipient Email To field is required.';
                    recipientEmailField.parentNode.insertBefore(alertDiv, recipientEmailField.nextSibling);
                    recipientEmailField.style.border = '2px solid red';
                }
                if (!subjectEmail) {
                    const existingAlert = subjectEmailField.nextElementSibling;
                    if (existingAlert) {
                        existingAlert.remove();
                    }
                    if (existingAlert && existingAlert.classList.contains('alert')) {
                        existingAlert.remove();
                    }
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'text-danger m-1';
                    alertDiv.innerHTML = 'Subject Message To field is required.';
                    subjectEmailField.parentNode.insertBefore(alertDiv, subjectEmailField.nextSibling);
                    subjectEmailField.style.border = '2px solid red';
                }
                return;
            }



            // Validate fields and create the PDF
            if (!validateFields()) {
                document.getElementById('loadingSpinner').style.display = 'none';
                document.getElementById('submitButton').disabled = false;
                document.body.style.background = '';
                document.body.style.cursor = '';
                return;
            }
            // Show the spinner
            document.getElementById('loadingSpinner').style.display = 'block';
            document.getElementById('submitButton').disabled = true;
            document.body.style.background = '#eee';
            document.body.style.cursor = 'not-allowed';
            hideEmptyFields();
            const invoice = document.getElementById('invoice');
            html2canvas(invoice).then(canvas => {
                const imgData = canvas.toDataURL('image/png');

                const {
                    jsPDF
                } = window.jspdf;
                const pdf = new jsPDF('p', 'pt', 'a4');
                const imgProps = pdf.getImageProperties(imgData);
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                const pdfBlob = pdf.output('blob');
                // console.log('PDF Blob:', pdfBlob);


                const formData = new FormData();
                formData.append('senderEmail', senderEmail);
                formData.append('recipientEmail', recipientEmail);
                formData.append('subject', subjectEmail);
                formData.append('emailMessage', emailMessage);
                formData.append('invoicePdf', pdfBlob, 'invoice.pdf');


                // formData.forEach((value, key) => {
                //     console.log(key + ": " + value);
                // });
                // for (const [key, value] of formData.entries()) {
                //     console.log(key, value);
                // }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                var url = "{{ route('send.invoice.email') }}";
                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#successModal').modal('show');
                        document.getElementById('emailModal').style.display = 'none';

                        document.getElementById("successMessageEmail").innerText = response
                            .message;
                        document.getElementById("senderEmailMess").innerText = "Sender :- " +
                            response.senderEmail;
                        document.getElementById("recipientEmailMess").innerText =
                            "Receiver :- " + response.recipientEmail;
                        document.getElementById("subjectMess").innerText = "Subject :- " +
                            response.subject;
                        if (response.emailMessage != null) {
                            document.getElementById("emailMessageMess").innerText =
                                "email Message :-" + response.emailMessage;
                        }

                        // Hide spinner
                        document.getElementById('loadingSpinner').style.display = 'none';
                        document.getElementById('submitButton').disabled = false;
                        document.body.style.background = '';
                        document.body.style.cursor = '';
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log('Error:', jqXHR.responseText);
                        console.log('Status:', textStatus);
                        console.log('Error Thrown:', errorThrown);

                        // Hide spinner
                        document.getElementById('loadingSpinner').style.display = 'none';
                        document.getElementById('submitButton').disabled = false;
                        document.body.style.background = '';
                        document.body.style.cursor = '';


                        // Optionally, show an error message or handle the error
                        alert('There was an error sending the email. Please try again.');
                    }
                });
            });
            showHiddenFields();
        });


        // bank details input hide
        function inputHideBankDetails() {
            const bankInput = document.getElementById('bank-input');
            bankInput.classList.add('hidden');

            const accountNameInput = document.getElementById('accountName');
            const accountNumberInput = document.getElementById('accountNumber');
            const ifscInput = document.getElementById('ifsc');
            const accountTypeInput = document.getElementById('accountType');
            const bankInputData = document.getElementById('bank');

            var bankDetailsDiv = document.querySelector('.bank-details');

            bankDetailsDiv.innerHTML = "";

            if (accountNameInput.value || accountNumberInput.value || ifscInput.value || accountTypeInput.value ||
                bankInputData.value) {
                const bankShow = document.getElementById('bank-show');
                bankShow.classList.remove('hidden');
                bankDetailsDiv.innerHTML += `<h6 class="bank-details-title">Bank Details</h6>`;
            }
            if (accountNameInput.value) {
                bankDetailsDiv.innerHTML += `<p><strong>Account Name: </strong>${accountNameInput.value}</p>`;
            }
            if (accountNumberInput.value) {
                bankDetailsDiv.innerHTML += `<p><strong>Account Number: </strong>${accountNumberInput.value}</p>`;
            }
            if (ifscInput.value) {
                bankDetailsDiv.innerHTML += `<p><strong>IFSC: </strong>${ifscInput.value}</p>`;
            }
            if (accountTypeInput.value) {
                bankDetailsDiv.innerHTML += `<p><strong>Account Type: </strong>${accountTypeInput.value}</p>`;
            }
            if (bankInputData.value) {
                bankDetailsDiv.innerHTML += `<p><strong>Bank: </strong>${bankInputData.value}</p>`;
            }
        }
        //bank details input show
        function inputShowBankDetails() {
            const bankInput = document.getElementById('bank-input');
            const bankShow = document.getElementById('bank-show');

            bankShow.classList.add('hidden');
            bankInput.classList.remove('hidden');
        }
        //bank details end

        // upi qr code
        function inputShowUPIQrCode() {
            const upiInput = document.getElementById('upi-input');
            const upiShow = document.getElementById('upi-show');
            upiShow.classList.add('hidden');
            upiInput.classList.remove('hidden');
        }

        function inputHideUPIQrCode() {
            const upiShow = document.getElementById('upi-show');
            const upiInput = document.getElementById('upi-input');
            upiInput.classList.add('hidden');
            var upiId = document.getElementById("upi-id").value;
            if (upiId) {
                upiShow.classList.remove('hidden');
                var upiString = `upi://pay?pa=${upiId}`;
                document.getElementById("upi-qrcode").innerHTML = "";
                var qrcode = new QRCode(document.getElementById("upi-qrcode"), {
                    text: upiString,
                    width: 100,
                    height: 100
                });
                document.getElementById("upi-id-show").innerHTML = `<p><strong>${upiId}</strong></p>`;
            }
        }
        // upi qr code end

        // Upload Authorized Signatory
        document.getElementById('signatoryInput').addEventListener('change', function(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const signatoryImage = document.getElementById('signatoryImage');
                    signatoryImage.src = e.target.result;
                    signatoryImage.style.display = 'block';
                    document.querySelector('.authorized-signatory span').style.display = 'none';
                    document.getElementById('signatoryInput').style.display = 'none';
                    document.getElementById('removeSignatory').style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        });

        document.getElementById('removeSignatory').addEventListener('click', function() {
            document.getElementById('signatoryImage').style.display = 'none';
            document.querySelector('.authorized-signatory span').style.display = 'block';
            document.getElementById('signatoryInput').style.display = 'block';
            this.style.display = 'none';
            document.getElementById('signatoryInput').value = '';
        });

        function inputShowAuthorized() {
            document.getElementById('Authorized-Text').style.display = "block";
        }

        function inputHideAuthorized() {
            if (!document.getElementById('signatoryInput').value) {
                document.getElementById('Authorized-Text').style.display = "none";
            }
        }

        // End upload Authorized Signatory
    </script>
@endpush
