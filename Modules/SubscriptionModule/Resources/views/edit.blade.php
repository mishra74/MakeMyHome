@extends('adminmodule::layouts.master')

@push('css_or_js')
    <link rel="stylesheet" href="{{asset('assets/admin-module')}}/plugins/select2/select2.min.css"/>
    <link rel="stylesheet" href="{{asset('assets/admin-module')}}/plugins/dataTables/jquery.dataTables.min.css"/>
    <link rel="stylesheet" href="{{asset('assets/admin-module')}}/plugins/wysiwyg-editor/froala_editor.min.css"/>
@endpush

@section('content')
    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrap mb-3">
                        <h2 class="page-title">Edit Subscription Plan</h2>
                    </div>

                    <div class="card">
                        <div class="card-body p-30">
                            <div>
                                @php($language= Modules\BusinessSettingsModule\Entities\BusinessSettings::where('key_name','system_language')->first())
                                @php($default_lang = str_replace('_', '-', app()->getLocale()))
                              
                                @if($language)
                                    <ul class="nav nav--tabs border-color-primary mb-4">
                                        <li class="nav-item">
                                            <a class="nav-link lang_link active"
                                               href="#"
                                               id="default-link">Default</a>
                                        </li>
                                        @foreach ($language?->live_values as $lang)
                                            <li class="nav-item">
                                                <a class="nav-link lang_link"
                                                   href="#"
                                                   id="{{ $lang['code'] }}-link">{{ get_language_name($lang['code']) }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                                  
                                <form action="{{route('subscriptionmodule.update', $plan->id)}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-30">
                                                <div class="form-floating form-floating__icon">
                                                    <input type="text" class="form-control" name="name" required
                                                           placeholder="Plan Name *" value="{{ old('name', $plan->name) }}">
                                                    <label>Plan Name *</label>
                                                    <span class="material-icons">title</span>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-30">
                                                <div class="form-floating form-floating__icon">
                                                    <input type="number" class="form-control" name="price" min="0"
                                                           step="0.01" required
                                                           placeholder="price *" value="{{ old('price', $plan->price) }}">
                                                    <label>Price *</label>
                                                    <span class="material-icons">attach_money</span>
                                                </div>
                                            </div>

                                            <div class="mb-30">
                                                <div class="form-floating">
                                                    <select class="form-select" name="status" required>
                                                        <option value="active" {{ $plan->status == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ $plan->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                    <label>Subscription Status *</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="mb-30">
                                                <div class="form-floating">
                                                    <input type="datetime-local" class="form-control" name="start_date" 
                                                           placeholder="start_date" 
                                                           value="{{ old('start_date', $plan->start_date ? \Carbon\Carbon::parse($plan->start_date)->format('Y-m-d\TH:i') : '') }}"
>
                                                    <label>Start Date</label>
                                                </div>
                                            </div>

                                            <div class="mb-30">
                                                <div class="form-floating">
                                                    <input type="datetime-local" class="form-control" name="end_date" 
                                                           placeholder="end_date"
                                                           value="{{ old('end_date', $plan->end_date ? \Carbon\Carbon::parse($plan->end_date)->format('Y-m-d\TH:i') : '') }}">
                                                    <label>End Date</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Description Fields -->
                                        <div class="col-12">
                                            <div class="form-floating mb-30">
                                                <textarea class="form-control" name="description" rows="5"
                                                          placeholder="Description">{{ old('description', $plan->description) }}</textarea>
                                                <label>Description</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-3 mt-4">
                                        <button type="reset" class="btn btn--secondary">
                                            Reset
                                        </button>
                                        <button type="submit" class="btn btn--primary">
                                            Update Plan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{asset('assets/admin-module')}}/plugins/select2/select2.min.js"></script>
    <script src="{{asset('assets/admin-module')}}/plugins/tinymce/tinymce.min.js"></script>

    <script>
        (function ($) {
            "use strict";

            // Form validation
            $("form").validate({
                rules: {
                    "name": "required",
                    price: {
                        required: true,
                        min: 0
                    },
                    status: "required"
                },
                messages: {
                    "name": "Please enter plan name",
                    price: {
                        required: "Please enter price",
                        min: "Price must be positive"
                    },
                    status: "Please select status"
                },
                errorPlacement: function (error, element) {
                    element.parents('.form-floating').after(error);
                }
            });

            // Date validation
            $("input[name='end_date']").on('change', function() {
                let startDate = new Date($("input[name='start_date']").val());
                let endDate = new Date($(this).val());
                
                if (startDate && endDate && endDate < startDate) {
                    toastr.error('End date cannot be before start date');
                    $(this).val('');
                }
            });

            // Initialize TinyMCE for description fields
            $(document).ready(function () {
                tinymce.init({
                    selector: 'textarea',
                    height: 300,
                    plugins: 'link image code',
                    toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | code',
                    setup: function (editor) {
                        editor.on('init', function () {
                            editor.setContent(`{!! old('description', $plan->description) !!}`);
                        });
                    }
                });
            });

        })(jQuery);
    </script>
@endpush