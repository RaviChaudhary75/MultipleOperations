<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Activity Logs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="search" class="form-control"
                   placeholder="Search model or action">
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">User Activity Logs</h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Action</th>
                        <th>Model</th>
                        <th>Performed By</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody id="log-table">
                    @include('log.partials.table', ['userlogs' => $userlogs])
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3" id="pagination-links">
        {{ $userlogs->links() }}
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $('#search').on('keyup', function () {
        let search = $(this).val();

        $.ajax({
            url: "{{ route('users.userlog') }}",
            data: { search: search },
            success: function (response) {
                $('#log-table').html(response.html);
            }
        });
    });
</script>

</body>
</html>
