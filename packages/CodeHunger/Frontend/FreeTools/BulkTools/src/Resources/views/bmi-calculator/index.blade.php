@extends('layouts.app')
@inject('adService', 'App\Services\AdService')

@push('styles')
    <style>
        .calculator-container {
            max-width: 600px;
            margin: auto;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .calculator-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .calculator-form label {
            font-weight: bold;
        }

        .calculator-form .form-control,
        .calculator-form .btn {
            margin-bottom: 10px;
        }

        .calculator-results {
            text-align: center;
            margin-top: 20px;
        }

        .calculator-results h2 {
            display: inline;
            margin-right: 5px;
        }

        .calculator-results p {
            margin-top: -10px;
        }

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

        .single-featured-box {
            height: 85%;
            text-align: center;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f8f9fa;
        }

        .single-featured-box .icon-placeholder {
            font-size: 50px;
            color: #dc133b;
            margin-bottom: 10px;
        }
    </style>
@endpush

@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Free BMI Calculator: Calculate Your Body Mass Index</h1>
        <p>Effortlessly calculate your BMI with our free online BMI calculator. Enter your height and weight to determine
            your BMI and understand your health status. Ideal for individuals looking to manage their health and fitness.
            Simplify your BMI calculations today!</p>
    </div>

    @include('components.ads.default_tools_ads')

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="calculator-container">
                    <h1 class="calculator-header">BMI Calculator</h1>
                    <div id="directives" class="calculator-form">
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                            <div class="invalid-feedback">Please select your gender.</div>
                        </div>

                        <div class="form-group">
                            <label for="age">Age</label>
                            <input class="form-control" id="age" name="age" type="number" min="0"
                                required />
                            <div class="invalid-feedback">Please enter a valid age.</div>
                        </div>

                        <div class="form-group">
                            <label for="height-feet">Height (feet)</label>
                            <input class="form-control" id="height-feet" name="height-feet" type="number" step="1"
                                min="0" required />
                            <div class="invalid-feedback">Please enter a valid height in feet.</div>
                        </div>

                        <div class="form-group">
                            <label for="height-inches">Height (inches)</label>
                            <input class="form-control" id="height-inches" name="height-inches" type="number"
                                step="1" min="0" required />
                            <div class="invalid-feedback">Please enter a valid height in inches.</div>
                        </div>

                        <div class="form-group">
                            <label for="weight">Weight</label>
                            <input class="form-control" id="weight" name="weight" type="number" step="0.1"
                                min="0" required />
                            <div class="invalid-feedback">Please enter a valid weight.</div>
                        </div>

                        <div class="form-group">
                            <label for="weight-unit">Weight Unit</label>
                            <select class="form-control" id="weight-unit" name="weight-unit" required>
                                <option value="kg">Kilograms</option>
                                <option value="lbs">Pounds</option>
                            </select>
                            <div class="invalid-feedback">Please select a weight unit.</div>
                        </div>

                        <button type="button" class="btn btn-danger w-100" onclick="calculateBMI()">Calculate BMI</button>
                    </div>
                </div>
                <div class="calculator-results">
                    <h2>BMI: <span id="bmi-result">0</span></h2>
                    <p id="bmi-category">Category: N/A</p>
                    <p id="bmi-tips" class="mt-3"></p>
                    <p class="mt-3"><strong>Formula used:</strong> BMI = weight (kg) / height (m)^2</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 my-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-center mb-1">
                        <h3 class="my-1 ">Benefits of BMI Calculator</h3>
                    </div>
                    <div class="m-3">
                        <h6><strong>Health Awareness: </strong></h6>
                        <p>The BMI Calculator helps you understand your body mass index, which is a key indicator of your
                            overall health. Knowing your BMI can help you make informed decisions about your diet and
                            exercise routine.</p>
                        <h6><strong>Easy to Use: </strong></h6>
                        <p>With a simple interface, the BMI Calculator is user-friendly and accessible to everyone. Just
                            enter your height and weight to get instant results.</p>
                        <h6><strong>Quick Results: </strong></h6>
                        <p>The BMI Calculator provides immediate feedback, allowing you to quickly assess your health status
                            and take necessary actions.</p>
                        <h6><strong>Accurate Calculations: </strong></h6>
                        <p>Our BMI Calculator uses a standard formula to ensure accurate calculations, helping you to trust
                            the results and plan your health goals accordingly.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')
    @push('scripts')
        @include('incometax-calculator::schema-js')
        <script>
            function calculateBMI() {
                const gender = $('#gender').val();
                const age = parseInt($('#age').val()) || 0;
                const heightFeet = parseFloat($('#height-feet').val()) || 0;
                const heightInches = parseFloat($('#height-inches').val()) || 0;
                const weight = parseFloat($('#weight').val()) || 0;
                const weightUnit = $('#weight-unit').val();

                if (heightFeet > 0 || heightInches > 0 && weight > 0) {
                    // Convert height to meters
                    const heightInMeters = ((heightFeet * 12) + heightInches) * 0.0254;

                    // Convert weight to kilograms if necessary
                    const weightInKg = weightUnit === 'lbs' ? weight * 0.453592 : weight;

                    const bmi = weightInKg / (heightInMeters * heightInMeters);
                    let category = '';
                    let tips = '';

                    if (bmi < 18.5) {
                        category = 'Underweight';
                        tips = 'Consider eating more nutritious food and consult a healthcare provider.';
                    } else if (bmi >= 18.5 && bmi < 24.9) {
                        category = 'Normal weight';
                        tips = 'Maintain your current lifestyle to stay healthy.';
                    } else if (bmi >= 25 && bmi < 29.9) {
                        category = 'Overweight';
                        tips = 'Consider a balanced diet and regular exercise.';
                    } else {
                        category = 'Obesity';
                        tips = 'Consult a healthcare provider for a personalized health plan.';
                    }

                    if (age < 18) {
                        tips +=
                            ' As you are under 18, it is important to consult with a healthcare provider for personalized advice.';
                    } else if (age >= 65) {
                        tips +=
                            ' As you are 65 or older, it is important to maintain a healthy lifestyle and consult with a healthcare provider regularly.';
                    }

                    $('#bmi-result').text(bmi.toFixed(2));
                    $('#bmi-category').text('Category: ' + category);
                    $('#bmi-tips').text(tips);
                } else {
                    $('#bmi-result').text('0');
                    $('#bmi-category').text('Category: N/A');
                    $('#bmi-tips').text('');
                }
            }

            // Form validation
            (function() {
                'use strict';
                window.addEventListener('load', function() {
                    var forms = document.getElementsByClassName('calculator-form');
                    var validation = Array.prototype.filter.call(forms, function(form) {
                        form.addEventListener('submit', function(event) {
                            if (form.checkValidity() === false) {
                                event.preventDefault();
                                event.stopPropagation();
                            }
                            form.classList.add('was-validated');
                        }, false);
                    });
                }, false);
            })();
        </script>
    @endpush
@endsection
