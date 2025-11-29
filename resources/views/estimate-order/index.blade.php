@extends('layout.estimate-order')

@section('content')
    <div class="col-12 col-md-3">
        @include('layout.sidebar')
    </div>
    <div class="table-responsive">
        <div class="container mt-3">
            <h3>🛒 Estimated Order</h3>

            <!-- View Estimated Receipt button -->
            <div class="mb-2">
                <button id="viewReceiptBtn" class="btn btn-sm btn btn-dark">View Estimated Receipt</button>
            </div>

            <!-- Estimated Order Table -->
            <table id="estimatedOrderTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>Item Name</th>
                        <th>Description</th>
                        <th>Brand</th>
                        <th>Unit</th>
                        <th>Price (₱)</th>
                        <th>Quantity</th>
                        <th>Total (₱)</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Modal for Estimated Receipt -->
    <div class="modal fade" id="estimatedReceiptModal" tabindex="-1" aria-labelledby="estimatedReceiptLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Estimated Receipt</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Receipt content: dynamically generated -->
                    <table class="table table-bordered" id="receiptTable">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Description</th>
                                <th>Brand</th>
                                <th>Unit</th>
                                <th>Price (₱)</th>
                                <th>Quantity</th>
                                <th>Total (₱)</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Subtotal:</th>
                                <th id="subtotal">0.00</th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Shipping Fee:</th>
                                <th id="shippingFee">50.00</th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Total:</th>
                                <th id="grandTotal">0.00</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="modal-footer">
                    <!-- Place Order button inside modal -->
                    <button id="placeOrderBtn" class="btn btn-success">Place Order</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            // Store selected item IDs globally
            var selectedIds = [];

            // Initialize DataTable
            var table = $('#estimatedOrderTable').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: 'estimate-order/data',
                columns: [{
                        data: 'id',
                        render: function(data) {
                            return `<input type="checkbox" class="selectItem" value="${data}">`;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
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
                        data: 'quantity',
                        name: 'quantity'
                    },
                    {
                        data: 'total',
                        name: 'total'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                rowCallback: function(row, data) {
                    if (selectedIds.includes(data.id.toString())) {
                        $(row).find('.selectItem').prop('checked', true);
                    }
                }
            });

            // Checkbox click event
            $(document).on('change', '.selectItem', function() {
                var id = $(this).val();
                if ($(this).is(':checked')) {
                    if (!selectedIds.includes(id)) selectedIds.push(id);
                } else {
                    selectedIds = selectedIds.filter(e => e != id);
                }
            });

            // Select All toggle
            $('#selectAll').on('change', function() {
                var checked = $(this).is(':checked');
                $('.selectItem').each(function() {
                    $(this).prop('checked', checked).trigger('change');
                });
            });

            // View Receipt button
            $('#viewReceiptBtn').on('click', function() {
                if (selectedIds.length === 0) {
                    alert('Please select at least one item!');
                    return;
                }

                $.ajax({
                    url: 'estimate-order/data',
                    data: {
                        selected_ids: selectedIds
                    },
                    success: function(response) {
                        var tbody = '';
                        var subtotal = 0;

                        response.data.forEach(function(item) {
                            var total = parseFloat(item.price) * parseInt(item
                                .quantity);
                            subtotal += total;
                            tbody += `<tr>
                        <td>${item.item_name}</td>
                        <td>${item.item_description}</td>
                        <td>${item.brand}</td>
                        <td>${item.unit}</td>
                        <td>${item.price}</td>
                        <td>${item.quantity}</td>
                        <td>${total.toFixed(2)}</td>
                    </tr>`;
                        });

                        $('#receiptTable tbody').html(tbody);
                        $('#subtotal').text(subtotal.toFixed(2));
                        var shipping = parseFloat($('#shippingFee').text());
                        $('#grandTotal').text('Php ' + (subtotal + shipping).toFixed(2));
                        $('#estimatedReceiptModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Failed to load receipt!');
                    }
                });
            });
            // 🗑️ Remove item button
            $(document).on('click', '.removeBtn', function() {
                var id = $(this).data('id');

                if (!confirm('Are you sure you want to remove this item?')) return;

                $.ajax({
                    url: 'estimate-order/remove/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.success);
                            $('#estimatedOrderTable').DataTable().ajax.reload();
                        } else {
                            alert(response.error || 'Failed to remove item.');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('An error occurred while removing the item.');
                    }
                });
            });


            // Place Order button
            $('#placeOrderBtn').on('click', function() {

                if (selectedIds.length === 0) {
                    alert('No items selected!');
                    return;
                }

                $.ajax({
                    url: 'estimate-order/place',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        item_ids: selectedIds
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.success + ' Receipt ID: ' + response.receipt_id);
                            $('#estimatedReceiptModal').modal('hide');
                            table.ajax.reload();
                            selectedIds = [];
                            $('#selectAll').prop('checked', false);
                        } else {
                            alert(response.error || 'Failed to place order.');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Error placing order.');
                    }
                });
            });
        });
    </script>
@endsection
