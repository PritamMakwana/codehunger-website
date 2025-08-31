<div class="modal fade" id="product-contact-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            {{-- <form action="{{ route('product.contact') }}" method="POST"> --}}
            <form id="product-contact-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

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
                        <label for="lead-description" class="form-label">Description</label>
                        <textarea name="description" class="form-control" id="lead-description" rows="3"></textarea>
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
            $('#product-contact-form').on('submit', function(e) {
                e.preventDefault();

                const formData = {
                    product_id: $('#product-contact-form input[name="product_id"]').val(),
                    name: $('#lead-name').val(),
                    email: $('#lead-email').val(),
                    phone: $('#lead-phone').val(),
                    description: $('#lead-description').val(),
                };

                ajaxSubmission(formData);
            });

            function ajaxSubmission(requirementData) {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    type: 'POST',
                    url: '{{ route('product.contact') }}',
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

                        $('#product-contact-form')[0].reset();

                        setTimeout(function() {
                            $('#product-contact-modal').modal('hide');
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
