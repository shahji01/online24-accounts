@php
    use App\Helpers\CommonHelper;
@endphp

<div class="container-fluid">
  <form method="POST" action="{{ route('good-receipt-notes.store') }}">
    @csrf
    <input type="hidden" name="supplier_id" id="supplier_id" value="{{ $supplierId }}" />

    {{-- GRN Info --}}
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-lg-6">
            <label class="fw-semibold">GRN Date</label>
            <input type="date" name="grn_date" id="grn_date" class="form-control" value="{{ date('Y-m-d') }}" />
          </div>
          <div class="col-lg-6">
            <label class="fw-semibold">Description</label>
            <textarea name="description" id="description" class="form-control" rows="1">-</textarea>
          </div>
        </div>
      </div>
    </div>

    {{-- Purchase Orders Section --}}
    <div id="poContainer">
      <div class="po-item card border-0 shadow-sm mb-3" id="poRow_0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
          <span class="fw-semibold"><i class="fa fa-box"></i> Purchase Order Detail</span>
          <button type="button" class="btn btn-sm btn-danger remove-po d-none" data-id="0">
            <i class="fa fa-trash"></i> Remove
          </button>
        </div>
        <div class="card-body">
          <select name="po_data[0][po_data_detail]" id="po_data_detail_0" class="form-control po-selection mb-3" onchange="handleSelection(0)">
            <option value="">Select PO Detail</option>
            @foreach($purchaseOrders as $poRow)
              <option value="{{ $poRow->id.'<*>'.$poRow->purchase_order_id.'<*>'.$poRow->purchase_order_qty.'<*>'.$poRow->previous_receipt_qty }}">
                {{ $poRow->po_no }} | {{ CommonHelper::changeDateFormat($poRow->po_date) }} |
                {{ $poRow->product_name }} ({{ $poRow->size_name }}) | Qty: {{ $poRow->purchase_order_qty }} | Prev: {{ $poRow->previous_receipt_qty }}
              </option>
            @endforeach
          </select>
          <div id="poDataDetail0"></div>
        </div>
      </div>
    </div>

    {{-- Action Buttons --}}
    <div class="text-end mb-3">
      <button type="button" class="btn btn-outline-primary btn-sm" id="addMorePO">
        <i class="fa fa-plus"></i> Add Another PO
      </button>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-success px-4 py-2 fw-semibold">
        <i class="fa fa-save me-1"></i> Submit GRN
      </button>
    </div>
  </form>
</div>

