<!DOCTYPE html>
<html>

<head>
    <title>Permission Denied</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Access Restricted',
            text: 'Your current permissions do not allow this action. Please consult with your administrator if you require access.',
            confirmButtonText: 'Go Back',
        }).then((result) => {
            if (result.isConfirmed) {
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    window.location.href = "{{ route('admin.dashboard') }}";
                }
            }
        });
    </script>
</body>

</html>
