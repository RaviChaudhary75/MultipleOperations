<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
 {{-- Filters --}}
    <div class="row mb-3">
        <div class="col-md-3">
            <input type="date" id="from_date" class="form-control">
        </div>

        <div class="col-md-3">
            <input type="date" id="to_date" class="form-control">
        </div>

        <div class="col-md-3">
            <select id="status" class="form-control">
                <option value="">All Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
                <option value="2">Blocked</option>
            </select>
        </div>

        <div class="col-md-3">
            <button id="filterBtn" class="btn btn-primary w-100">
                Filter
            </button>
            <button id="resetBtn" class="btn btn-secondary w-100 mt-2" onclick="location.reload()"> Reset </button>
        </div>

        <div class="col-md-12 mt-3">
           <small id="dateError" class="text-danger d-none"></small>

        </div>
            <hr>
    </div>

    <hr>

    {{-- Add Product --}}
    <form id="productForm">
        @csrf
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Product Name">
            </div>

            <div class="col-md-4">
                <input type="number" name="price" class="form-control" placeholder="Price">
            </div>

            <div class="col-md-2">
                <select name="status" class="form-control">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-success w-100">
                    Add
                </button>
            </div>
        </div>
    </form>

    <hr>

    {{-- Table --}}
    <div id="table-data">
        @include('products.partials.table')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function loadProducts(url = null) {
    const fromDate = document.getElementById('from_date').value;
    const toDate   = document.getElementById('to_date').value;
    const status   = document.getElementById('status').value;

    let fetchUrl = url ?? `/products?from_date=${fromDate}&to_date=${toDate}&status=${status}`;

    fetch(fetchUrl, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('table-data').innerHTML = html;
    });
}

// Filter
document.getElementById('filterBtn').addEventListener('click', function(){
    loadProducts();
});

document.getElementById('resetBtn').addEventListener('click', function(){
    document.getElementById('from_date').value = '';
    document.getElementById('to_date').value = '';
    document.getElementById('status').value = '';
    loadProducts();
});

document.addEventListener('click', function(e){
    if(e.target.closest('a') && e.target.closest('a').parentElement.classList.contains('page-item')){
        e.preventDefault();
        loadProducts(e.target.closest('a').getAttribute('href'));

    }

});

// Pagination
document.addEventListener('click', function(e){
    const link = e.target.closest('.pagination a');
    if(link){
        e.preventDefault();
        loadProducts(link.getAttribute('href'));
    }
});

// Add product
document.getElementById('productForm').addEventListener('submit', function(e){
    e.preventDefault();

    fetch("{{ route('products.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        if(data.status){
            this.reset();
            loadProducts();
        }
    });
});
</script>

</body>
</html>
