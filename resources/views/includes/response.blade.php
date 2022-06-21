<script type="text/javascript">
@if (session('success'))
// {{-- <div class="alert alert-success alert-block">
//     <button type="button" class="close" data-dismiss="alert">×</button>
//     {{ session('success') }}
// </div> --}}
Swal.fire("{{ session('success') }}");
@endif

@if (session('error'))
// {{-- <div class="alert alert-danger alert-block">
//     <button type="button" class="close" data-dismiss="alert">×</button>
//     {{ session('error') }}
// </div> --}}
Swal.fire("{{ session('error') }}");
@endif
</script>