<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Add User</h5>
                </div>
                <div class="card-header bg-primary text-white">
                    <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">Back to User List</a>
                </div>
                <div class="card-body">
                    <div id="ajax-messages"></div>
                    <form id="userForm" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                                  <label class="form-label">File Upload</label>
                                  <input type="file" name="images[]" multiple class="form-control">
                          </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                                <option value="2">Pending</option>
                            </select>
                        </div>
                        <div class="progress mb-3" style="height: 25px;">
                            <div id="progressBar"
                                class="progress-bar bg-success"
                                style ="width:0%">0%</div>
                        </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            Submit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if(request('success'))
    <div class="alert alert-success">
        {{ request('success') }}
    </div>
@endif

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$('#userForm').on('submit', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('users.store') }}",
        type: "POST",
        data: formData,
        dataType: "json",
        processData: false,
        contentType: false,
        success: function (response) {
    $('#ajax-messages').html(
        `<div class="alert alert-success">${response.message}</div>`
    );
    $('#userForm')[0].reset();
},

      error: function (xhr) {
    let html = '<div class="alert alert-danger">Something went wrong</div>';

    if (xhr.responseJSON?.errors) {
        html = '<div class="alert alert-danger"><ul>';
        $.each(xhr.responseJSON.errors, function (key, value) {
            html += `<li>${value[0]}</li>`;
        });
        html += '</ul></div>';
    }

    $('#ajax-messages').html(html);
}
    });
});

const form = document.getElementById('userForm');
const progressBar = document.getElementById('progressBar');

// fields except file
const textFields = [
    'name',
    'email',
    'password',
    'password_confirmation',
    'status'
];

// total fields count (+1 for file)
const totalFields = textFields.length + 1;

function updateProgress() {
    let filled = 0;

    // text & select fields
    textFields.forEach(name => {
        const input = form.querySelector(`[name="${name}"]`);
        if (input && input.value.trim() !== '') {
            filled++;
        }
    });

    // file input
    const fileInput = form.querySelector('input[type="file"]');
    if (fileInput && fileInput.files.length > 0) {
        filled++;
    }

    const percent = Math.round((filled / totalFields) * 100);

    progressBar.style.width = percent + '%';
    progressBar.innerText = percent + '%';
}

// listeners
form.addEventListener('input', updateProgress);
form.addEventListener('change', updateProgress);
</script>

