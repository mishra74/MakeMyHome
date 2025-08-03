<?php
$booking = \Modules\BookingModule\Entities\Booking::get();
$max_booking_amount = (business_config('max_booking_amount', 'booking_setup'))->live_values ?? 0;
$pending_booking_count = \Modules\BookingModule\Entities\Booking::where('booking_status', 'pending')
    ->when($max_booking_amount > 0, function ($query) use ($max_booking_amount) {
        $query->where(function ($query) use ($max_booking_amount) {
            $query->where('payment_method', 'cash_after_service')
                ->where(function ($query) use ($max_booking_amount) {
                    $query->where('is_verified', 1)
                        ->orWhere('total_booking_amount', '<=', $max_booking_amount);
                })
                ->orWhere('payment_method', '<>', 'cash_after_service');
        });
    })
    ->count();

$offline_booking_count = \Modules\BookingModule\Entities\Booking::whereIn('booking_status', ['pending', 'accepted'])
    ->where('payment_method', 'offline_payment')->where('is_paid', 0)->count();

$accepted_booking_count = \Modules\BookingModule\Entities\Booking::where('booking_status', 'accepted')
    ->when($max_booking_amount > 0, function ($query) use ($max_booking_amount) {
        $query->where(function ($query) use ($max_booking_amount) {
            $query->where('payment_method', 'cash_after_service')
                ->where(function ($query) use ($max_booking_amount) {
                    $query->where('is_verified', 1)
                        ->orWhere('total_booking_amount', '<=', $max_booking_amount);
                })
                ->orWhere('payment_method', '<>', 'cash_after_service');
        });
    })
    ->count();

$pending_providers = \Modules\ProviderManagement\Entities\Provider::ofApproval(2)->count();
$denied_providers = \Modules\ProviderManagement\Entities\Provider::ofApproval(0)->count();
$logo = getBusinessSettingsImageFullPath(key: 'business_logo', settingType: 'business_information', path: 'business/', defaultPath: 'assets/placeholder.png');
?>