<style>
  .batchRow {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background: #f9f9f9;
    padding: 12px;
    margin-bottom: 10px;
  }
  .po-item { transition: all 0.25s ease; }
  .po-item:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
  label { font-size: 0.9rem; color: #333; }
</style>

<script>
  let poCounter = 0;

  $(document).ready(function () {
    $('.po-selection').select2({ width: '100%' });

    // Add PO Row
    $('#addMorePO').click(function () {
      poCounter++;
      const html = createPORow(poCounter);
      $('#poContainer').append(html).hide().fadeIn(200);
      $('.po-selection').select2({ width: '100%' });
    });

    // Remove PO Row
    $(document).on('click', '.remove-po', function () {
      const id = $(this).data('id');
      $(`#poRow_${id}`).fadeOut(200, function () { $(this).remove(); });
    });

    // Add Batch
    $(document).on('click', '.add-batch', function () {
      const poId = $(this).data('po');
      const index = $(`#batchRows_${poId} .batchRow`).length;
      $(`#batchRows_${poId}`).append(renderBatchRow(poId, index)).hide().fadeIn(150);
    });

    // Remove Batch
    $(document).on('click', '.remove-batch', function () {
      const po = $(this).data('po');
      const idx = $(this).data('index');
      $(`#batch_${po}_${idx}`).fadeOut(150, function () {
        $(this).remove();
        updateTotalQty(po);
      });
    });

    // Qty Change
    $(document).on('input', '.batch-qty', function () {
      updateTotalQty($(this).data('po'));
    });
  });

  // Create PO Row Template
  function createPORow(id) {
    return `
      <div class="po-item card border-0 shadow-sm mb-3" id="poRow_${id}">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
          <span class="fw-semibold"><i class="fa fa-box"></i> Purchase Order Detail</span>
          <button type="button" class="btn btn-sm btn-danger remove-po" data-id="${id}">
            <i class="fa fa-trash"></i> Remove
          </button>
        </div>
        <div class="card-body">
          <select name="po_data[${id}][po_data_detail]" id="po_data_detail_${id}" class="form-control po-selection mb-3" onchange="handleSelection(${id})">
            <option value="">Select PO Detail</option>
            @foreach($purchaseOrders as $poRow)
              <option value="{{ $poRow->id.'<*>'.$poRow->purchase_order_id.'<*>'.$poRow->purchase_order_qty.'<*>'.$poRow->previous_receipt_qty }}">
                {{ $poRow->po_no }} | {{ CommonHelper::changeDateFormat($poRow->po_date) }} |
                {{ $poRow->product_name }} ({{ $poRow->size_name }}) | Qty: {{ $poRow->purchase_order_qty }} | Prev: {{ $poRow->previous_receipt_qty }}
              </option>
            @endforeach
          </select>
          <div id="poDataDetail${id}"></div>
        </div>
      </div>`;
  }

  // Handle Selection
  function handleSelection(id) {
    const selected = $('.po-selection').map((_, e) => $(e).val()?.split('<*>')[0]).get();
    const val = $(`#po_data_detail_${id}`).val();
    if (!val) return;

    const [poDataId, purchaseOrderId, poQty, prevQty] = val.split('<*>');
    const remainingQty = poQty - prevQty;

    if (selected.filter(v => v === poDataId).length > 1) {
      Swal.fire('Duplicate PO!', 'This PO detail is already selected.', 'warning');
      $(`#po_data_detail_${id}`).val('').trigger('change');
      $(`#poDataDetail${id}`).html('');
      return;
    }

    const html = `
      <div class="row g-3 mb-3">
        <input type="hidden" name="po_data[${id}][purchase_order_id]" value="${purchaseOrderId}" />
        <input type="hidden" name="po_data[${id}][po_data_id]" value="${poDataId}" />
        <div class="col-lg-4">
          <label class="fw-semibold">Quotation No</label>
          <input type="text" name="po_data[${id}][quotation_no]" class="form-control" />
        </div>
        <div class="col-lg-4">
          <label class="fw-semibold">Expiry Date</label>
          <input type="date" name="po_data[${id}][expiry_date]" class="form-control" value="${new Date().toISOString().split('T')[0]}" />
        </div>
        <div class="col-lg-4">
          <label class="fw-semibold">Remaining PO Qty</label>
          <input type="number" id="remaining_${id}" value="${remainingQty}" disabled class="form-control text-end" />
        </div>
      </div>

      <div class="batch-section border-top pt-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="fw-semibold mb-0"><i class="fa fa-layer-group"></i> Batch Details</h6>
          <button type="button" class="btn btn-sm btn-outline-info add-batch" data-po="${id}">
            <i class="fa fa-plus"></i> Add Batch
          </button>
        </div>
        <div id="batchRows_${id}">
          ${renderBatchRow(id, 0)}
        </div>
        <div class="mt-2 text-end">
          <small class="text-muted" id="qtyMessage_${id}"></small>
        </div>
      </div>`;
    $(`#poDataDetail${id}`).html(html);
  }

  // Batch Template
  function renderBatchRow(poId, idx) {
    return `
      <div class="batchRow" id="batch_${poId}_${idx}">
        <div class="row g-3 align-items-end">
          <div class="col-lg-5">
            <label class="fw-semibold">Batch No</label>
            <input type="text" name="po_data[${poId}][batches][${idx}][batch_no]" class="form-control" required />
          </div>
          <div class="col-lg-5">
            <label class="fw-semibold">Receipt Qty</label>
            <input type="number" name="po_data[${poId}][batches][${idx}][receive_qty]" class="form-control batch-qty" data-po="${poId}" required />
          </div>
          <div class="col-lg-2 text-end">
            <button type="button" class="btn btn-danger btn-sm remove-batch" data-po="${poId}" data-index="${idx}">
              <i class="fa fa-trash"></i>
            </button>
          </div>
        </div>
      </div>`;
  }

  // Qty Validation
  function updateTotalQty(poId) {
    const total = $(`#batchRows_${poId} .batch-qty`)
      .map((_, e) => +$(e).val() || 0)
      .get()
      .reduce((a, b) => a + b, 0);

    const msg = $(`#qtyMessage_${poId}`);
    msg.html(`<span class="text-primary fw-semibold">Total Batch Qty: ${total}</span>`);
  }
</script>
