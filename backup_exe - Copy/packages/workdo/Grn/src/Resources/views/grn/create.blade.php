@extends('layouts.main')

@section('page-title')
    {{ __('Create GRN') }}
@endsection

@section('content')
<div class="card">
    <div class="card-body">

        <div class="mb-3">
            <label class="form-label">PO Number</label>
            <input type="text" id="po_number" class="form-control" placeholder="Example: PO-0001">
            <small class="text-muted">Enter PO number to load items</small>
        </div>

        {{-- Vendor Details Box --}}
        <div id="vendorBox" class="mb-3" style="display:none;">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2">Vendor Details</h6>
                    <div><b>Name:</b> <span id="vendor_name">-</span></div>
                    <div><b>Email:</b> <span id="vendor_email">-</span></div>
                </div>
            </div>
        </div>

        <form action="{{ route('grn.store') }}" method="POST" id="grnForm" style="display:none;">
            @csrf

            <input type="hidden" name="po_id" id="po_id">
            <input type="hidden" name="vendor_id" id="vendor_id">

            {{-- ✅ Received Date --}}
            <div class="mb-3">
                <label class="form-label">Received Date</label>
                <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <h6 class="mt-3">Items</h6>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-end">Price</th>
                            <th class="text-center">Ordered Qty</th>
                            <th>Received Qty</th>
                        </tr>
                    </thead>
                    <tbody id="items_body"></tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-success">Create GRN</button>
        </form>

    </div>
</div>

<script>
document.getElementById('po_number').addEventListener('change', function () {
    const poNumber = this.value.trim();
    if (!poNumber) return;

    fetch(`/grn/get-po/${poNumber}`)
        .then(r => r.json())
        .then(data => {
            if (!data.status) {
                alert(data.message || 'PO not found');
                document.getElementById('grnForm').style.display = 'none';
                document.getElementById('vendorBox').style.display = 'none';
                return;
            }

            // set hidden fields
            document.getElementById('po_id').value = data.po_id;
            document.getElementById('vendor_id').value = data.vendor_id;

            // vendor box
            document.getElementById('vendor_name').innerText = data.vendor?.name ?? '-';
            document.getElementById('vendor_email').innerText = data.vendor?.email ?? '-';
            document.getElementById('vendorBox').style.display = 'block';

            // build items
            let html = '';
            data.items.forEach(item => {
                const price = Number(item.price || 0);

                html += `
                    <tr>
                        <td>
                            ${item.product_name}
                            <input type="hidden" name="product_id[]" value="${item.product_id}">
                        </td>

                        <td class="text-end">
                            ${price.toFixed(2)}
                            <input type="hidden" name="price[]" value="${price}">
                        </td>

                        <td class="text-center">
                            ${item.ordered_qty}
                            <input type="hidden" name="ordered_qty[]" value="${item.ordered_qty}">
                        </td>

                        <td>
                            <input type="number" class="form-control"
                                   name="received_qty[]" min="0"
                                   value="${item.ordered_qty}" required>
                        </td>
                    </tr>
                `;
            });

            document.getElementById('items_body').innerHTML = html;
            document.getElementById('grnForm').style.display = 'block';
        })
        .catch(() => {
            alert('Error loading PO');
            document.getElementById('grnForm').style.display = 'none';
            document.getElementById('vendorBox').style.display = 'none';
        });
});
</script>
@endsection
