@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-4">New Sale (Invoice)</h1>

<form method="POST" action="{{ route('sales.store') }}" class="space-y-4">
    @csrf

    {{-- CUSTOMER BOX --}}
    <div class="bg-white rounded p-4 shadow">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Customer</h2>
            <div class="flex items-center gap-2">
                <button type="button" id="clearCustomer"
                        class="px-3 py-2 rounded border text-sm">
                    Clear
                </button>
            </div>
        </div>

        {{-- Existing customer select --}}
        <div class="mb-4">
            <label class="text-sm">Select Existing Customer (optional)</label>
            <select name="customer_id" id="customer_id"
                    class="w-full border rounded px-3 py-2">
                <option value="">-- Select customer --</option>

                @foreach(($customers ?? []) as $c)
                    <option value="{{ $c->id }}"
                        data-name="{{ $c->name }}"
                        data-phone="{{ $c->phone }}"
                        data-email="{{ $c->email }}"
                        data-address="{{ $c->address }}"
                        {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $c->phone }})
                    </option>
                @endforeach
            </select>

        </div>

        {{-- Customer inputs --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label class="text-sm">Customer Name</label>
                <input name="customer_name" id="customer_name"
                       value="{{ old('customer_name') }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="text-sm">Customer Phone</label>
                <input name="customer_phone" id="customer_phone"
                       value="{{ old('customer_phone') }}"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="text-sm">Customer Email (optional)</label>
                <input name="email" id="email"
                       value="{{ old('email') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="text-sm">Customer Address (optional)</label>
                <input name="address" id="address"
                       value="{{ old('address') }}"
                       class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
            <div>
                <label class="text-sm">Sale Date/Time</label>
                <input name="sold_at"
                       value="{{ old('sold_at') }}"
                       class="w-full border rounded px-3 py-2"
                       type="datetime-local">
            </div>

            <div class="md:col-span-2">
                <label class="text-sm">Notes (optional)</label>
                <input name="notes" value="{{ old('notes') }}"
                       class="w-full border rounded px-3 py-2">
            </div>
        </div>
    </div>

    {{-- ITEMS BOX --}}
    <div class="bg-white rounded p-4 shadow overflow-x-auto">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Items</h2>
            <button type="button" id="addRow"
                    class="px-3 py-2 rounded bg-gray-900 text-white text-sm">
                Add Item
            </button>
        </div>

        <table class="w-full text-sm" id="itemsTable">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Product</th>
                    <th>Stock</th>
                    <th>Unit Price</th>
                    <th>Qty</th>
                    <th>Line Total</th>
                    <th class="w-20"></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mt-4">
            <div>
                <label class="text-sm">Discount</label>
                <input name="discount" id="discount"
                       value="{{ old('discount', 0) }}"
                       class="w-full border rounded px-3 py-2"
                       type="number" step="0.01" min="0">
            </div>
            <div>
                <label class="text-sm">Tax</label>
                <input name="tax" id="tax"
                       value="{{ old('tax', 0) }}"
                       class="w-full border rounded px-3 py-2"
                       type="number" step="0.01" min="0">
            </div>
            <div>
                <label class="text-sm">Paid</label>
                <input name="paid" id="paid"
                       value="{{ old('paid', 0) }}"
                       class="w-full border rounded px-3 py-2"
                       type="number" step="0.01" min="0">
            </div>
            <div class="bg-gray-50 rounded p-3">
                <div class="text-sm text-gray-600">Grand Total</div>
                <div class="text-xl font-semibold" id="grandTotal">0.00</div>
                <div class="text-sm text-gray-600 mt-1">
                    Due: <span class="font-semibold" id="dueTotal">0.00</span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <button class="bg-gray-900 text-white px-4 py-2 rounded">Create Invoice</button>
        <a class="underline" href="{{ route('sales.index') }}">Back</a>
    </div>
</form>

<script>
    // ---------- CUSTOMER SELECT/LOCK ----------
    (function(){
        const select = document.getElementById('customer_id');
        const clearBtn = document.getElementById('clearCustomer');

        const fields = {
            name: document.getElementById('customer_name'),
            phone: document.getElementById('customer_phone'),
            email: document.getElementById('email'),
            address: document.getElementById('address'),
        };

        function setDisabled(disabled){
            Object.values(fields).forEach(el => el.disabled = disabled);
        }
        function fill(opt){
            fields.name.value = opt.dataset.name || '';
            fields.phone.value = opt.dataset.phone || '';
            fields.email.value = opt.dataset.email || '';
            fields.address.value = opt.dataset.address || '';
        }
        function clearFields(){
            fields.name.value = '';
            fields.phone.value = '';
            fields.email.value = '';
            fields.address.value = '';
        }

        select.addEventListener('change', () => {
            const opt = select.options[select.selectedIndex];
            if(!select.value){
                setDisabled(false);
                return;
            }
            fill(opt);
            setDisabled(true);
        });

        clearBtn.addEventListener('click', () => {
            select.value = '';
            setDisabled(false);
            clearFields();
            fields.name.focus();
        });

        window.addEventListener('load', () => {
            if(select.value){
                const opt = select.options[select.selectedIndex];
                fill(opt);
                setDisabled(true);
            }
        });
    })();

    // ---------- ITEMS ----------
    let rowIndex = 0;

    const products = @json($productsJs ?? []);
    const tbody = document.querySelector('#itemsTable tbody');
    const addRowBtn = document.getElementById('addRow');

    function money(n){
        const num = Number.isFinite(n) ? n : 0;
        return (Math.round(num * 100) / 100).toFixed(2);
    }

    function recalc(){
        let subtotal = 0;

        tbody.querySelectorAll('tr').forEach(tr => {
            const qtyEl  = tr.querySelector('.qty');
            const unitEl = tr.querySelector('.unit');
            const stockEl = tr.querySelector('.stockHidden');

            const qty  = parseInt(qtyEl.value || 0, 10);
            const unit = parseFloat(unitEl.value || 0);
            const stock = parseInt(stockEl.value || 0, 10);

            // Stock validation (stock > 0 হলে qty limit)
            if (stock > 0 && qty > stock) {
                qtyEl.value = stock;
            }
            if (parseInt(qtyEl.value || 0, 10) < 1) {
                qtyEl.value = 1;
            }

            const finalQty = parseInt(qtyEl.value || 0, 10);
            const line = finalQty * unit;

            tr.querySelector('.lineTotal').textContent = money(line);
            subtotal += line;
        });

        const discount = parseFloat(document.getElementById('discount').value || 0);
        const tax = parseFloat(document.getElementById('tax').value || 0);
        const paid = parseFloat(document.getElementById('paid').value || 0);

        const grand = Math.max(0, subtotal - discount + tax);
        const due = Math.max(0, grand - paid);

        document.getElementById('grandTotal').textContent = money(grand);
        document.getElementById('dueTotal').textContent = money(due);
    }

    function newRow(){
        const idx = rowIndex++;
        const tr = document.createElement('tr');
        tr.className = 'border-b';
        tr.dataset.idx = String(idx);

        const prodOptions = products.map(p => {
            const label = `${p.name} (${p.sku})`;
            return `<option value="${p.id}"
                            data-price="${p.price}"
                            data-stock="${p.stock}">${label}</option>`;
        }).join('');

        tr.innerHTML = `
            <td class="py-2 pr-2">
                <select class="prod w-full border rounded px-2 py-1"
                        name="items[${idx}][product_id]" required>
                    <option value="">-- Select --</option>
                    ${prodOptions}
                </select>
            </td>

            <td class="pr-2">
                <span class="stock text-gray-700">-</span>
                <input type="hidden" class="stockHidden" value="0">
            </td>

            <td class="pr-2">
                <input class="unit w-28 border rounded px-2 py-1"
                       name="items[${idx}][unit_price]"
                       type="number" step="0.01" min="0" value="0" required>
            </td>

            <td class="pr-2">
                <input class="qty w-20 border rounded px-2 py-1"
                       name="items[${idx}][qty]"
                       type="number" min="1" value="1" required>
            </td>

            <td class="pr-2">
                <span class="lineTotal">0.00</span>
            </td>

            <td class="text-right">
                <button type="button" class="remove text-red-700 underline">Remove</button>
            </td>
        `;

        const prodSel = tr.querySelector('.prod');
        const unitInp = tr.querySelector('.unit');
        const qtyInp  = tr.querySelector('.qty');
        const stockTxt = tr.querySelector('.stock');
        const stockHidden = tr.querySelector('.stockHidden');

        prodSel.addEventListener('change', (e) => {
            const opt = e.target.selectedOptions[0];
            if(!opt) return;

            const price = parseFloat(opt.dataset.price || 0);
            const stock = parseInt(opt.dataset.stock || 0, 10);

            unitInp.value = Number.isFinite(price) ? price : 0;
            stockTxt.textContent = String(stock);
            stockHidden.value = String(stock);

            if (stock > 0 && parseInt(qtyInp.value || 1, 10) > stock) {
                qtyInp.value = stock;
            }

            recalc();
        });

        unitInp.addEventListener('input', recalc);
        qtyInp.addEventListener('input', recalc);

        tr.querySelector('.remove').addEventListener('click', () => {
            tr.remove();
            recalc();
        });

        tbody.appendChild(tr);
        recalc();
    }

    addRowBtn.addEventListener('click', newRow);
    ['discount','tax','paid'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', recalc);
    });

    // create first row
    newRow();
</script>
@endsection
