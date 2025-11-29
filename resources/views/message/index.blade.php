@extends('layout.message')

@section('styles')
@endsection

@section('content')
    <div class="col-12 col-md-3">
        @include('layout.sidebar')
    </div>

    <div class="container mt-4">
        <h3>Messages</h3>
        <table class="table table-bordered table-hover" id="messagesTable">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($messages as $msg)
                    <tr id="msg-row-{{ $msg->id }}">
                        <td><a href="{{ url('messages/' . $msg->id) }}">{{ $msg->title }}</a></td>
                        <td>{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $msg->is_read ? 'Read' : 'Unread' }}</td>
                        <td>
                            <button class="btn btn-sm btn-danger deleteBtn" data-id="{{ $msg->id }}">
                                Delete
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            $(document).on('click', '.deleteBtn', function() {
                var id = $(this).data('id');
                if (confirm('Are you sure you want to delete this message?')) {
                    $.ajax({
                        url: 'messages/delete/' + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#msg-row-' + id).fadeOut(300, function() {
                                    $(this).remove();
                                });
                                alert(response.success);
                            } else {
                                alert('Failed to delete message.');
                            }
                        },
                        error: function() {
                            alert('Something went wrong.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
