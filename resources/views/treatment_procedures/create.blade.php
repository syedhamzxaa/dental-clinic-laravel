@extends('layouts.app')
@section('title','Add Procedure')
@section('content')

<div class="page-header">
    <div>
        <h1><i class="bi bi-clipboard2-plus me-2 text-primary"></i>Add Procedure</h1>
        <p class="text-muted">Plan #{{ $treatmentPlan->Plan_ID }} &nbsp;·&nbsp; BR10: At least one procedure required per plan. Tooth number must be 1–32.</p>
    </div>
    <a href="{{ route('medical-records.show', $treatmentPlan->Record_ID) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Record
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <form method="POST" action="{{ route('treatment-procedures.store', $treatmentPlan) }}">@csrf

                <div class="mb-3">
                    <label class="form-label">Procedure Code</label>
                    <input name="Procedure_Code"
                        class="form-control @error('Procedure_Code') is-invalid @enderror"
                        value="{{ old('Procedure_Code') }}"
                        placeholder="e.g. RCT-001, EXT-002" required>
                    <div class="form-text">Must be unique within this treatment plan</div>
                    @error('Procedure_Code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Procedure Name</label>
                    <input name="Procedure_Name"
                        class="form-control @error('Procedure_Name') is-invalid @enderror"
                        value="{{ old('Procedure_Name') }}"
                        placeholder="e.g. Root Canal Treatment" required>
                    @error('Procedure_Name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="form-label">Cost (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:8px 0 0 8px;background:#f8fafc;font-size:.83rem;">PKR</span>
                            <input name="Cost" type="number" step="0.01" min="0"
                                class="form-control @error('Cost') is-invalid @enderror"
                                style="border-radius:0 8px 8px 0;"
                                value="{{ old('Cost') }}" placeholder="0.00" required>
                        </div>
                        @error('Cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label">Tooth Number <span class="text-muted">(Optional)</span></label>
                        <input name="Tooth_Number" type="number" min="1" max="32"
                            class="form-control @error('Tooth_Number') is-invalid @enderror"
                            value="{{ old('Tooth_Number') }}" placeholder="1 – 32">
                        @error('Tooth_Number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-plus-circle me-1"></i>Add Procedure
                    </button>
                    <a href="{{ route('medical-records.show', $treatmentPlan->Record_ID) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4" style="background:#f8fafc;">
            <h6 class="fw-semibold mb-3"><i class="bi bi-tooth text-primary me-2"></i>Common Procedure Codes</h6>
            <div style="font-size:.8rem;color:#475569;">
                <div class="d-flex justify-content-between py-1 border-bottom"><span><code>RCT-001</code></span><span>Root Canal Treatment</span></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span><code>EXT-001</code></span><span>Simple Extraction</span></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span><code>EXT-002</code></span><span>Surgical Extraction</span></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span><code>SCL-001</code></span><span>Scaling &amp; Polishing</span></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span><code>BRC-001</code></span><span>Braces Fitting</span></div>
                <div class="d-flex justify-content-between py-1"><span><code>FIL-001</code></span><span>Composite Filling</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
