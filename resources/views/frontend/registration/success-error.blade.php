 @if (session('message'))
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             Swal.fire({
                 icon: 'success',
                 title: 'Success!',
                 text: "{{ session('message') }}",
                 confirmButtonText: 'OK',
                 customClass: {
                     confirmButton: 'btn btn-primary'
                 },
                 buttonsStyling: false
             });
         });
     </script>
 @endif
 {{-- Validation errors --}}
 @if ($errors->any())
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             // Collect all errors as a single string
             let errorMessages = '';
             @foreach ($errors->all() as $error)
                 errorMessages += "{{ $error }}\n";
             @endforeach

             Swal.fire({
                 icon: 'error',
                 title: 'Oops!',
                 text: errorMessages,
                 confirmButtonText: 'OK',
                 customClass: {
                     confirmButton: 'btn btn-danger'
                 },
                 buttonsStyling: false
             });
         });
     </script>
 @endif