<aside class="aside" style="background-color: #1a1a2e; color: #ffffff;">
    <div class="aside-header">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo d-flex gap-2">
            <img class="main-logo onerror-image" src="<?php echo e($logo); ?>" alt="<?php echo e(translate('logo')); ?>" style="max-height: 40px;">
        </a>

        <button class="toggle-menu-button aside-toggle border-0 bg-transparent p-0 white-color">
            <span class="material-icons">menu</span>
        </button>
    </div>

    <div class="aside-body" data-trigger="scrollbar">
        <div class="user-profile media gap-3 align-items-center my-3 p-3">
            <div class="avatar">
                <img class="avatar-img rounded-circle aspect-square object-fit-cover" 
                     src="<?php echo e(auth()->user()->profile_image_full_path); ?>" 
                     alt="<?php echo e(translate('profile_image')); ?>"
                     style="width: 50px; height: 50px;">
            </div>
            <div class="media-body">
                <h5 class="card-title mb-0"><?php echo e(\Illuminate\Support\Str::limit(auth()->user()->email,15)); ?></h5>
                <span class="card-text text-muted"><?php echo e(ucfirst(auth()->user()->user_type)); ?></span>
            </div>
        </div>

        <ul class="nav flex-column">
            <!-- Main Section -->
            <li class="nav-category"><?php echo e(translate('main')); ?></li>
            
            <li class="nav-item">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->is('admin/dashboard')?'active-menu':''); ?>">
                    <span class="material-icons">dashboard</span>
                    <span class="link-title"><?php echo e(translate('dashboard')); ?></span>
                </a>
            </li>

            <!-- Booking Management -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check(['booking_view'])): ?>
                <li class="nav-category"><?php echo e(translate('booking_management')); ?></li>
                
                <li class="nav-item has-submenu <?php echo e(request()->is('admin/booking/*')?'sub-menu-opened':''); ?>">
                    <a href="#" class="nav-link <?php echo e(request()->is('admin/booking/*')?'active-menu':''); ?>">
                        <span class="material-icons">calendar_month</span>
                        <span class="link-title"><?php echo e(translate('bookings')); ?></span>
                        <span class="material-icons arrow">chevron_right</span>
                    </a>
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.post.list', ['type'=>'all'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/post') || request()->is('admin/booking/post/details*') ? 'active-menu' : ''); ?>">
                                <span class="link-title"><?php echo e(translate('Customized_Requests')); ?>

                                    <span class="badge bg-primary float-end">
                                        <?php echo e(\Modules\BidModule\Entities\Post::where('is_booked', 0)->count() ?? 0); ?>

                                    </span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.list.verification', ['booking_status'=>'pending', 'type' => 'pending'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/list/verification') && request()->query('booking_status')=='pending' ?'active-menu':''); ?>">
                                <span class="link-title"><?php echo e(translate('verify_requests')); ?>

                                    <span class="badge bg-primary float-end">
                                        <?php echo e(\Modules\BookingModule\Entities\Booking::where('is_verified', '0')
                                            ->where('payment_method', 'cash_after_service')
                                            ->where('total_booking_amount', '>', $max_booking_amount)
                                            ->whereIn('booking_status', ['pending', 'accepted'])
                                            ->count()); ?>

                                    </span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.list', ['booking_status'=>'pending','service_type'=>'all'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/list') && request()->query('booking_status')=='pending'?'active-menu':''); ?>">
                                <span class="link-title"><?php echo e(translate('Booking_Requests')); ?>

                                    <span class="badge bg-primary float-end"><?php echo e($pending_booking_count); ?></span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.offline.payment')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/list/offline-payment') && request()->query('booking_status')=='pending'?'active-menu':''); ?>">
                                <span class="link-title"><?php echo e(translate('Offline Payment List')); ?>

                                    <span class="badge bg-primary float-end"><?php echo e($offline_booking_count); ?></span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.list', ['booking_status'=>'accepted','service_type'=>'all'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/list') && request()->query('booking_status')=='accepted'?'active-menu':''); ?>">
                                <span class="link-title"><?php echo e(translate('Accepted')); ?>

                                    <span class="badge bg-primary float-end"><?php echo e($accepted_booking_count); ?></span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.list', ['booking_status'=>'ongoing','service_type'=>'all'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/list') && request()->query('booking_status')=='ongoing'?'active-menu':''); ?>">
                                <span class="link-title"><?php echo e(translate('Ongoing')); ?>

                                    <span class="badge bg-primary float-end"><?php echo e($booking->where('booking_status', 'ongoing')->count()); ?></span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.list', ['booking_status'=>'completed','service_type'=>'all'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/list') && request()->query('booking_status')=='completed'?'active-menu':''); ?>">
                                <span class="link-title"><?php echo e(translate('Completed')); ?>

                                    <span class="badge bg-primary float-end"><?php echo e($booking->where('booking_status', 'completed')->count()); ?></span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.booking.list', ['booking_status'=>'canceled','service_type'=>'all'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/booking/list') && request()->query('booking_status')=='canceled'?'active-menu':''); ?>">
                                <span class="link-title"><?php echo e(translate('Canceled')); ?>

                                    <span class="badge bg-primary float-end"><?php echo e($booking->where('booking_status', 'canceled')->count()); ?></span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>

            <!-- Promotion Management -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['discount_view', 'discount_add', 'coupon_view', 'coupon_add', 'bonus_view', 'bonus_add', 'campaign_view', 'campaign_add','advertisement_view', 'advertisement_add', 'banner_add', 'push_notification_view','push_notification_add'])): ?>
                <li class="nav-category"><?php echo e(translate('promotion_management')); ?></li>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['discount_view', 'discount_add'])): ?>
                <li class="nav-item has-submenu <?php echo e(request()->is('admin/discount/*')?'sub-menu-opened':''); ?>">
                    <a href="#" class="nav-link <?php echo e(request()->is('admin/discount/*')?'active-menu':''); ?>">
                        <span class="material-icons">redeem</span>
                        <span class="link-title"><?php echo e(translate('discounts')); ?></span>
                        <span class="material-icons arrow">chevron_right</span>
                    </a>
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.discount.list')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/discount/list')?'active-menu':''); ?>">
                                <?php echo e(translate('discount_list')); ?>

                            </a>
                        </li>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('discount_add')): ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.discount.create')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/discount/create')?'active-menu':''); ?>">
                                <?php echo e(translate('add_new_discount')); ?>

                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>
                
                <!-- Other promotion management items... -->
            <?php endif; ?>

            <!-- Provider Management -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['provider_view', 'provider_add', 'provider_approve_or_deny','withdraw_view', 'withdraw_add'])): ?>
                <li class="nav-category"><?php echo e(translate('provider_management')); ?></li>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['provider_view', 'provider_approve_or_deny'])): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.provider.onboarding_request', ['status'=>'onboarding'])); ?>"
                       class="nav-link <?php echo e(request()->is('admin/provider/onboarding*')?'active-menu':''); ?>">
                        <span class="material-icons">description</span>
                        <span class="link-title"><?php echo e(translate('Onboarding_Request')); ?>

                            <span class="badge bg-primary float-end"><?php echo e($pending_providers + $denied_providers); ?></span>
                        </span>
                    </a>
                </li>
                <?php endif; ?>
                
                <!-- Other provider management items... -->
            <?php endif; ?>

            <!-- Service Management -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['service_view','service_add','zone_add','category_add'])): ?>
                <li class="nav-category"><?php echo e(translate('service_management')); ?></li>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('zone_add')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.zone.create')); ?>"
                       class="nav-link <?php echo e(request()->is('admin/zone/*')?'active-menu':''); ?>">
                        <span class="material-icons">map</span>
                        <span class="link-title"><?php echo e(translate('Service Zones Setup')); ?></span>
                    </a>
                </li>
                <?php endif; ?>
                
                <!-- Other service management items... -->
            <?php endif; ?>

            <!-- Customer Management -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['wallet_add','wallet_view','customer_view','customer_add','point_view'])): ?>
                <li class="nav-category"><?php echo e(translate('customer_management')); ?></li>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['customer_view','customer_add'])): ?>
                <li class="nav-item has-submenu <?php echo e(request()->is('admin/customer/list')||request()->is('admin/customer/create') ?'sub-menu-opened':''); ?>">
                    <a href="#"
                       class="nav-link <?php echo e(request()->is('admin/customer/list') || request()->is('admin/customer/detail*') || request()->is('admin/customer/edit/*') ||request()->is('admin/customer/create')?'active-menu':''); ?>">
                        <span class="material-icons">person_outline</span>
                        <span class="link-title"><?php echo e(translate('customers')); ?></span>
                        <span class="material-icons arrow">chevron_right</span>
                    </a>
                    <ul class="nav sub-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customer_view')): ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.customer.index')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/customer/list')?'active-menu':''); ?>">
                                <?php echo e(translate('customer_list')); ?>

                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('customer_add')): ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.customer.create')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/customer/create')?'active-menu':''); ?>">
                                <?php echo e(translate('add_new_customer')); ?>

                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>
                
                <!-- Other customer management items... -->
            <?php endif; ?>

            <!-- Employee Management -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['role_view', 'role_add', 'employee_add', 'employee_view'])): ?>
                <li class="nav-category"><?php echo e(translate('employee_management')); ?></li>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['role_view', 'role_add'])): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.role.index')); ?>" class="nav-link <?php echo e(request()->is('admin/role/*')?'active-menu':''); ?>">
                        <span class="material-icons">settings</span>
                        <span class="link-title"><?php echo e(translate('Employee Role Setup')); ?></span>
                    </a>
                </li>
                <?php endif; ?>
                
                <!-- Other employee management items... -->
            <?php endif; ?>

            <!-- Transaction Management -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('transaction_view')): ?>
                <li class="nav-category"><?php echo e(translate('transaction_management')); ?></li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.transaction.list', ['trx_type'=>'all'])); ?>"
                       class="nav-link <?php echo e(request()->is('admin/transaction/list')?'active-menu':''); ?>">
                        <span class="material-icons">article</span>
                        <span class="link-title"><?php echo e(translate('All Transactions')); ?></span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- Reports & Analytics -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['report_view','analytics_view'])): ?>
                <li class="nav-category"><?php echo e(translate('Reports & Analytics')); ?></li>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('report_view')): ?>
                <li class="nav-item has-submenu <?php echo e(request()->is('admin/report/*')?'sub-menu-opened':''); ?>">
                    <a href="#" class="nav-link <?php echo e(request()->is('admin/report/*')?'active-menu':''); ?>">
                        <span class="material-icons">event_note</span>
                        <span class="link-title"><?php echo e(translate('Reports')); ?></span>
                        <span class="material-icons arrow">chevron_right</span>
                    </a>
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.report.transaction', ['transaction_type'=>'all'])); ?>"
                               class="nav-link <?php echo e(request()->is('admin/report/transaction')?'active-menu':''); ?>">
                                <?php echo e(translate('Transaction Reports')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.report.business.overview')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/report/business*')?'active-menu':''); ?>">
                                <?php echo e(translate('Business Reports')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.report.booking')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/report/booking')?'active-menu':''); ?>">
                                <?php echo e(translate('Booking Reports')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.report.provider')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/report/provider')?'active-menu':''); ?>">
                                <?php echo e(translate('Provider Reports')); ?>

                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>
                
                <!-- Other reports & analytics items... -->
            <?php endif; ?>

            <!-- System Addons -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['addon_view', 'addon_add'])): ?>
                <li class="nav-category"><?php echo e(translate('system_addon')); ?></li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(Request::is('admin/addon')?'active-menu':''); ?>"
                       href="<?php echo e(route('admin.addon.index')); ?>">
                        <span class="material-icons">add_circle_outline</span>
                        <span class="link-title"><?php echo e(translate('system_addons')); ?></span>
                    </a>
                </li>

                <?php if(count(config('addon_admin_routes'))>0): ?>
                <li class="nav-item has-submenu <?php echo e(request()->is('admin/payment/configuration/*') || request()->is('admin/sms/configuration/*')?'sub-menu-opened':''); ?>">
                    <a href="#"
                       class="nav-link <?php echo e(request()->is('admin/payment/configuration/*') || request()->is('admin/sms/configuration/*')?'active-menu':''); ?>">
                        <span class="material-symbols-outlined">list</span>
                        <span class="link-title"><?php echo e(translate('addon_menus')); ?></span>
                        <span class="material-icons arrow">chevron_right</span>
                    </a>
                    <ul class="nav flex-column sub-menu">
                        <?php $__currentLoopData = config('addon_admin_routes'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $routes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(Request::is($route['path']) ?'active-menu':''); ?>"
                                       href="<?php echo e($route['url']); ?>">
                                        <?php echo e(translate($route['name'])); ?>

                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </li>
                <?php endif; ?>
            <?php endif; ?>

            <!-- System Control Panel -->
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['business_view', 'landing_view','configuration_view','page_view', 'gallery_view', 'backup_view', 'subscription_settings_view', 'subscriber_view', 'subscription_package_view'])): ?>
                <li class="nav-category"><?php echo e(translate('System Control Panel')); ?></li>
                
                <li class="nav-item has-submenu <?php echo e(request()->is('admin/business-settings/*') || request()->is('admin/language/translate/*')?'sub-menu-opened':''); ?>">
                    <a href="#"
                       class="nav-link <?php echo e(request()->is('admin/business-settings/*') || request()->is('admin/language/translate/*')?'active-menu':''); ?>">
                        <span class="material-icons">business_center</span>
                        <span class="link-title"><?php echo e(translate('Preferences Hub')); ?></span>
                        <span class="material-icons arrow">chevron_right</span>
                    </a>
                    <ul class="nav sub-menu">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('business_view')): ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route('admin.business-settings.get-business-information')); ?>"
                               class="nav-link <?php echo e(request()->is('admin/business-settings/get-business-information')?'active-menu':''); ?>">
                                <?php echo e(translate('business')); ?>

                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('backup_view')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.business-settings.get-database-backup')); ?>"
                       class="nav-link <?php echo e(request()->is('admin/business-settings/get-database-backup')?'active-menu':''); ?>">
                        <span class="material-icons">backup</span>
                        <span class="link-title"><?php echo e(translate('Backup_Database')); ?></span>
                    </a>
                </li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>
    </div>
</aside><?php /**PATH E:\app\Modules/AdminModule\Resources/views/layouts/partials/_aside.blade.php ENDPATH**/ ?>