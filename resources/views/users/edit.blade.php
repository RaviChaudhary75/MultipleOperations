<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS (only once) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit User</h5>
                </div>

                <div class="card-body">

                    {{-- Success Message --}}
                    @if(session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    {{-- Error Messages --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="editUserForm" method="POST" enctype ="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $user->name) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $user->email) }}">
                        </div>

                     @if($user->images->count())
<div class="row g-2 mb-3">
    @foreach($user->images as $img)
        <div class="col-4 text-center" id="img-{{ $img->id }}">
            <img src="{{ route('private.image', ['path' =>$img->image_path]) }}"
                 class="img-thumbnail mb-1"
                 style="width:120px;height:120px;object-fit:cover;">

            <button type="button"
                    class="btn btn-sm btn-danger remove-image"
                    data-id="{{ $img->id }}">
           X </button>
        </div>
    @endforeach
</div>
@endif

                        <div class="mb-3">
                              <label class="form-label">Upload New Image</label>
                              <input type="file" name="images[]" multiple  class="form-control">
                                </div>
                                <div id="imagePreview"></div>

                        <div class="mb-3">
                            <label class="form-label">
                                Password <small class="text-muted">(Leave blank to keep old)</small>
                            </label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Inactive</option>
                                <option value="2" {{ $user->status == 2 ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success">
                                Update User
                            </button>
                        </div>

                        <div id="ajax-messages"></div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>



<script>
$('#editUserForm').on('submit', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('users.update', $user->id) }}",
        type: "POST", // ✅ must be POST
        data: formData,
        processData: false,
        contentType: false,

        success: function (response) {
            $('#ajax-messages').html(
                `<div class="alert alert-success">${response.message}</div>`
            );
        },

        error: function (xhr) {
            let html = '<div class="alert alert-danger"><ul>';

            if (xhr.responseJSON?.errors) {
                $.each(xhr.responseJSON.errors, function (key, value) {
                    html += `<li>${value[0]}</li>`;
                });
            } else {
                html += '<li>Something went wrong</li>';
            }

            html += '</ul></div>';

            $('#ajax-messages').html(html);
        }
    });
});

$('input[name="images[]"]').on('change', function () {

    $('#imagePreview').html('');

    Array.from(this.files).forEach(file => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();

            reader.onload = function (e) {
                $('#imagePreview').append(
                    `<img src="${e.target.result}"
                          class="img-thumbnail m-1"
                          style="width:120px;height:120px;object-fit:cover;">`
                );
            };

            reader.readAsDataURL(file);
        }
    });
});


// Remove image
$(document).on('click', '.remove-image', function () {
    let imageId = $(this).data('id');

    if (!confirm('Remove this image?')) return;

    $.ajax({
        url: `/user-image/${imageId}`,
        type: 'DELETE',
        data: {
            _token: "{{ csrf_token() }}"
        },
        success: function (res) {
            $('#img-' + imageId).remove();
        },
        error: function () {
            alert('Failed to delete image');
        }
    });
});

</script>
</body>
</html>
