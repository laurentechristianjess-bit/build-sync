@extends('layout.shop')

@section('content')
    <div class="col-12 col-md-3">
        @include('layout.sidebar')
    </div>

    <div class="table-responsive">
        <div class="container mt-4">
            <h3 class="mb-3">🛒 Hardware Shop</h3>

            <!-- Category filter -->
            <div class="mb-3" style="width: 300px;">
                <label for="categoryFilter">Filter by Category:</label>
                <select id="categoryFilter" class="form-control">
                    <option value="">-- All Categories --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                    @endforeach
                </select>
            </div>

            <!-- DataTable -->
            <table id="shopTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Description</th>
                        <th>Brand</th>
                        <th>Unit</th>
                        <th>Price (₱)</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Add to Cart Modal -->
    <div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartLabel" aria-hidden="true"
        data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addToCartForm">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addToCartLabel">Add to Estimated Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" id="cartItemId">
                        <div class="mb-2">
                            <label>Quantity</label>
                            <input type="number" id="cartQuantity" class="form-control" min="1" value="1"
                                required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-dark">Add</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            var table = $('#shopTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: 'shop/data',
                    data: function(d) {
                        d.category_id = $('#categoryFilter').val();
                    }
                },
                columns: [{
                        data: 'item_name',
                        name: 'item_name'
                    },
                    {
                        data: 'item_description',
                        name: 'item_description'
                    },
                    {
                        data: 'brand',
                        name: 'brand'
                    },
                    {
                        data: 'unit',
                        name: 'unit'
                    },
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'category_name',
                        name: 'category_name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // Reload table when category changes
            $('#categoryFilter').change(function() {
                table.ajax.reload();
            });

            // When clicking Add to Cart button
            $(document).on('click', '.addToCart', function() {
                selectedItemId = $(this).data('id'); // store item ID
                $('#cartItemId').val(selectedItemId);
                $('#cartQuantity').val(1); // default quantity
                $('#addToCartModal').modal('show');
            });

            // Handle form submit
            $('#addToCartForm').on('submit', function(e) {
                e.preventDefault();
                var itemId = $('#cartItemId').val();
                var quantity = parseInt($('#cartQuantity').val());

                $.ajax({
                    url: 'estimate-order/add',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        item_id: itemId,
                        quantity: quantity

                    },
                    success: function(res) {
                        if (res.success) {
                            alert(res.success);
                            $('#addToCartModal').modal('hide');
                            if ($('#estimatedOrderTable').length) {
                                $('#estimatedOrderTable').DataTable().ajax.reload();
                            }
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Failed to add item. Please try again.');
                    }
                });
            });
        });
    </script>
@endsection
