@forelse($userlogs as $index => $log)
<tr>
    <td>{{ $userlogs->firstItem() + $index }}</td>
    <td>
        <span class="badge bg-{{ $log->log_type === 'deleted' ? 'danger' : ($log->log_type === 'updated' ? 'warning' : 'success') }}">
            {{ ucfirst($log->log_type) }}
        </span>
    </td>
    <td>{{ $log->model }} #{{ $log->model_id }}</td>
    <td>{{ $log->user->name ?? 'System' }}</td>
    <td>{{ $log->created_at->format('d M Y h:i A') }}</td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center text-muted">
        No activity logs found
    </td>
</tr>
@endforelse
