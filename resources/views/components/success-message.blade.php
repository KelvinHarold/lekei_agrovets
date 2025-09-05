@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Added!',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        });
    </script>
@endif


@if (session('deleted'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: '{{ session('deleted') }}',
                timer: 2000,
                showConfirmButton: false
            });
        });
    </script>
@endif


@if (session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'info',
                title: 'Consider',
                text: '{{ session('info') }}',
                timer: 2000,
                showConfirmButton: false
            });
        });
    </script>
@endif
