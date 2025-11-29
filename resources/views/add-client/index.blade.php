@extends('layout.add-client')

@section('styles')
    {{-- Place your CSS links or custom style tags here if needed --}}
@endsection

@section('content')
    <div class="col-12 col-md-3">
        @include('layout.sidebar')
    </div>

    <div class="container mt-4 home-body">
        <h2 class="mb-4 text-center">👥 Client Management</h2>

        <!-- Add Client Button -->
        <div class="text-center mb-3">
            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addClientModal">
                <i class="bi bi-person-plus me-1"></i> Add Client
            </button>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Client Table -->
        <div class="table-responsive">
            <div class="table-container">
                <div class="table-responsive shadow-sm rounded">
                    <table id="clientTable" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Client Modal -->
        <div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ url('/add-client') }}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addClientLabel">Add New Client</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-2">
                                <label>First Name</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Last Name</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-dark">Add Client</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Edit Client Modal -->
        <div class="modal fade" id="editClientModal" tabindex="-1" aria-labelledby="editClientLabel" aria-hidden="true"
            data-bs-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="editClientForm">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editClientLabel">Edit Client</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" id="edit_id">
                            <div class="mb-2">
                                <label>First Name</label>
                                <input type="text" id="edit_first_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Last Name</label>
                                <input type="text" id="edit_last_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Username</label>
                                <input type="text" id="edit_username" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Password</label>
                                <input type="text" id="edit_plain_password" class="form-control" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-dark">Update Client</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script type="text/javascript">
            $(function() {
                var table = $('#clientTable').DataTable({
                    processing: true,
                    serverSide: true,
                    autoWidth: false,
                    ajax: '{{ url('/add-client/data') }}',
                    columns: [{
                            data: 'id',
                            name: 'users.id'
                        },
                        {
                            data: 'full_name',
                            name: 'full_name'
                        },
                        {
                            data: 'username',
                            name: 'users.username'
                        },
                        {
                            data: 'plain_password',
                            name: 'client_passwords.plain_password'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
                $(document).on('click', '.editBtn', function() {
                    var id = $(this).data('id');

                    $.get('add-client/edit/' + id, function(data) {
                        $('#edit_id').val(data.id);
                        $('#edit_first_name').val(data.first_name);
                        $('#edit_last_name').val(data.last_name);
                        $('#edit_username').val(data.username);
                        $('#edit_plain_password').val(data.plain_password);
                        $('#editClientModal').modal('show');
                    });
                });
                $('#editClientForm').on('submit', function(e) {
                    e.preventDefault();

                    var id = $('#edit_id').val();

                    $.ajax({
                        url: 'add-client/update/' + id,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            first_name: $('#edit_first_name').val(),
                            last_name: $('#edit_last_name').val(),
                            username: $('#edit_username').val(),
                            plain_password: $('#edit_plain_password').val()
                        },
                        success: function(response) {
                            alert(response.success);
                            $('#editClientModal').modal('hide');
                            table.ajax.reload();
                        },
                        error: function() {
                            alert('Update failed. Please try again.');
                        }
                    });
                });
                $(document).on('click', '.deleteBtn', function() {
                    var id = $(this).data('id');
                    if (confirm('Are you sure you want to delete this client?')) {
                        $.ajax({
                            url: 'add-client/delete/' + id,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE' // tell Laravel it's actually DELETE
                            },
                            success: function(response) {
                                alert(response.message);
                                table.ajax.reload();
                            }
                        });
                    }
                });
            });
        </script>
    @endsection
