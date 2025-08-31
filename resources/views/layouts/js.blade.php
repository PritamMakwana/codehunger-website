<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6',
            });
        @elseif (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33',
            });
        @elseif (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: '{{ session('warning') }}',
                confirmButtonColor: '#f39c12',
            });
        @elseif (session('info'))
            Swal.fire({
                icon: 'info',
                title: 'Info',
                text: '{{ session('info') }}',
                confirmButtonColor: '#17a2b8',
            });
        @endif
    });

    // start a project
    document.addEventListener("DOMContentLoaded", function() {
        $('#start-project-form').on('submit', function(e) {
            e.preventDefault();

            const formData = {
                name: $('#project-lead-name').val(),
                email: $('#project-lead-email').val(),
                phone: $('#project-lead-phone').val(),
                subject: $('#project-lead-subject').val(),
                enquiry: $('#project-lead-enquiry').val(),
            };

            ajaxSubmissionProject(formData);
        });

        function ajaxSubmissionProject(requirementData) {
            const csrfToken = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                type: 'POST',
                url: '{{ route('plan.contact') }}',
                data: requirementData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(response) {
                    Swal.fire({
                        title: 'Thank You! 😊',
                        text: 'Your requirements have been submitted successfully! We will reach you soon.',
                        icon: 'success',
                        timer: 5000,
                        showConfirmButton: false
                    });

                    $('#start-project-form')[0].reset();

                    setTimeout(function() {
                        $('#start-project-modal').modal('hide');
                    }, 2000);
                },
                error: function(error) {
                    Swal.fire({
                        title: 'Oops! 😔',
                        text: 'Something went wrong. Please contact us for support.',
                        icon: 'error',
                        confirmButtonText: 'Okay'
                    });

                    console.error('AJAX error:', error);
                }
            });
        }
    });
    //end start a project

    //carousel in arrow set
    // Replace FLATICON LEFT chevron with FONT AWESOME left arrow
    document.querySelectorAll('.flaticon-left-chevron').forEach((element) => {
        element.classList.remove('flaticon-left-chevron');
        element.classList.add('fa', 'fa-arrow-left');
    });

    // Replace FLATICON RIGHT chevron with FONT AWESOME right arrow
    document.querySelectorAll('.flaticon-right-chevron').forEach((element) => {
        element.classList.remove('flaticon-right-chevron');
        element.classList.add('fa', 'fa-arrow-right');
    });
    //end carousel in arrow set

</script>
