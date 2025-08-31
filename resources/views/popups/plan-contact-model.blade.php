<div class="modal fade" id="plan-contact-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="plan-contact-form">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Your Contact Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="lead-name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" id="lead-name" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" id="lead-email" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-phone" class="form-label">Phone Number <span
                                class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" id="lead-phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-subject" class="form-label">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" id="lead-subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-enquiry" class="form-label">Enquiry Or Requirement</label>
                        <textarea name="enquiry" class="form-control" id="lead-enquiry" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            $('#plan-contact-form').on('submit', function(e) {
                e.preventDefault();

                const formData = {
                    name: $('#lead-name').val(),
                    email: $('#lead-email').val(),
                    phone: $('#lead-phone').val(),
                    subject: $('#lead-subject').val(),
                    enquiry: $('#lead-enquiry').val(),
                };

                ajaxSubmission(formData);
            });

            function ajaxSubmission(requirementData) {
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

                        $('#plan-contact-form')[0].reset();

                        setTimeout(function() {
                            $('#plan-contact-modal').modal('hide');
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
    </script>
@endpush
