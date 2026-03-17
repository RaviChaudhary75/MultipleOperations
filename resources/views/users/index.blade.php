<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<h2>User List</h2>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">User List</h4>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                Add User
            </a>

            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">
                View products</a>

            <a href="{{ route('users.userlog') }}" class="btn btn-info btn-sm">
                View User Logs
            </a>



            <a href="{{ route('password.request') }}" class="btn btn-danger btn-sm">Reset Password</a>
            <form method="POST" action="{{ route('logout.index') }}" class="d-flex align-items-center mb-0">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
    <div class="table-responsive">
        <form method="GET" action="{{ route('users.index') }}"
            class="mb-3 search-form  d-flex align-items-center bg-light rounded px-2 py-1 shadow-sm ms-auto">
            <div class="input-group">
                <input type="text" name="search"
                    class=" search-input  form-control form-control-sm rounded fw-semibold border-primary"
                    placeholder="Search users..." value="{{ request()->get('search') }}">
                <button type="submit" class="btn btn-outline-secondary">Search</button>
            </div>
        </form>
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Imgage View </th>
                    <th>Created By</th>
                    <th>Updated By</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="user-table">

                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->images->count())
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($user->images as $img)
                                        @if (!empty($img->image_path))
                                            <img src="{{ route('private.image', ['path' => $img->image_path]) }}"
                                                class="img-thumbnail"
                                                style="width:120px; height:120px; object-fit:cover">
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="row g-2 mb-3" id="sortable-images">
                                @foreach ($user->images as $img)
                                    <div class="col-4 text-center image-item" data-id="{{ $img->id }}"
                                        id="img-{{ $img->id }}">

                                        <img src="{{ route('private.image', ['path' => $img->image_path]) }}" class="img-thumbnail mb-1"
                                            style="width:120px;height:120px;object-fit:cover;cursor:move">

                                        <button type="button" class="btn btn-sm btn-danger remove-image"
                                            data-id="{{ $img->id }}">
                                            X
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                        </td>
                        <td>{{ $user->createdBy->name ?? 'System' }}</td>
                        <td>{{ $user->updatedBy->name ?? 'System' }}</td>

                        <td>
                            @if ($user->status == 1)
                                <span class="badge bg-success">Active</span>
                            @elseif ($user->status == 2)
                                <span class="badge bg-secondary">pending</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                    Delete
                                </button>
                            </form>
                        </td>

                    </tr>
                @endForeach
            </tbody>
        </table>
        <div id="pagination">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>


    </div>
</div>

@if ($users->isEmpty())
    <p>No Users found.</p>
@endif
@if ($errors->any())
    <div class="alert  alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>




<script>
    let timer = null;
    $('.search-input').on('input', function() {
        clearTimeout(timer);
        let search = $(this).val();

        timer = setTimeout(() => {
            fetchUsers(search);
        }, 500);
    });
    $(document).on('click', '#pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        let search = $('.search-input').val();
        fetchUsers(search, page);
    });


    // 🔄 AJAX fetch
    function fetchUsers(search = '', page = 1) {

        $.ajax({
            url: "{{ route('users.index') }}",
            type: "GET",
            data: {
                search,
                page
            },
            success: function(response) {
                renderTable(response.users.data);
                renderPagination(response.users);
            }
        });
    }

    function renderTable(users) {
        let html = '';
        let csrf = $('meta[name="csrf-token"]').attr('content');

        if (users.length === 0) {
            html = `
        <tr>
            <td colspan="7" class="text-center text-muted">No users found</td>
        </tr>`;
        } else {
            users.forEach(user => {
                html += `
            <tr>
                <td>${user.id}</td>
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td>${user.created_by?.name ?? 'System'}</td>
                <td>${user.updated_by?.name ?? 'System'}</td>
                <td>
                    ${user.status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : user.status == 2
                        ? '<span class="badge bg-secondary">Pending</span>'
                        : '<span class="badge bg-danger">Inactive</span>'}
                </td>
                <td>
                    <a href="/users/${user.id}/edit" class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="/users/${user.id}" method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this user?')">
                        <input type="hidden" name="_token" value="${csrf}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="deleteBtn btn btn-danger btn-sm" data-id="${user->id}">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>`;
            });
        }

        $('#user-table').html(html);
    }


    function renderPagination(data) {
        let html = '';

        for (let i = 1; i <= data.last_page; i++) {
            html += `
        <a href="?page=${i}"
           class="btn btn-sm ${i === data.current_page ? 'btn-primary' : 'btn-outline-primary'} mx-1">
           ${i}
        </a>`;
        }

        $('#pagination').html(html);
    }

new Sortable(document.getElementById('sortable-images'), {
    animation: 150,
    onEnd() {
        let order = [];

      $('.image-item').each(function(index) {
    order.push({
        id: $(this).data('id'),
        position: index + 1
    });
});


        fetch("{{ route('user.images.sort') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ order })
        })
        .then(res => res.json())
        .then(data => console.log(data))
        .catch(err => console.error(err));
    }
});




    document.addEventListener('DomContentLoaded', function() {
        document.querySelectorAll('.deleteBtn').forEach(function(button) {

            button.addEventListener('click', function() {
                if (!confirm('Are you sure you want to delete this user?')) return;

                const id = this.dataset.id;

                fetch(`/users/${id}`, {
                        mathod: 'DELETE',
                        headers: {
                            'x-csrf-Token': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Delete failed');
                        }
                        return response.json();
                    })
                    .then(data => {
                        toastr.success(data.message);
                        location.reload();
                    })
                    .catch(error => {
                        toastr.error(error.message);
                    });
            });
        });
    });
</script>
