<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
   <div class="app-brand demo">
      <a href="{{ route('admin-dashboard') }}" class="app-brand-link">
      </a>
      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
         <i class="bx bx-chevron-left bx-sm align-middle"></i>
      </a>
   </div>
   <div class="menu-inner-shadow"></div>
   <ul class="menu-inner py-1">
      <li class="menu-item active">
         <a href="{{ route('admin-dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">Dashboard</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('website') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-globe"></i>
            <div data-i18n="globe">Visit Site</div>
         </a>
      </li>
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Apparence</span></li>
      <li class="menu-item">
         <a href="{{ route('admin-media') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-image"></i>
            <div data-i18n="Settings">Media Library</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-leads') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Leads">Leads</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Page">Pages</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-ad-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Ad Page">Ad Pages</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-book"></i>
            <div data-i18n="Courses">Courses</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('course-type') }}" class="menu-link">
                  <div data-i18n="Notifications">Type</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-courses') }}" class="menu-link">
                  <div data-i18n="Notifications">Courses</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-subjects') }}" class="menu-link">
                  <div data-i18n="Notifications">Subjects</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-topics') }}" class="menu-link">
                  <div data-i18n="Notifications">Topics</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-tags') }}" class="menu-link">
                  <div data-i18n="Notifications">Tags</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-orders') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="Page">Orders</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-book"></i>
            <div data-i18n="Shobhit">Shobhit</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-shobhit-blogs') }}" class="menu-link">
                  <div data-i18n="Shobhit">Shobhit Blogs</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-add-shobhit-blog') }}" class="menu-link">
                  <div data-i18n="Shobhit">Add Shobhit Blogs</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-shobhit-category') }}" class="menu-link">
                  <div data-i18n="Shobhit">Shobhit Category</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-recruiters') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home"></i>
            <div data-i18n="Recruiters">Recruiters</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-testimonials') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Testimonials">Testimonials</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-placements') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-briefcase"></i>
            <div data-i18n="Placements">Placements</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-chat"></i>
            <div data-i18n="Faqs">Faqs</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-faq-categories') }}" class="menu-link">
                  <div data-i18n="Notifications">Categories</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-faqs') }}" class="menu-link">
                  <i class="menu-icon tf-icons bx bx-chat"></i>
                  <div data-i18n="Faqs">Faqs</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-coupons') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-chat"></i>
            <div data-i18n="Coupons">Coupons</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-book"></i>
            <div data-i18n="SyncErp">SyncErp</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-sync-with-erp') }}" class="menu-link">
                  <div data-i18n="Notifications">All Sync With ERP</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-sync-courses') }}" class="menu-link">
                  <div data-i18n="Notifications">Sync Courses</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-sync-fees') }}" class="menu-link">
                  <div data-i18n="Notifications">Sync Fees</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-sync-states') }}" class="menu-link">
                  <div data-i18n="Notifications">Sync States</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-sync-highest-qualifications') }}" class="menu-link">
                  <div data-i18n="Notifications">Sync Qualification</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-students') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Settings">Students</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-settings') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cog"></i>
            <div data-i18n="Settings">Settings</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-custom-fields') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-grid-alt"></i>
            <div data-i18n="Custom Fields">Custom Fields</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-file-manager') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-folder-open"></i>
            <div data-i18n="FileManager">File Manager</div>
         </a>
      </li>

      <li
         class="menu-item {{ request()->routeIs('admin-menus') || request()->routeIs('admin-add-menu') || request()->routeIs('admin-view-menu') || request()->routeIs('admin-menu-builder') ? 'active' : '' }}">
         <a href="{{ route('admin-menus') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-list-ul"></i>
            <div data-i18n="Menus">Menus</div>
         </a>
      </li>
      @if(auth()->user()->hasRole('super-admin'))
         <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
               <i class="menu-icon icon-base bx bx-check-shield"></i>
               <div data-i18n="Roles &amp; Permissions">Roles &amp; Permissions</div>
            </a>
            <ul class="menu-sub">
               <li class="menu-item">
                  <a href="{{ route('admin-roles') }}" class="menu-link">
                     <div data-i18n="Roles">Roles</div>
                  </a>
               </li>
               <li class="menu-item">
                  <a href="{{ route('admin-permissions') }}" class="menu-link">
                     <div data-i18n="Permission">Permissions</div>
                  </a>
               </li>
            </ul>
         </li>
      @endif
   </ul>
</aside>
<!-- / Menu -->