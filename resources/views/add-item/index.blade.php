@extends('layout.add-client')

@section('styles')
    {{-- Optional CSS --}}
@endsection

@section('content')
    <div class="col-12 col-md-3">
        @include('layout.sidebar')
    </div>

    <div class="container mt-4 home-body">
        <h2 class="mb-4 text-center">🛠️ Item Management</h2>

        <!-- Add Buttons -->
        <div class="d-flex flex-wrap gap-2 mb-3">
            <button class="btn btn-dark me-2" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="bi bi-plus-circle me-1"></i> Add Item
            </button>

            <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="bi bi-folder-plus me-1"></i> Add Category
            </button>
            <button id="deleteSelected" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i> Delete Selected
            </button>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Item Table -->
        <div class="table-responsive">
            <div class="table-container">
                <div class="table-responsive shadow-sm rounded">
                    <table id="itemTable" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Unit</th>
                                <th>Cost Price</th>
                                <th>Selling Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Item Modal -->
        <div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="addItemForm">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addItemLabel">Add New Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-2">
                                <label>Item Name</label>
                                <input type="text" name="item_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Description</label>
                                <textarea name="item_description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-2">
                                <label>Category</label>
                                <select name="category_id" id="categorySelect" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label>Brand</label>
                                <input type="text" name="brand" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label>Unit</label>
                                <input type="text" name="unit" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label>Cost Price</label>
                                <input type="number" name="cost_price" class="form-control" required>

                            </div>
                            <div class="mb-2">
                                <label>Selling Price</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-dark">Add Item</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Item Modal -->
        <div class="modal fade" id="editItemModal" tabindex="-1" aria-labelledby="editItemLabel" aria-hidden="true"
            data-bs-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="editItemForm">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editItemLabel">Edit Item</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" id="edit_id">
                            <div class="mb-2">
                                <label>Item Name</label>
                                <input type="text" id="edit_item_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Description</label>
                                <textarea id="edit_item_description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-2">
                                <label>Category</label>
                                <select id="edit_category_id" class="form-control" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label>Brand</label>
                                <input type="text" id="edit_brand" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label>Unit</label>
                                <input type="text" id="edit_unit" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label>Cost Price</label>
                                <input type="text" id="edit_cost_price" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label>Selling Price</label>
                                <input type="number" step="0.01" id="edit_price" class="form-control" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-dark">Update Item</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Add Category Modal -->
        <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="addCategoryForm">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addCategoryLabel">Add New Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2">
                                <label>Category Name</label>
                                <input type="text" id="category_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Subcategory (optional)</label>
                                <input type="text" id="subcategory_name" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-dark">Add Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script type="text/javascript">
            $(function() {
                // ✅ Initialize DataTable once
                var table = $('#itemTable').DataTable({
                    processing: true,
                    serverSide: true,
                    autoWidth: false,
                    ajax: '{{ url('/add-item/data') }}',
                    columns: [{
                            data: 'checkbox',
                            name: 'checkbox',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'id',
                            name: 'items.id'
                        },
                        {
                            data: 'item_name',
                            name: 'items.item_name'
                        },
                        {
                            data: 'item_description',
                            name: 'items.item_description'
                        },
                        {
                            data: 'category_name',
                            name: 'hardware_categories.category'
                        },
                        {
                            data: 'brand',
                            name: 'items.brand'
                        },
                        {
                            data: 'unit',
                            name: 'items.unit'

                        },
                        {
                            data: 'cost_price',
                            name: 'items.cost_price'
                        },
                        {
                            data: 'price',
                            name: 'items.price'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });

                // ✅ Select All toggle
                $(document).on('change', '#selectAll', function() {
                    $('.itemCheckbox').prop('checked', $(this).prop('checked'));
                });

                // ✅ Delete multiple
                $('#deleteSelected').on('click', function() {
                    var ids = [];
                    $('.itemCheckbox:checked').each(function() {
                        ids.push($(this).val());
                    });

                    if (ids.length === 0) {
                        alert('Please select at least one item.');
                        return;
                    }

                    if (confirm('Are you sure you want to delete selected items?')) {
                        $.ajax({
                            url: 'add-item/delete-multiple',
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                ids: ids
                            },
                            success: function(response) {
                                table.ajax.reload(null, false);
                                alert(response.message);
                            },
                            error: function(xhr) {
                                console.log(xhr.responseText);
                                alert('Error deleting items.');
                            }
                        });
                    }
                });

                // ✏️ Edit Item
                $(document).on('click', '.editBtn', function() {
                    var id = $(this).data('id');
                    $.get('add-item/edit/' + id, function(data) {
                        $('#edit_id').val(data.id);
                        $('#edit_item_name').val(data.item_name);
                        $('#edit_item_description').val(data.item_description);
                        $('#edit_category_id').val(data.category_id);
                        $('#edit_brand').val(data.brand);
                        $('#edit_unit').val(data.unit);
                        $('#edit_cost_price').val(data.cost_price);
                        $('#edit_price').val(data.price);
                        $('#editItemModal').modal('show');
                    });
                });

                $('#editItemForm').on('submit', function(e) {
                    e.preventDefault();
                    var id = $('#edit_id').val();
                    $.ajax({
                        url: 'add-item/update/' + id,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            item_name: $('#edit_item_name').val(),
                            item_description: $('#edit_item_description').val(),
                            category_id: $('#edit_category_id').val(),
                            brand: $('#edit_brand').val(),
                            unit: $('#edit_unit').val(),
                            cost_price: $('#edit_cost_price').val(),
                            price: $('#edit_price').val()
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#editItemModal').modal('hide');
                                table.ajax.reload(null, false); // ✅ Refresh table automatically
                                showToast(response.success);
                            } else {
                                alert('Update failed: ' + (response.error || 'Unknown error.'));
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('Update failed. Please try again.');
                        }
                    });
                });

                // 🗑️ Delete Item
                $(document).on('click', '.deleteBtn', function() {
                    var id = $(this).data('id');
                    if (confirm('Are you sure you want to delete this item?')) {
                        $.ajax({
                            url: 'add-item/delete/' + id,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                table.ajax.reload(null, false); // ✅ Refresh automatically
                                showToast(response.message);
                            }
                        });
                    }
                });

                // ➕ Add New Category
                $('#addCategoryForm').on('submit', function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: 'add-category',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            category: $('#category_name').val(),
                            subcategory: $('#subcategory_name').val()
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#addCategoryModal').modal('hide');
                                $('#category_name').val('');
                                $('#subcategory_name').val('');
                                if (response.category) {
                                    $('#categorySelect, #edit_category_id').append(
                                        `<option value="${response.category.id}">${response.category.category}</option>`
                                    );
                                }
                                showToast(response.success);
                            } else {
                                alert('Failed to add category.');
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('Failed to add category. Please try again.');
                        }
                    });
                });

                // 🟢 Add New Item
                $('#addItemForm').on('submit', function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: 'add-item',
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            if (response.success) {
                                $('#addItemModal').modal('hide'); // ✅ only this line
                                $('#addItemForm')[0].reset();
                                table.ajax.reload(null, false);
                                showToast(response.success);
                            } else {
                                alert('Failed to add item.');
                            }
                        }
                    });
                });

                // ✅ Bootstrap Modal Cleanup (no manual backdrop removal)
                $('#addItemModal, #editItemModal, #addCategoryModal').on('hidden.bs.modal', function() {
                    $(this).find('form')[0].reset();
                });

                // ✅ Simple success message popup
                function showToast(message) {
                    $('.alert-success').remove();
                    const alert = $('<div class="alert alert-success text-center mt-3">' + message + '</div>');
                    $('.home-body').prepend(alert);
                    setTimeout(() => alert.fadeOut(600, () => alert.remove()), 2000);
                }
            });
            // ✅ Fix for black / blurred screen after closing modal
            $(document).on('hidden.bs.modal', '.modal', function() {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('overflow', 'auto');
            });
        </script>
    @endsection
