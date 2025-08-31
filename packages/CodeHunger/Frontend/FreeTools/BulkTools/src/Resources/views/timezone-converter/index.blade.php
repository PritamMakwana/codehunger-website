@extends('layouts.app')
@inject('adService', 'App\Services\AdService')

@push('styles')
    <style>
        .converter-container {
            max-width: 600px;
            margin: auto;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .converter-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .converter-form label {
            font-weight: bold;
        }

        .converter-form .form-control,
        .converter-form .btn {
            margin-bottom: 10px;
        }

        .converter-results {
            text-align: center;
            margin-top: 20px;
        }

        .converter-results h2 {
            display: inline;
            margin-right: 5px;
        }

        .converter-results p {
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
    </style>
@endpush

@section('content')
    @include('layouts.title')

    <div class="section-title mt-3">
        <h1>Timezone Converter</h1>
        <p>Convert time between different time zones with our free online Timezone Converter tool. Enter the time and select
            the time zones to get instant results.</p>
    </div>

    @include('components.ads.default_tools_ads')


    <div class="container my-5">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 my-1">
                <div class="converter-container">
                    <h1 class="converter-header">Timezone Converter</h1>
                    <div id="directives" class="converter-form">
                        <div class="form-group">
                            <label for="time">Time (HH:MM)</label>
                            <input class="form-control" id="time" name="time" type="text" placeholder="HH:MM" />
                        </div>
                        <div class="form-group">
                            <label for="am-pm">AM/PM</label>
                            <select class="form-control" id="am-pm" name="am-pm">
                                <option value="AM">AM</option>
                                <option value="PM">PM</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="from-timezone">From Timezone</label>
                            <select class="form-control" id="from-timezone" name="from-timezone">
                                <!-- Add options for all available timezones -->
                                @foreach (timezone_identifiers_list() as $timezone)
                                    <option value="{{ $timezone }}">{{ $timezone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="to-timezone">To Timezone</label>
                            <select class="form-control" id="to-timezone" name="to-timezone">
                                <!-- Add options for all available timezones -->
                                @foreach (timezone_identifiers_list() as $timezone)
                                    <option value="{{ $timezone }}">{{ $timezone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" class="btn btn-danger w-100 mt-3" onclick="convertTimezone()">Convert
                            Time</button>
                    </div>
                </div>
                <div class="converter-results">
                    <h2>Converted Time: <span id="converted-datetime">N/A</span></h2>
                </div>
            </div>
        </div>
    </div>

    @include('components.ads.default_tools_ads')

    @push('scripts')
        <script>
            function convertTimezone() {
                const time = $('#time').val();
                const amPm = $('#am-pm').val();
                const fromTimezone = $('#from-timezone').val();
                const toTimezone = $('#to-timezone').val();

                if (time && amPm && fromTimezone && toTimezone) {
                    let [hours, minutes] = time.split(':');
                    hours = parseInt(hours);
                    if (amPm === 'PM' && hours < 12) {
                        hours += 12;
                    } else if (amPm === 'AM' && hours === 12) {
                        hours = 0;
                    }

                    const date = new Date();
                    date.setHours(hours);
                    date.setMinutes(minutes);

                    const fromDateString = date.toLocaleString('en-US', {
                        timeZone: fromTimezone
                    });
                    const toDate = new Date(fromDateString);
                    const toDateString = toDate.toLocaleString('en-US', {
                        timeZone: toTimezone
                    });

                    $('#converted-datetime').text(toDateString);
                } else {
                    $('#converted-datetime').text('N/A');
                }
            }
        </script>
    @endpush
@endsection
