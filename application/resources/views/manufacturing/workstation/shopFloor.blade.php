@extends('layout.wrapper')
@section('title', 'Shop Floor')

@section('content')
    {{-- This button is fixed to the bottom-center of the screen to open the modal. --}}
    <div class="shop-floor-button">
        <button class="btn btn-info shadow" id="openModalBtn" data-bs-toggle="modal" data-bs-target="#workCenterModal">
            Activate Your Work Centers
        </button>
    </div>

    <div class="modal fade" id="workCenterModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">Activate your Work Centers</h5>
                    <button type="button" class="btn-close" id="closeModalBtnTop" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-column flex-md-row flex-wrap gap-3">

                        <div class="form-check custom-checkbox-button w-100">
                            <input class="form-check-input" type="checkbox" value="Assembly 1" id="workCenter1" checked>
                            <label class="form-check-label" for="workCenter1">
                                Assembly 1
                            </label>
                        </div>

                        <div class="form-check custom-checkbox-button w-100">
                            <input class="form-check-input" type="checkbox" value="Drill 1" id="workCenter2">
                            <label class="form-check-label" for="workCenter2">
                                Drill 1
                            </label>
                        </div>

                        <div class="form-check custom-checkbox-button w-100">
                            <input class="form-check-input" type="checkbox" value="Assembly 2" id="workCenter3">
                            <label class="form-check-label" for="workCenter3">
                                Assembly 2
                            </label>
                        </div>

                    </div>
                </div>
                <div class="modal-footer justify-content-start">
                    <button id="confirmBtn" type="button" class="btn btn-primary fw-bold px-4">
                        Confirm
                    </button>
                    <button id="cancelBtn" type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .shop-floor-button {
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;
        }

        #openModalBtn:hover {
            background-color: #8d3944 !important;
            border-color: #8d3944 !important;
            opacity: 1 !important;
        }

        .page-wrapper {
            background-image: url('{{ asset('public/images/drawing.svg') }}') !important;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            margin-left: 0 !important;
        }

        /* Custom styles to make checkboxes look like selectable buttons */
        .custom-checkbox-button .form-check-input {
            display: none;
        }

        .custom-checkbox-button .form-check-label {
            display: block;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.75rem 2.5rem 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            position: relative;
            user-select: none;
        }

        /* Custom checkbox indicator */
        .custom-checkbox-button .form-check-label::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            border: 1px solid #adb5bd;
            border-radius: 0.25rem;
            background-color: #fff;
        }

        /* Styles for when the checkbox is checked */
        .custom-checkbox-button .form-check-input:checked+.form-check-label {
            border-color: #0d6efd;
            background-color: #e7f1ff;
        }

        .custom-checkbox-button .form-check-input:checked+.form-check-label::after {
            border-color: #0d6efd;
            background-color: #0d6efd;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10l3 3l6-6'/%3e%3c/svg%3e");
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Using jQuery to hide navigation elements for a focused "shop floor" view.
        $(document).ready(function() {
            $('.top-bar').hide();
            $('.sidebar').addClass('d-none');
        });
    </script>
@endpush
