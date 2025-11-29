@extends('layout.receipt')

@section('styles')

@section('content')
    <div>
        @include('layout.sidebar')
    </div>

    <div class="container mt-4">
        <h3 class="mb-3">My Receipts</h3>
        <table id="receiptTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Receipt ID</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- View Receipt Modal -->
    <div class="modal fade" id="viewReceiptModal" tabindex="-1" aria-labelledby="viewReceiptLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body p-4" id="receiptContent">
                    <div style="text-align:center;">
                        <h4>
                            <div class="company-name text-center mb-3">BuildSync</div>
                        </h4>
                        <p>123 Main St, City</p>
                        <hr>
                    </div>

                    <p><strong>Receipt #:</strong> <span id="receiptId"></span></p>
                    <p><strong>Customer:</strong> <span id="receiptCustomer"></span></p>
                    <p><strong>Date:</strong> <span id="receiptDate"></span></p>
                    <hr>

                    <table class="table table-sm table-borderless" style="width:100%; font-size:14px;">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody id="receiptItems"></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th class="text-end" id="receiptSubtotal">0.00</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Shipping:</th>
                                <th class="text-end" id="receiptShipping">50.00</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Grand Total:</th>
                                <th class="text-end" id="receiptTotal">0.00</th>
                            </tr>
                        </tfoot>
                    </table>

                    <hr>
                    <p style="text-align:center; font-size:12px;">Thank you for shopping with us!</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#receiptTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/receipt/data',
                columns: [{
                        data: 'id',
                        name: 'id'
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
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // View Receipt button click
            $(document).on('click', '.viewPDF', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: '/receipts/pdf/' + id,
                    type: 'GET',
                    success: function(res) {
                        $('#receiptId').text(id);
                        $('#receiptCustomer').text(res.customer_name);
                        $('#receiptDate').text(res.ordered_date);

                        let tbody = '';
                        let subtotal = 0;
                        res.items.forEach(item => {
                            let total = parseFloat(item.subtotal);
                            subtotal += total;
                            tbody += `
                        <tr>
                            <td>${item.name}</td>
                            <td class="text-center">${item.quantity}</td>
                            <td class="text-end">${parseFloat(item.price).toFixed(2)}</td>
                            <td class="text-end">${total.toFixed(2)}</td>
                        </tr>`;
                        });

                        $('#receiptItems').html(tbody);
                        $('#receiptSubtotal').text(subtotal.toFixed(2));
                        let shipping = parseFloat($('#receiptShipping').text());
                        $('#receiptTotal').text((subtotal + shipping).toFixed(2));

                        $('#viewReceiptModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Failed to load receipt!');
                    }
                });
            });
        });
    </script>
@endsection
