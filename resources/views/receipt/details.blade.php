<div class="p-3">
    <h4>Receipt #{{ $receipt->id }}</h4>
    <hr>
    <p><strong>Customer:</strong>
        {{ $receipt->user ? $receipt->user->first_name . ' ' . $receipt->user->last_name : 'N/A' }}</p>
    <p><strong>Date:</strong> {{ $receipt->ordered_date }}</p>
    <p><strong>Status:</strong> {{ $receipt->status }}</p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Brand</th>
                <th>Price (₱)</th>
                <th>Quantity</th>
                <th>Total (₱)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($receipt->items as $item)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->brand }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Total:</th>
                <th>{{ number_format($receipt->total_amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>
