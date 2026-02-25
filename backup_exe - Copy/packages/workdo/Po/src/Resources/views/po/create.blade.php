@extends('layouts.main')

@section('page-title')
    {{ __('Create Purchase Order') }}
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('po.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">PO Number</label>
                    <input type="text" class="form-control" value="Will be auto generated" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <input type="text" class="form-control" value="Draft" disabled>
                </div>
                <div class="mb-3">
    <label class="form-label">Vendor</label>
    <select name="vendor_id" class="form-control" required>
        <option value="">Select Vendor</option>
        @foreach(($vendors ?? []) as $v)
            <option value="{{ $v->id }}">
                {{ $v->name }} @if(!empty($v->email)) ({{ $v->email }}) @endif
            </option>
        @endforeach
    </select>
</div>


                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>

                <hr>

                <h5 class="mb-3">Items</h5>

                <div class="table-responsive">
                    <table class="table align-middle" id="po-items-table">
                        <thead>
                            <tr>
                                <th style="width: 45%;">Product</th>
                                <th style="width: 15%;">Qty</th>
                                <th style="width: 20%;">Price</th>
                                <th style="width: 15%;">Subtotal</th>
                                <th style="width: 5%;"></th>
                            </tr>
                        </thead>
                        <tbody id="po-items-body">
                            <tr class="po-item-row">
                                <td>
                                    <select name="product_id[]" class="form-control product-select" required>
                                        <option value="">Select Product</option>
                                        @foreach(($products ?? []) as $p)
                                            <option value="{{ $p->id }}" data-price="{{ $p->price }}">
                                                {{ $p->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="quantity[]" class="form-control qty" value="1" min="1" required>
                                </td>
                                <td>
                                    <input type="number" name="price[]" class="form-control price" value="0" min="0" step="0.01" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control subtotal" value="0.00" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-danger remove-row">&times;</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-primary" id="add-row">+ Add Item</button>

                <div class="mt-4 d-flex justify-content-end">
                    <div style="min-width: 300px;">
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong id="po-total">0.00</strong>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Save PO</button>
                    <a href="{{ route('po.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

    <script>
        function recalcRow(row) {
            const qty = parseFloat(row.querySelector('.qty')?.value || 0);
            const price = parseFloat(row.querySelector('.price')?.value || 0);
            const subtotal = qty * price;
            row.querySelector('.subtotal').value = subtotal.toFixed(2);
        }

        function recalcTotal() {
            let total = 0;
            document.querySelectorAll('#po-items-body .po-item-row').forEach(row => {
                const sub = parseFloat(row.querySelector('.subtotal')?.value || 0);
                total += sub;
            });
            document.getElementById('po-total').innerText = total.toFixed(2);
        }

        function wireRow(row) {
            row.querySelector('.product-select')?.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                const price = selected.getAttribute('data-price') || 0;
                row.querySelector('.price').value = parseFloat(price).toFixed(2);
                recalcRow(row);
                recalcTotal();
            });

            row.querySelector('.qty')?.addEventListener('input', function() {
                recalcRow(row);
                recalcTotal();
            });

            row.querySelector('.price')?.addEventListener('input', function() {
                recalcRow(row);
                recalcTotal();
            });

            row.querySelector('.remove-row')?.addEventListener('click', function() {
                const rows = document.querySelectorAll('#po-items-body .po-item-row');
                if (rows.length > 1) {
                    row.remove();
                    recalcTotal();
                }
            });
        }

        document.getElementById('add-row').addEventListener('click', function() {
            const body = document.getElementById('po-items-body');
            const firstRow = body.querySelector('.po-item-row');
            const newRow = firstRow.cloneNode(true);

            // reset values
            newRow.querySelector('.product-select').value = '';
            newRow.querySelector('.qty').value = 1;
            newRow.querySelector('.price').value = 0;
            newRow.querySelector('.subtotal').value = '0.00';

            body.appendChild(newRow);
            wireRow(newRow);
        });

        // wire initial row
        document.querySelectorAll('#po-items-body .po-item-row').forEach(wireRow);
        recalcRow(document.querySelector('#po-items-body .po-item-row'));
        recalcTotal();
    </script>
@endsection
