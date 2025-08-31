/*==============================================================*/
// Aronix Contact Form  JS
/*==============================================================*/
(function ($) {
    "use strict"; // Start of use strict
    $("#contactForm").validator().on("submit", function (event) {
        if (event.isDefaultPrevented()) {
            // handle the invalid form...
            formError();
            submitMSG(false, "Did you fill in the form properly?");
        } else {
              // Check if subject is selected
              var msg_subject = $("#msg_subject").val();
              if (msg_subject === "") {
                  formError();
                  submitMSG(false, "Please choose a subject.");
                  event.preventDefault(); // Prevent form submission
              } else {
                  // everything looks good!
                  event.preventDefault();
                  submitForm();
              }
            }
    });


    function submitForm(){
        // Initiate Variables With Form Content
        var name = $("#name").val();
        var email = $("#email").val();
        var msg_subject = $("#msg_subject").val();
        var phone_number = $("#phone_number").val();
        var message = $("#message").val();

        $.ajaxSetup({
            headers: {
              'X-CSRF-Token': $('meta[name="_token"]').attr('content')
            }
          });
        $.ajax({
            type: "POST",
            url: "save-contact-info",
            data: "name=" + name + "&email=" + email + "&msg_subject=" + msg_subject + "&phone_number=" + phone_number + "&message=" + message,
            beforeSend: function () {
                $("button[type='submit']").addClass("disabled").text("Sending...");
            },
            success : function(text){
                $("button[type='submit']").removeClass("disabled").text("Send Message");
                // console.log(text);
                if (text.success == "success"){
                    Swal.fire({
                        title: 'Thank You! 😊',
                        text: 'Your request has been submitted successfully! We will reach you soon.',
                        icon: 'success',
                        timer: 5000,
                        showConfirmButton: false
                    });
                    formSuccess();
                } else {
                    formError();
                    submitMSG(false,text);
                }
            },
            error: function (xhr, status, error) {
                // Handle error response
                console.log(xhr.responseText);
                Swal.fire({
                    title: 'Oops! 😔',
                    text: 'Something went wrong. Please contact us for support.',
                    icon: 'error',
                    confirmButtonText: 'Okay'
                });
                $("button[type='submit']").removeClass("disabled").text("Send Message");
            },
            complete: function () {
                // Hide loading animation
                $("button[type='submit']").removeClass("disabled").text("Send Message");
            }
        });
    }

    function formSuccess(){
        $("#contactForm")[0].reset();
        submitMSG(true, "Message Submitted!")
    }

    function formError(){
        $("#contactForm").removeClass().addClass('shake animated').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function(){
            $(this).removeClass();
        });
    }

    function submitMSG(valid, msg){
        if(valid){
            var msgClasses = "h4 text-center tada animated text-success";
        } else {
            var msgClasses = "h4 text-center text-danger";
        }
        $("#msgSubmit").removeClass().addClass(msgClasses).text(msg);
    }
}(jQuery)); // End of use strict
