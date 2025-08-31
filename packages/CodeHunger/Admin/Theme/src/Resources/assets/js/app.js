//setting up jquery globally
global.$ = global.jQuery = require('jquery');

//global feather icon settings
import feather from "feather-icons";
document.addEventListener("DOMContentLoaded", () => {
    feather.replace();
});
window.feather = feather;

//global added popper 
import {
    createPopper
} from '@popperjs/core';
window.createPopper = createPopper;

//added bootstrap bundle directly from the theme file
import * as bootstrap from "bootstrap";

// Bootstrap
// Note: If you want to make bootstrap globally available, e.g. for using `bootstrap.modal`
window.bootstrap = bootstrap;

//added simple bar directly from the theme file
require('./simplebar.min.js');

require('select2');

//added quill globally for the admin
require('./quill.js');
window.Quill = require('Quill');

//added quill flatpick for the admin
import flatpckr from 'flatpickr';
window.flatpckr = flatpckr;

//global apex chart
import ApexCharts from 'apexcharts'
window.ApexCharts = ApexCharts;

//added char js directly from the theme file
require('./chart.js');

//loaded tippy from node modules
import tippy from 'tippy.js';
window.tippy = tippy;
import 'tippy.js/dist/tippy.css';

//loaded tooltip from node modules
require('./tooltip');

//loaded datatable from node modules
require('./datatable');

//Contact Global require js
require('./global');

$(function () {
    $('#data-table').DataTable(); 
});

//toast notification
import {
    Notyf
} from 'notyf';
window.Notyf = Notyf;

//add your custom js here
require('./custom');

//loaded sweetalert from node modules
window.Swal = require('sweetalert2');

//theme JS code
require('./theme.min.js');
