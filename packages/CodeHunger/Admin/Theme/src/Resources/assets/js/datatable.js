//loaded datatable directly from the module
require('datatables.net-bs5');

//added simple bar directly from the theme file
require('./datatable-bootstrap-5.js');

require('./datatable-responsive.js');

//load datatable globally
$(function() {
    $("#datatable").DataTable({responsive:!0});
});
