"use strict";

window.errorAlert = function (message = '') {
    if (message == '') {
        var message = 'Something Went Wrong!'
    }
    var notyf = new Notyf({
        position: {
            x: 'right',
            y: 'top'
        },
        dismissible: true,
        duration: 5000,
    });
    notyf.error(message);
}

window.successAlert = function (message = '') {
    if (message == '') {
        var message = 'Sucessfully Completed!'
    }
    var notyf = new Notyf({
        position: {
            x: 'right',
            y: 'top'
        },
        dismissible: true,
        duration: 5000,
    });
    notyf.success('{{ $message }}');
}
