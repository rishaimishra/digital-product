<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('includes.style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.min.css">
    <style type="text/css">
        h5,h3{
            color: white;
        }
        th{
            color: white !important;
        }

    </style>
</head>
<body>
@include('includes.sidebar')

<div class="pc-container">
<div class="pc-content">

<div class="container mt-4">

    <h2 class="mb-4">Dashboard</h2>

</div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function(){
    $('#upcomingProjectsTable').DataTable({
        "order": [[4, "asc"]]
    });
});
</script>


</div>

@include('includes.script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</div>
</div>
</body>
</html>
