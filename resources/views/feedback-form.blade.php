<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer Feedback Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5" style="max-width: 640px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="mb-1">Customer Feedback</h2>

            <div id="alert-success" class="alert alert-success d-none" role="alert">
                Thank you! Your feedback has been submitted successfully.
            </div>

            <div id="alert-error" class="alert alert-danger d-none" role="alert">
                Something went wrong. Please try again.
            </div>

            <form id="feedback-form" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="customer_name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Your full name">
                    <div class="invalid-feedback" id="error-customer_name"></div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com">
                    <div class="invalid-feedback" id="error-email"></div>
                </div>

                <div class="mb-4">
                    <label for="feedback" class="form-label">Feedback <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="feedback" name="feedback" rows="4" placeholder="Tell us about your experience (at least 20 characters)..."></textarea>
                    <div class="invalid-feedback" id="error-feedback"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" class="btn btn-primary" id="btn-submit">
                        <span id="btn-text">Submit Feedback</span>
                        <span id="btn-spinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                    <a href="{{ route('feedback.dashboard') }}" class="btn btn-outline-secondary">View Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    function showErrors(errors) {
        $.each(errors, function (field, messages) {
            $('#' + field).addClass('is-invalid');
            $('#error-' + field).text(messages[0]);
        });
    }

    $('#feedback-form').on('submit', function (e) {
        e.preventDefault();
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#alert-success, #alert-error').addClass('d-none');

        $('#btn-submit').attr('disabled', true);
        $('#btn-spinner').removeClass('d-none');

        const formData = new FormData();
        formData.append('customer_name', $('#customer_name').val());
        formData.append('email', $('#email').val());
        formData.append('feedback', $('#feedback').val());

        $.ajax({
            url: '{{ route("feedback.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            cache: false,
            success: function (response) {
                if (response.success) {
                    $('#alert-success').removeClass('d-none');
                    $('#feedback-form')[0].reset();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    showErrors(xhr.responseJSON.errors);
                } else {
                    $('#alert-error').removeClass('d-none');
                }
            },
            complete: function () {
                $('#btn-submit').attr('disabled', false);
                $('#btn-spinner').addClass('d-none');
            }
        });
    });

});
</script>
</body>
</html>
