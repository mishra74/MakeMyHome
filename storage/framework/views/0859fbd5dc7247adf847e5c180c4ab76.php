<?php $__env->startPush('css_or_js'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin-module')); ?>/plugins/select2/select2.min.css"/>
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin-module')); ?>/plugins/dataTables/jquery.dataTables.min.css"/>
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin-module')); ?>/plugins/wysiwyg-editor/froala_editor.min.css"/>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrap mb-3">
                        <h2 class="page-title">Add New Subscription Plan</h2>
                    </div>

                    <div class="card">
                        <div class="card-body p-30">
                            <div>
                                <?php ($language= Modules\BusinessSettingsModule\Entities\BusinessSettings::where('key_name','system_language')->first()); ?>
                                <?php ($default_lang = str_replace('_', '-', app()->getLocale())); ?>
                                
                               
                                <?php if($language): ?>
                                    <ul class="nav nav--tabs border-color-primary mb-4">
                                        <li class="nav-item">
                                            <a class="nav-link lang_link active"
                                               href="#"
                                               id="default-link">Default</a>
                                        </li>
                                        <?php $__currentLoopData = $language?->live_values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="nav-item">
                                                <a class="nav-link lang_link"
                                                   href="#"
                                                   id="<?php echo e($lang['code']); ?>-link"><?php echo e(get_language_name($lang['code'])); ?></a>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                <?php endif; ?>
                                
                                <form action="<?php echo e(route('subscriptionmodule.store')); ?>" method="post" enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-30">
                                                <div class="form-floating form-floating__icon">
                                                    <input type="text" class="form-control" name="name" required
                                                           placeholder="Plan Name *">
                                                    <label>Plan Name *</label>
                                                    <span class="material-icons">title</span>
                                                </div>
                                            </div>
                                            <div class="mb-30">
                                                <div class="form-floating form-floating__icon">
                                                    <input type="number" class="form-control" name="price" min="0"
                                                           step="0.01" required
                                                           placeholder="price *">
                                                    <label>Price *</label>
                                                    <span class="material-icons">attach_money</span>
                                                </div>
                                            </div>

                                            <div class="mb-30">
                                                <div class="form-floating">
                                                    <select class="form-select" name="status" required>
                                                        <option value="active"><?php echo e(translate('active')); ?></option>
                                                        <option value="inactive">Inactive</option>
                                                    </select>
                                                    <label>Subscription Status *</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="mb-30">
                                                <div class="form-floating">
                                                    <input type="datetime-local" class="form-control" name="start_date" 
                                                           placeholder="start_date">
                                                    <label>Start Date</label>
                                                </div>
                                            </div>

                                            <div class="mb-30">
                                                <div class="form-floating">
                                                    <input type="datetime-local" class="form-control" name="end_date" 
                                                           placeholder="end_date">
                                                    <label>End Date</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Description Fields -->
                                        <div class="col-12">
                                            <div class="form-floating mb-30">
                                                <textarea class="form-control" name="description" rows="5"
                                                          placeholder="Description"></textarea>
                                                <label>Description</label>
                                            </div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-3 mt-4">
                                        <button type="reset" class="btn btn--secondary">
                                            Reset
                                        </button>
                                        <button type="submit" class="btn btn--primary">
                                            Submit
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script src="<?php echo e(asset('assets/admin-module')); ?>/plugins/select2/select2.min.js"></script>
    <script src="<?php echo e(asset('assets/admin-module')); ?>/plugins/tinymce/tinymce.min.js"></script>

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

            // Language switcher
            $(".lang_link").on('click', function (e) {
                e.preventDefault();
                $(".lang_link").removeClass('active');
                $(".lang-form").addClass('d-none');
                $(".lang-form2").addClass('d-none');
                $(this).addClass('active');

                let form_id = this.id;
                let lang = form_id.substring(0, form_id.length - 5);
                $("#" + lang + "-form").removeClass('d-none');
                $("#" + lang + "-form2").removeClass('d-none');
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
                    toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | code'
                });
            });

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('adminmodule::layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\app\Modules/SubscriptionModule\Resources/views/create.blade.php ENDPATH**/ ?>