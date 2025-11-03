@php
    use App\Helpers\CommonHelper;
@endphp
@extends('layouts.layouts')

@section('content')
<div class="well_N">
    <div class="boking-wrp dp_sdw">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                {{ CommonHelper::displayPageTitle('Edit BOM') }}
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">
                <a href="{{ route('bom.index') }}" class="btn btn-success btn-xs">+ View List</a>
            </div>
        </div>

        <div class="row">
            <form method="POST" action="{{ route('bom.update', $bom->id) }}">
                @csrf
                @method('PUT')
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label class="sf-label">BOM Date</label>
                                <span class="rflabelsteric">*</span>
                                <input type="date" value="{{ old('bom_date', $bom->bom_date) }}" name="bom_date" class="form-control requiredField" />
                            </div>

                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label class="sf-label">BOM No</label>
                                <input type="text" value="{{ $bom->bom_no }}" name="bom_no" readonly class="form-control" />
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label class="sf-label">Remarks</label>
                                <textarea name="remarks" rows="2" class="form-control">{{ old('remarks', $bom->remarks) }}</textarea>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label class="sf-label">Finish Product</label>
                                <span class="rflabelsteric">*</span>
                                <select class="form-control" name="finish_product_id" id="finish_product_id">
                                    <option value="">Select Finish Product</option>
                                    @foreach ($finishProducts as $fRow)
                                        <option value="{{ $fRow['id'] }}" {{ $bom->finish_product_id == $fRow['id'] ? 'selected' : '' }}>
                                            {{ $fRow['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="table-responsive">
                            <table class="table table-bordered sf-table-list" id="bomTable">
                                <thead>
                                    <tr>
                                        <th>Raw Product</th>
                                        <th>Qty</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bomData as $index => $data)
                                        <tr id="row_{{ $index + 1 }}">
                                            <td>
                                                <select name="bomDataArray[{{ $index }}][row_product_id]" class="form-control">
                                                    <option value="">Select Raw Product</option>
                                                    @foreach ($rawProducts as $rRow)
                                                        <option value="{{ $rRow['id'] }}" {{ $rRow['id'] == $data->row_product_id ? 'selected' : '' }}>
                                                            {{ $rRow['name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="bomDataArray[{{ $index }}][qty]" value="{{ $data->qty }}" class="form-control" step="0.01" />
                                            </td>
                                            <td>
                                                <input type="text" name="bomDataArray[{{ $index }}][description]" value="{{ $data->description }}" class="form-control" />
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow({{ $index + 1 }})">Remove</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addMoreRows()">+ Add More</button>
                        </div>

                        <div class="text-right mt-3">
                            <button type="reset" class="btn btn-primary">Clear</button>
                            <button type="submit" class="btn btn-success">Update BOM</button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    let rowCounter = {{ count($bomData) }};

    function addMoreRows() {
        const newIndex = rowCounter + 1;
        const newRow = `
            <tr id="row_${newIndex}">
                <td>
                    <select name="bomDataArray[${newIndex}][row_product_id]" class="form-control">
                        <option value="">Select Raw Product</option>
                        @foreach ($rawProducts as $rRow)
                            <option value="{{ $rRow['id'] }}">{{ $rRow['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" name="bomDataArray[${newIndex}][qty]" step="0.01" class="form-control" /></td>
                <td><input type="text" name="bomDataArray[${newIndex}][description]" class="form-control" /></td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(${newIndex})">Remove</button></td>
            </tr>`;
        $('#bomTable tbody').append(newRow);
        rowCounter++;
    }

    function removeRow(index) {
        $('#row_' + index).remove();
    }
</script>
@endsection
