@php
    use App\Helpers\CommonHelper;
@endphp
@extends('layouts.layouts')
@section('content')
<div class="well_N">
    <div class="boking-wrp dp_sdw">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                {{ CommonHelper::displayPageTitle('Edit Material Request') }}
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">
                <a href="{{ route('gate-pass.index') }}" class="btn btn-success btn-xs">+ View List</a>
            </div>
        </div>
        <div class="row">
        <form method="POST" action="{{ route('gate-pass.update', $gatePass->id) }}">
            @csrf
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel-body">

                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Gate Pass Date</label>
                                    <span class="rflabelsteric"><strong>*</strong></span>
                                    <input type="date" class="form-control requiredField"
                                        name="gate_pass_date"
                                        id="gate_pass_date"
                                        value="{{ old('gate_pass_date', $gatePass->gate_pass_date) }}"
                                        required />
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Gate In Time</label>
                                    <input type="time" class="form-control"
                                        name="gate_in_time"
                                        id="gate_in_time"
                                        value="{{ old('gate_in_time', $gatePass->gate_in_time) }}" />
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Gate Out Time</label>
                                    <input type="time" class="form-control"
                                        name="gate_out_time"
                                        id="gate_out_time"
                                        value="{{ old('gate_out_time', $gatePass->gate_out_time) }}" />
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Type</label>
                                    <span class="rflabelsteric"><strong>*</strong></span>
                                    <select class="form-control select2" name="type" id="type" required>
                                        <option value="">Select Type</option>
                                        <option value="inward" {{ old('type', $gatePass->type) == 'inward' ? 'selected' : '' }}>Inward</option>
                                        <option value="outward" {{ old('type', $gatePass->type) == 'outward' ? 'selected' : '' }}>Outward</option>
                                    </select>
                                </div>
                            </div>

                            <div class="lineHeight">&nbsp;</div>

                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Vehicle No</label>
                                    <input type="text" name="vehicle_no" id="vehicle_no" class="form-control"
                                        value="{{ old('vehicle_no', $gatePass->vehicle_no) }}"
                                        placeholder="Enter vehicle number">
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Driver Name</label>
                                    <input type="text" name="driver_name" id="driver_name" class="form-control"
                                        value="{{ old('driver_name', $gatePass->driver_name) }}"
                                        placeholder="Enter driver name">
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Driver CNIC</label>
                                    <input type="text" name="driver_cnic" id="driver_cnic" class="form-control"
                                        value="{{ old('driver_cnic', $gatePass->driver_cnic) }}"
                                        placeholder="Enter CNIC">
                                </div>

                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label class="sf-label">Description</label>
                                    <textarea name="description" id="description" rows="2" cols="50" style="resize:none;"
                                            class="form-control"
                                            placeholder="description">{{ old('description', $gatePass->description) }}</textarea>
                                </div>
                            </div>

                            <div class="lineHeight">&nbsp;</div>

                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <label>Purchase Orders</label>
                              <select name="po_ids[]" id="po_ids" class="form-control select2" multiple>
                                    <option value="">Select Purchase Orders</option>
                                    @foreach($purchaseOrders as $po)
                                        <option value="{{ $po->id }}"
                                            {{ in_array($po->id, old('po_ids', $selectedPoIds)) ? 'selected' : '' }}>
                                            {{ $po->po_no }}
                                        </option>
                                    @endforeach
                                </select>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="lineHeight">&nbsp;</div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                    <button type="reset" id="reset" class="btn btn-primary">Reset</button>
                    <button type="submit" class="btn btn-sm btn-success">Update</button>
                </div>
            </div>
        </form>

        </div>
    </div>
</div>

<script>
</script>
@endsection
