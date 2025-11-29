@extends('layout.view-order')

@section('content')
    <div class="col-12 col-md-3">
        @include('layout.sidebar')
    </div>


    <div class="table-responsive">
        <div class="container mt-4">
            <h3 class="mb-3">All Orders</h3>
            <table id="ordersTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- View Order Modal -->
    <div class="modal fade" id="viewOrderModal" tabindex="-1" aria-labelledby="viewOrderLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body p-4" id="orderReceiptContent">
                    <!-- Store Header -->
                    <div style="text-align:center;">
                        <h4>
                            <div class="company-name text-center mb-3">BuildSync</div>
                        </h4>
                        <p>123 Main St, City</p>
                        <hr>
                    </div>

                    <!-- Order Info -->
                    <p><strong>Order #:</strong> <span id="orderId"></span></p>
                    <p><strong>Customer:</strong> <span id="orderCustomer"></span></p>
                    <p><strong>Date:</strong> <span id="orderDate"></span></p>
                    <p><strong>Status:</strong> <span id="orderStatus" class="badge bg-secondary"></span></p>
                    <hr>

                    <!-- Items Table -->
                    <table class="table table-sm table-borderless" style="width:100%; font-size:14px;">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Description</th>
                                <th>Unit</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="orderItems"></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th class="text-end" id="orderSubtotal">0.00</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Shipping:</th>
                                <th class="text-end" id="orderShipping">50.00</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Grand Total:</th>
                                <th class="text-end" id="orderTotal">0.00</th>
                            </tr>
                        </tfoot>
                    </table>

                    <hr>
                    <p style="text-align:center; font-size:12px;">Thank you for shopping with us!</p>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" id="printOrderBtn">Print</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#ordersTable').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: '{{ url('/view-order/data') }}',
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer_name',
                        name: 'customer_name'
                    },
                    {
                        data: 'ordered_date',
                        name: 'ordered_date'
                    },

                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]

            });

            // Approve order
            $(document).on('click', '.approveBtn', function() {
                const id = $(this).data('id');
                if (confirm('Approve this order?')) {
                    $.ajax({
                        url: 'view-order/approve/' + id,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            alert(response.success);
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('Failed to approve order.');
                        }
                    });
                }
            });
            $(document).on('click', '.rejectBtn', function() {
                let id = $(this).data('id');
                $.ajax({
                    url: 'view-order/reject/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            alert('Order rejected!');
                            table.ajax.reload();
                        }
                    }
                });
            });

            // Delete order
            $(document).on('click', '.deleteBtn', function() {
                const id = $(this).data('id');
                if (confirm('Are you sure you want to delete this order?')) {
                    $.ajax({
                        url: 'view-order/delete/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            alert(response.success);
                            table.ajax.reload();
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert('Failed to delete order.');
                        }
                    });
                }
            });
            // View Order Button
            $(document).on('click', '.viewBtn', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: 'view-order/view/' + id,
                    type: 'GET',
                    success: function(res) {
                        if (res.success) {
                            const order = res.data;

                            $('#orderId').text(order.id);
                            $('#orderCustomer').text(order.customer_name);
                            $('#orderDate').text(order.ordered_date);
                            $('#orderStatus').text(order.status);

                            let tbody = '';
                            let subtotal = 0;

                            order.items.forEach(item => {
                                let itemSubtotal = parseFloat(item.subtotal);
                                subtotal += itemSubtotal;

                                tbody += `
                        <tr>
                            <td>${item.name}</td>
                            <td>${item.description}</td>
                            <td >${item.unit}</td>
                            <td class="text-center">${item.quantity}</td>
                            <td class="text-end">${parseFloat(item.price).toFixed(2)}</td> 
                            <td class="text-end">${itemSubtotal.toFixed(2)}</td>
                        </tr>`;
                            });

                            $('#orderItems').html(tbody);
                            $('#orderSubtotal').text(subtotal.toFixed(2));
                            let shipping = parseFloat($('#orderShipping').text());
                            $('#orderTotal').text((subtotal + shipping).toFixed(2));

                            $('#viewOrderModal').modal('show');
                        } else {
                            alert('Order not found.');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Error loading order details.');
                    }
                });
            });

            // Print order receipt
            $(document).on('click', '#printOrderBtn', function() {
                const id = $('#orderId').text(); // Make sure you have a hidden span with receipt ID
                window.location.href = 'view-order/pdf/' + id;
            });
        });
    </script>
@endsection
