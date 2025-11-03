@php
    use App\Helpers\CommonHelper;
@endphp
@extends('layouts.layouts')
@section('content')
<div class="well_N">
	<div class="boking-wrp dp_sdw">
	    <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                {{CommonHelper::displayPageTitle('Add New Gate Pass')}}
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">
                <a href="{{ route('gate-pass.index') }}" class="btn btn-success btn-xs">+ View List</a>
            </div>
        </div>
        <div class="row">
            <form method="POST" action="{{ route('gate-pass.store') }}">
                @csrf

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel-body">

                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Type</label>
                                        <span class="rflabelsteric"><strong>*</strong></span>
                                        <select class="form-control select2" name="type" id="type" required>
                                            <option value="">Select Type</option>
                                            <option value="inward">Inward</option>
                                            <option value="outward">Outward</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Gate Pass Date</label>
                                        <span class="rflabelsteric"><strong>*</strong></span>
                                        <input type="date" class="form-control requiredField" name="gate_pass_date" id="gate_pass_date" value="{{ date('Y-m-d') }}" required />
                                    </div>
                            
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Gate In Time</label>
                                        <input type="time" class="form-control" name="gate_in_time" id="gate_in_time" />
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Gate Out Time</label>
                                        <input type="time" class="form-control" name="gate_out_time" id="gate_out_time" />
                                    </div>
                                </div>

                                <div class="lineHeight">&nbsp;</div>

                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Vehicle No</label>
                                        <input type="text" name="vehicle_no" id="vehicle_no" class="form-control" placeholder="Enter vehicle number">
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Driver Name</label>
                                        <input type="text" name="driver_name" id="driver_name" class="form-control" placeholder="Enter driver name">
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Driver CNIC</label>
                                        <input type="text" name="driver_cnic" id="driver_cnic" class="form-control" placeholder="Enter CNIC">
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <label class="sf-label">Remarks</label>
                                        <textarea name="remarks" id="remarks" rows="2" cols="50" style="resize:none;" class="form-control" placeholder="Remarks"></textarea>
                                    </div>
                                </div>

                                <div class="lineHeight">&nbsp;</div>
                            <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label>Purchase Orders</label>
                                <select name="po_ids[]" id="po_ids" class="form-control select2" multiple>
                                    <option value="">Select Purchase Orders</option>
                                    @foreach($purchaseOrders as $po)
                                        <option value="{{ $po->id }}">{{ $po->po_no }}</option>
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
                        <button type="reset" id="reset" class="btn btn-primary">Clear Form</button>
                        <button type="submit" class="btn btn-sm btn-success">Submit</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>
@endsection


