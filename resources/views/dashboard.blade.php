<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Feedback Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        .badge-pending  { background-color: #ffc107; color: #000; }
        .badge-reviewed { background-color: #198754; color: #fff; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Feedback Dashboard</h2>
            <p class="text-muted mb-0">{{ $feedbacks->count() }} submission{{ $feedbacks->count() !== 1 ? 's' : '' }}</p>
        </div>
        <a href="{{ route('feedback.form') }}" class="btn btn-primary">Submit Feedback</a>
    </div>

    @if ($feedbacks->isEmpty())
        <div class="alert alert-info">No feedback submissions yet.</div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Feedback</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($feedbacks as $item)
                        <tr id="row-{{ $item->id }}">
                            <td class="text-muted">{{ $item->id }}</td>
                            <td>{{ $item->customer_name }}</td>
                            <td>{{ $item->email }}</td>
                            <td class="text-muted" style="max-width:300px; white-space:pre-wrap; word-break:break-word;">{{ $item->feedback }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($item->status) }}" id="status-{{ $item->id }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td id="action-{{ $item->id }}">
                                @if ($item->status === 'Pending')
                                <button class="btn btn-sm btn-outline-success btn-mark-reviewed"
                                        data-id="{{ $item->id }}">
                                    Mark Reviewed
                                </button>
                                @else
                                <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $(document).on('click', '.btn-mark-reviewed', function () {
        var $btn = $(this);
        var id   = $btn.data('id');

        $btn.prop('disabled', true).text('Updating…');

        $.ajax({
            url    : '/feedback/' + id + '/reviewed',
            method : 'PATCH',
            success: function (response) {
                if (response.success) {
                    $('#status-' + id)
                        .removeClass('badge-pending')
                        .addClass('badge-reviewed')
                        .text(response.status);

                    $('#action-' + id).html('<span class="text-muted small">—</span>');
                }
            },
            error: function () {
                $btn.prop('disabled', false).text('Mark Reviewed');
                alert('Failed to update status. Please try again.');
            }
        });
    });

});
</script>
</body>
</html>
