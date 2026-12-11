@extends('layouts.app')

@section('title', 'Edit Share Subscription')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-2" style="color: #00441b;">
                Share Subscription Payment
            </h3>
            <p class="text-muted mb-0">
                Submit your share subscription payment details.
            </p>
        </div>

        <a href="{{ route('user.share-subscription.show', $shareSubscription->share_subscription_id) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>

    {{-- PAYMENT STATUS --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h6 class="fw-bold mb-1">Payment Status</h6>
                    @if($shareSubscription->status === 'Returned')
                        <span class="badge bg-danger">
                            Returned
                        </span>
                    @endif
                </div>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-wallet2 me-2"></i>
                Payment Information
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('user.share-subscription.update', $shareSubscription->share_subscription_id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- APPLICANT INFORMATION --}}
                <h6 class="fw-bold text-success mb-3">
                    Applicant Information
                </h6>

                <div class="row mb-4">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Applicant Name
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="{{ Str::title($registration->full_name) }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input type="email"
                               class="form-control bg-light"
                               value="{{ $user->email }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Registration Number
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $registration->registration_no }}"
                               readonly>
                    </div>

                </div>

                <hr>

                {{-- PAYMENT INFORMATION --}}
                <h6 class="fw-bold text-success mb-3">
                    Payment Details
                </h6>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Purpose
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="Share Subscription"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Declared Amount (₱)
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="declared_amount"
                               class="form-control @error('declared_amount') is-invalid @enderror"
                               value="{{ old('declared_amount') }}"
                               min="0.01"
                               step="0.01"
                               placeholder="Enter amount"
                               required>

                        @error('declared_amount')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Payment Channel
                            <span class="text-danger">*</span>
                        </label>

                        <select name="payment_channel"
                                class="form-select @error('payment_channel') is-invalid @enderror"
                                required>

                            <option value="">Select Payment Channel</option>

                            <option value="GCash"
                                {{ old('payment_channel') == 'GCash' ? 'selected' : '' }}>
                                GCash
                            </option>

                            <option value="BDO"
                                {{ old('payment_channel') == 'BDO' ? 'selected' : '' }}>
                                BDO
                            </option>

                            <option value="MariBank"
                                {{ old('payment_channel') == 'MariBank' ? 'selected' : '' }}>
                                MariBank
                            </option>

                        </select>

                        @error('payment_channel')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Reference Number
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="transaction_ref_no"
                               class="form-control @error('transaction_ref_no') is-invalid @enderror"
                               value="{{ old('transaction_ref_no') }}"
                               placeholder="Enter transaction reference number"
                               required>

                        @error('transaction_ref_no')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Proof of Payment
                            <span class="text-danger">*</span>
                        </label>

                        <input type="file"
                            name="proof_of_payment"
                            class="form-control @error('proof_of_payment') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.pdf">

                        <small class="text-muted">
                            Accepted formats: JPG, JPEG, PNG, PDF.
                            Maximum file size: 5MB.
                        </small>

                        @error('proof_of_payment')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('user.share-subscription.show', $shareSubscription->share_subscription_id) }}"
                       class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-arrow-repeat me-1"></i>
                        Resubmit Payment
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection