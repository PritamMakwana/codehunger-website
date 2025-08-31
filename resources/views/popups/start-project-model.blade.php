<div class="modal fade" id="start-project-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="start-project-form">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Start a Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="lead-name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" id="project-lead-name" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" id="project-lead-email" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-phone" class="form-label">Phone Number <span
                                class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" id="project-lead-phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-subject" class="form-label">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" id="project-lead-subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="lead-enquiry" class="form-label">Enquiry Or Requirement</label>
                        <textarea name="enquiry" class="form-control" id="project-lead-enquiry" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>


