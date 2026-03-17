<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->name }}</td>
                <td>₹{{ number_format($product->price, 2) }}</td>
                <td>
                    @if($product->status == 1)
                        <span class="badge bg-success">Active</span>
                    @elseif($product->status == 0)
                        <span class="badge bg-danger">Inactive</span>
                    @else
                        <span class="badge bg-warning">Blocked</span>
                    @endif
                </td>
                <td>{{ $product->created_at->format('d-m-Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">
                    No records found
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-2">
    {{ $products->links() }}
</div>
