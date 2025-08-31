<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">

            <img src="https://www.codehunger.in/assets/image/logo.png" alt="Logo" height="50" />
            <!-- </span> -->
            <!-- <span class="app-brand-text demo menu-text fw-bolder ms-2">Sneat</span> -->
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        @haveaccess('admin.dashboard')
            <li
                class="menu-item {{ Request::is('admin/dashboard*') ? 'active' : '' }} {{ Request::is('/') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="menu-link ">
                    <i class="menu-icon tf-icons bx bx-home-circle"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
        @endhaveaccess

        {{-- products --}}
        @haveaccess('admin.product')
            <li class="menu-item {{ Request::is('admin/product*') ? 'active' : '' }} ">
                <a href="{{ route('admin.product') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bx-wallet-alt'></i>
                    <div>Products</div>
                </a>
            </li>
        @endhaveaccess


        <!--blog-->
        @php
            $blogSideInShow = false;
            if (checkAccess('admin.blogs.index') || checkAccess('admin.blogs.categories.index')) {
                $blogSideInShow = true;
            }
        @endphp

        @if ($blogSideInShow)
            <li class="menu-item {{ Request::is('admin/blogs*') ? 'open active' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-detail"></i>
                    <div data-i18n="Blog">Blog</div>
                </a>
                <ul class="menu-sub">
                    @haveaccess('admin.blogs.index')
                        <li class="menu-item">
                            <a href="{{ route('admin.blogs.index') }}" class="menu-link">
                                <div data-i18n="blogs">Blogs</div>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('admin.blogs.promotion.index')
                        <li class="menu-item">
                            <a href="{{ route('admin.blogs.promotion.index') }}" class="menu-link">
                                <div data-i18n="blogs">Blog promotion</div>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('admin.blogs.categories.index')
                        <li class="menu-item" {{ Request::is('admin/blogs/categories*') ? 'active' : '' }}>
                            <a href="{{ route('admin.blogs.categories.index') }}" class="menu-link">
                                <div data-i18n="categories">Categories</div>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('admin.blogs.comments.index')
                        <li class="menu-item" {{ Request::is('admin/blogs/comments*') ? 'active' : '' }}>
                            <a href="{{ route('admin.blogs.comments.index') }}" class="menu-link">
                                <div data-i18n="comments">Comments</div>
                            </a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>
        @endif
        <!--end blog-->

        @haveaccess('admin.plans.index')
            <li class="menu-item {{ Request::is('admin/plans*') ? 'active' : '' }} ">
                <a href="{{ route('admin.plans.index') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bx-extension'></i>
                    <div>Plans</div>
                </a>
            </li>
        @endhaveaccess

        {{-- Roles --}}
        @haveaccess('admin.roles.index')
            <li class="menu-item {{ Request::is('admin/roles*') ? 'active' : '' }} ">
                <a href="{{ route('admin.roles.index') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bxs-user-pin'></i>
                    <div>Roles</div>
                </a>
            </li>
        @endhaveaccess

        {{-- Role Permissions --}}
        @haveaccess('admin.role.permissions.index')
            <li class="menu-item {{ Request::is('admin/role-permissions*') ? 'active' : '' }} ">
                <a href="{{ route('admin.role.permissions.index') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bxs-user-detail'></i>
                    <div>Role Permissions</div>
                </a>
            </li>
        @endhaveaccess

        <!-- admins -->
        @haveaccess('admin.admins.index')
            <li class="menu-item {{ Request::is('admin/admins*') ? 'active' : '' }} ">
                <a href="{{ route('admin.admins.index') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bxs-user-circle'></i>
                    <div>Admins</div>
                </a>
            </li>
        @endhaveaccess
        <!-- end admins -->

        <!-- users -->
        @haveaccess('admin.users.index')
            <li class="menu-item {{ Request::is('admin/users*') ? 'active' : '' }} ">
                <a href="{{ route('admin.users.index') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bx-user-circle'></i>
                    <div>Users</div>
                </a>
            </li>
        @endhaveaccess
        <!-- end users -->

        <!-- product enquiry -->
        @haveaccess('admin.product.enquiry.index')
            <li class="menu-item {{ Request::is('admin/product-enquiry*') ? 'active' : '' }} ">
                <a href="{{ route('admin.product.enquiry.index') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bx-help-circle'></i>
                    <div>Product Enquiries</div>
                </a>
            </li>
        @endhaveaccess
        <!-- end product enquiry-->


        <!-- plan enquiry -->
        @haveaccess('admin.plan.enquiry.index')
            <li class="menu-item {{ Request::is('admin/plan-enquiry*') ? 'active' : '' }} ">
                <a href="{{ route('admin.plan.enquiry.index') }}" class="menu-link">
                    <i class='menu-icon tf-icons bx bx-message-square-detail'></i>
                    <div>Plan Enquiries</div>
                </a>
            </li>
        @endhaveaccess
        <!-- end plan enquiry-->
    </ul>
</aside>
