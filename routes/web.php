<?php

use Illuminate\Support\Facades\Route;
Auth::routes();

Route::get('/index/clear-cache', function () {
    echo $exitCode = Artisan::call('cache:clear');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::group(['prefix' => 'administrator'], function () {
    // Leads

    Route::group(['middleware' => ['auth', 'role:super-admin|admin']], function () {
        Route::get('/user/{mail}', [App\Http\Controllers\Administrator\UserController::class, 'view'])->name('admin-view-user');

        //Students
        Route::get('/students', [App\Http\Controllers\Administrator\StudentController::class, 'index'])->name('admin-students');
        Route::get('/student/{uuid}', [App\Http\Controllers\Administrator\StudentController::class, 'view'])->name('admin-view-student');
        Route::get('/show-student/{uuid}', [App\Http\Controllers\Administrator\StudentController::class, 'show'])->name('admin-show-student');
        Route::put('/update-student', [App\Http\Controllers\Administrator\StudentController::class, 'update'])->name('admin-update-student');

        //Page
        Route::get('/pages', [App\Http\Controllers\Administrator\PageController::class, 'index'])->name('admin-pages');
        Route::get('/trash-pages', [App\Http\Controllers\Administrator\PageController::class, 'trash'])->name('admin-trash-pages');
        Route::get('/add-page', [App\Http\Controllers\Administrator\PageController::class, 'Add'])->name('admin-add-page');
        Route::get('/view-page/{uuid}', [App\Http\Controllers\Administrator\PageController::class, 'show'])->name('admin-view-page');
        Route::post('/create-page', [App\Http\Controllers\Administrator\PageController::class, 'create'])->name('admin-create-page');
        Route::put('/update-page', [App\Http\Controllers\Administrator\PageController::class, 'update'])->name('admin-update-page');
        Route::delete('/delete-page', [App\Http\Controllers\Administrator\PageController::class, 'delete'])->name('admin-delete-page');
        Route::put('/restore-page', [App\Http\Controllers\Administrator\PageController::class, 'restore'])->name('admin-restore-page');
        Route::put('/restore-all-page', [App\Http\Controllers\Administrator\PageController::class, 'restoreAll'])->name('admin-restore-all-page');

        //AdPage
        Route::get('/ad-pages', [App\Http\Controllers\Administrator\AdPageController::class, 'index'])->name('admin-ad-pages');
        Route::get('/trash-ad-pages', [App\Http\Controllers\Administrator\AdPageController::class, 'trash'])->name('admin-trash-ad-pages');
        Route::get('/add-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'Add'])->name('admin-add-ad-page');
        Route::get('/view-ad-page/{uuid}', [App\Http\Controllers\Administrator\AdPageController::class, 'show'])->name('admin-ad-view-page');
        Route::post('/create-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'create'])->name('admin-create-ad-page');
        Route::put('/update-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'update'])->name('admin-update-ad-page');
        Route::delete('/delete-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'delete'])->name('admin-delete-ad-page');
        Route::put('/restore-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'restore'])->name('admin-restore-ad-page');
        Route::put('/restore-all-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'restoreAll'])->name('admin-restore-all-ad-page');

        //Course Type
        Route::get('/course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'index'])->name('course-type');
        Route::get('/trash-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'trash'])->name('admin-trash-course-type');
        Route::get('/add-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'Add'])->name('admin-add-course-type');
        Route::get('/view-course-type/{uuid}', [App\Http\Controllers\Administrator\CourseTypeController::class, 'show'])->name('admin-show-course-type');
        Route::post('/create-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'create'])->name('admin-create-course-type');
        Route::put('/update-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'update'])->name('admin-update-course-type');
        Route::delete('/delete-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'delete'])->name('admin-delete-course-type');
        Route::put('/restore-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'restore'])->name('admin-restore-course-type');
        Route::put('/restore-all-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'restoreAll'])->name('admin-restore-all-course-type');

        //Tags
        Route::get('/tags', [App\Http\Controllers\Administrator\TagController::class, 'index'])->name('admin-tags');
        Route::get('/trash-tags', [App\Http\Controllers\Administrator\TagController::class, 'trash'])->name('admin-trash-tags');
        Route::get('/add-tag', [App\Http\Controllers\Administrator\TagController::class, 'Add'])->name('admin-add-tag');
        Route::get('/view-tag/{uuid}', [App\Http\Controllers\Administrator\TagController::class, 'show'])->name('admin-show-tag');
        Route::post('/create-tag', [App\Http\Controllers\Administrator\TagController::class, 'create'])->name('admin-create-tag');
        Route::put('/update-tag', [App\Http\Controllers\Administrator\TagController::class, 'update'])->name('admin-update-tag');
        Route::put('/restore-tag', [App\Http\Controllers\Administrator\TagController::class, 'restore'])->name('admin-restore-tag');
        Route::put('/restore-all-tag', [App\Http\Controllers\Administrator\TagController::class, 'restoreAll'])->name('admin-restore-all-tag');

        //Courses
        Route::get('/courses', [App\Http\Controllers\Administrator\CourseController::class, 'index'])->name('admin-courses');
        Route::get('/trash-courses', [App\Http\Controllers\Administrator\CourseController::class, 'trash'])->name('admin-trash-courses');
        Route::get('/view-course/{uuid}', [App\Http\Controllers\Administrator\CourseController::class, 'show'])->name('admin-show-course');
        Route::put('/sync-course-fees', [App\Http\Controllers\Administrator\CourseController::class, 'syncCourseFees'])->name('admin-sync-course-fees');
        Route::put('/update-course', [App\Http\Controllers\Administrator\CourseController::class, 'update'])->name('admin-update-course');
        Route::put('/restore-course', [App\Http\Controllers\Administrator\CourseController::class, 'restore'])->name('admin-restore-course');
        Route::put('/restore-all-course', [App\Http\Controllers\Administrator\CourseController::class, 'restoreAll'])->name('admin-restore-all-course');

        //Addons for Courses
        Route::post('/save-course-addon', [App\Http\Controllers\Administrator\AddonCourseController::class, 'save'])->name('admin-save-course-addon');
        Route::get('/delete-course-addon/{id}', [App\Http\Controllers\Administrator\AddonCourseController::class, 'delete'])->name('admin-delete-course-addon');

        //Subjects
        Route::get('/subjects', [App\Http\Controllers\Administrator\SubjectController::class, 'index'])->name('admin-subjects');
        Route::get('/trash-subjects', [App\Http\Controllers\Administrator\SubjectController::class, 'trash'])->name('admin-trash-subjects');
        Route::get('/add-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'Add'])->name('admin-add-subject');
        Route::get('/view-subject/{uuid}', [App\Http\Controllers\Administrator\SubjectController::class, 'show'])->name('admin-show-subject');
        Route::post('/create-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'create'])->name('admin-create-subject');
        Route::put('/update-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'update'])->name('admin-update-subject');
        Route::delete('/delete-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'delete'])->name('admin-delete-subject');
        Route::put('/restore-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'restore'])->name('admin-restore-subject');
        Route::put('/restore-all-subject', [App\Http\Controllers\Administrator\SubjectController::class, 'restoreAll'])->name('admin-restore-all-subject');

        //Topics
        Route::get('/topics', [App\Http\Controllers\Administrator\TopicController::class, 'index'])->name('admin-topics');
        Route::get('/trash-topics', [App\Http\Controllers\Administrator\TopicController::class, 'trash'])->name('admin-trash-topics');
        Route::get('/add-topic', [App\Http\Controllers\Administrator\TopicController::class, 'Add'])->name('admin-add-topic');
        Route::get('/view-topic/{uuid}', [App\Http\Controllers\Administrator\TopicController::class, 'show'])->name('admin-show-topic');
        Route::post('/create-topic', [App\Http\Controllers\Administrator\TopicController::class, 'create'])->name('admin-create-topic');
        Route::put('/update-topic', [App\Http\Controllers\Administrator\TopicController::class, 'update'])->name('admin-update-topic');
        Route::put('/restore-topic', [App\Http\Controllers\Administrator\TopicController::class, 'restore'])->name('admin-restore-topic');
        Route::put('/restore-all-topic', [App\Http\Controllers\Administrator\TopicController::class, 'restoreAll'])->name('admin-restore-all-topic');

        //Shobhits
        Route::get('/shobhit-blogs', [App\Http\Controllers\Administrator\ShobhitController::class, 'index'])->name('admin-shobhit-blogs');
        Route::get('/trash-shobhit-blogs', [App\Http\Controllers\Administrator\ShobhitController::class, 'trash'])->name('admin-trash-shobhit-blogs');
        Route::get('/add-shobhit-blog', [App\Http\Controllers\Administrator\ShobhitController::class, 'add'])->name('admin-add-shobhit-blog');
        Route::get('/view-shobhit-blog/{uuid}', [App\Http\Controllers\Administrator\ShobhitController::class, 'show'])->name('admin-show-shobhit-blog');
        Route::post('/create-shobhit-blog', [App\Http\Controllers\Administrator\ShobhitController::class, 'create'])->name('admin-create-shobhit-blog');
        Route::put('/update-shobhit-blog', [App\Http\Controllers\Administrator\ShobhitController::class, 'update'])->name('admin-update-shobhit-blog');
        Route::delete('/delete-shobhit-blog', [App\Http\Controllers\Administrator\ShobhitController::class, 'delete'])->name('admin-delete-shobhit-blog');
        Route::put('/restore-shobhit-blog', [App\Http\Controllers\Administrator\ShobhitController::class, 'restore'])->name('admin-restore-shobhit-blog');
        Route::put('/restore-all-shobhit-blogs', [App\Http\Controllers\Administrator\ShobhitController::class, 'restoreAll'])->name('admin-restore-all-shobhit-blogs');

        //Shobhit Category
        Route::get('/shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'index'])->name('admin-shobhit-category');
        Route::get('/trash-shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'trash'])->name('admin-trash-shobhit-category');
        Route::get('/add-shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'Add'])->name('admin-add-shobhit-category');
        Route::get('/view-shobhit-category/{uuid}', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'show'])->name('admin-show-shobhit-category');
        Route::post('/create-shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'create'])->name('admin-create-shobhit-category');
        Route::put('/update-shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'update'])->name('admin-update-shobhit-category');
        Route::delete('/delete-shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'delete'])->name('admin-delete-shobhit-category');
        Route::put('/restore-shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'restore'])->name('admin-restore-shobhit-category');
        Route::put('/restore-all-shobhit-category', [App\Http\Controllers\Administrator\ShobhitCategoryController::class, 'restoreAll'])->name('admin-restore-all-shobhit-category');

        //Recruiters
        Route::get('/recruiters', [App\Http\Controllers\Administrator\RecruiterController::class, 'index'])->name('admin-recruiters');
        Route::get('/add-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'add'])->name('admin-add-recruiter');
        Route::get('/view-recruiter/{id}', [App\Http\Controllers\Administrator\RecruiterController::class, 'show'])->name('admin-show-recruiter');
        Route::post('/save-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'save'])->name('admin-save-recruiter');
        Route::get('/delete-recruiter/{id}', [App\Http\Controllers\Administrator\RecruiterController::class, 'delete'])->name('admin-delete-recruiter');

        //Testimonials
        Route::get('/testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'index'])->name('admin-testimonials');
        Route::get('/trash-testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'trash'])->name('admin-trash-testimonials');
        Route::get('/add-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'add'])->name('admin-add-testimonial');
        Route::get('/view-testimonial/{uuid}', [App\Http\Controllers\Administrator\TestimonialController::class, 'show'])->name('admin-show-testimonial');
        Route::post('/create-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'create'])->name('admin-create-testimonial');
        Route::put('/update-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'update'])->name('admin-update-testimonial');
        Route::delete('/delete-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'delete'])->name('admin-delete-testimonial');
        Route::put('/restore-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'restore'])->name('admin-restore-testimonial');
        Route::put('/restore-all-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'restoreAll'])->name('admin-restore-all-testimonial');

        //Placements
        Route::get('/placements', [App\Http\Controllers\Administrator\PlacementController::class, 'index'])->name('admin-placements');
        Route::get('/trash-placements', [App\Http\Controllers\Administrator\PlacementController::class, 'trash'])->name('admin-trash-placements');
        Route::get('/add-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'add'])->name('admin-add-placement');
        Route::get('/view-placement/{uuid}', [App\Http\Controllers\Administrator\PlacementController::class, 'show'])->name('admin-show-placement');
        Route::post('/create-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'create'])->name('admin-create-placement');
        Route::put('/update-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'update'])->name('admin-update-placement');
        Route::delete('/delete-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'delete'])->name('admin-delete-placement');
        Route::put('/restore-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'restore'])->name('admin-restore-placement');
        Route::put('/restore-all-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'restoreAll'])->name('admin-restore-all-placement');

        //Faqs
        Route::get('/faqs', [App\Http\Controllers\Administrator\FaqController::class, 'index'])->name('admin-faqs');
        Route::get('/trash-faqs', [App\Http\Controllers\Administrator\FaqController::class, 'trash'])->name('admin-trash-faqs');
        Route::get('/add-faq', [App\Http\Controllers\Administrator\FaqController::class, 'add'])->name('admin-add-faq');
        Route::get('/view-faq/{uuid}', [App\Http\Controllers\Administrator\FaqController::class, 'show'])->name('admin-show-faq');
        Route::post('/create-faq', [App\Http\Controllers\Administrator\FaqController::class, 'create'])->name('admin-create-faq');
        Route::put('/update-faq', [App\Http\Controllers\Administrator\FaqController::class, 'update'])->name('admin-update-faq');
        Route::delete('/delete-faq', [App\Http\Controllers\Administrator\FaqController::class, 'delete'])->name('admin-delete-faq');
        Route::put('/restore-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restore'])->name('admin-restore-faq');
        Route::put('/restore-all-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restoreAll'])->name('admin-restore-all-faq');

        //Faq Categories
        Route::get('/faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'index'])->name('admin-faq-categories');
        Route::get('/trash-faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'trash'])->name('admin-trash-faq-categories');
        Route::get('/add-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'add'])->name('admin-add-faq-category');
        Route::get('/view-faq-category/{uuid}', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'show'])->name('admin-show-faq-category');
        Route::post('/create-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'create'])->name('admin-create-faq-category');
        Route::put('/update-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'update'])->name('admin-update-faq-category');
        Route::put('/restore-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restore'])->name('admin-restore-faq-category');
        Route::put('/restore-all-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restoreAll'])->name('admin-restore-all-faq-category');
        Route::delete('/delete-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'delete'])->name('admin-delete-faq-category');

        // Media Module
        Route::get('/media', [App\Http\Controllers\Administrator\MediaController::class, 'index'])->name('admin-media');
        Route::get('/view-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'view'])->name('admin-view-file');
        Route::post('/upload', [App\Http\Controllers\Administrator\MediaController::class, 'save'])->name('admin-save-media');
        Route::post('/save-file', [App\Http\Controllers\Administrator\MediaController::class, 'updateFile'])->name('admin-save-file');
        Route::get('/delete-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'delete'])->name('admin-delete-file');
        Route::post('/search-media', [App\Http\Controllers\Administrator\MediaController::class, 'search'])->name('admin-search-media');

        // File Manager Module
        Route::get('/file-manager', [App\Http\Controllers\Administrator\FileManagerController::class, 'index'])->name('admin-file-manager');
        Route::get('/file-manager/edit', [App\Http\Controllers\Administrator\FileManagerController::class, 'editFile'])->name('admin-file-manager-edit');
        Route::post('/file-manager/save', [App\Http\Controllers\Administrator\FileManagerController::class, 'saveFile'])->name('admin-file-manager-save');
        Route::post('/file-manager/create-file', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFile'])->name('admin-file-manager-create-file');
        Route::post('/file-manager/create-folder', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFolder'])->name('admin-file-manager-create-folder');
        Route::post('/file-manager/upload', [App\Http\Controllers\Administrator\FileManagerController::class, 'uploadFile'])->name('admin-file-manager-upload');

        // Sync With ERP
        Route::get('/sync-with-erp', [App\Http\Controllers\Administrator\SyncErpController::class, 'index'])->name('admin-sync-with-erp');
        Route::get('/sync-courses', [App\Http\Controllers\Administrator\SyncErpController::class, 'courses'])->name('admin-sync-courses');
        Route::get('/sync-fees', [App\Http\Controllers\Administrator\SyncErpController::class, 'fees'])->name('admin-sync-fees');
        Route::get('/sync-states', [App\Http\Controllers\Administrator\SyncErpController::class, 'states'])->name('admin-sync-states');
        Route::get('/sync-cities', [App\Http\Controllers\Administrator\SyncErpController::class, 'cities'])->name('admin-sync-cities');
        Route::get('/sync-highest-qualifications', [App\Http\Controllers\Administrator\SyncErpController::class, 'highestQualification'])->name('admin-sync-highest-qualifications');

        //Orders
        Route::get('/orders', [App\Http\Controllers\Administrator\OrderController::class, 'index'])->name('admin-orders');
        Route::get('/orders/{status}', [App\Http\Controllers\Administrator\OrderController::class, 'filterOrder'])->name('admin-orders-filter');
        Route::get('/order/{uuid}', [App\Http\Controllers\Administrator\OrderController::class, 'show'])->name('admin-order-detail');
        Route::get('/admissions', [App\Http\Controllers\Administrator\OrderController::class, 'admissions'])->name('admin-admissions');
        Route::get('/export-csv', [App\Http\Controllers\Administrator\OrderController::class, 'exportCsv'])->name('admin-export-csv');

        //Admission
        Route::post('/push-to-erp', [App\Http\Controllers\Administrator\AdmissionController::class, 'pushToERP'])->name('admin-push-to-erp');
        Route::post('/send-invoice', [App\Http\Controllers\Administrator\AdmissionController::class, 'sendInvoice'])->name('admin-send-invoice');

        //Settings  
        Route::get('/settings', [App\Http\Controllers\Administrator\SettingController::class, 'show'])->name('admin-settings');
        Route::post('/save-settings', [App\Http\Controllers\Administrator\SettingController::class, 'save'])->name('admin-save-settings');

        Route::get('/roles', [App\Http\Controllers\Administrator\RoleController::class, 'index'])->name('admin-roles');
        Route::post('/create-role', [App\Http\Controllers\Administrator\RoleController::class, 'create'])->name('admin-create-role');
        Route::post('/create-user', [App\Http\Controllers\Administrator\RoleController::class, 'createUser'])->name('admin-create-user');
        Route::post('/assign-user-role', [App\Http\Controllers\Administrator\RoleController::class, 'assignRole'])->name('admin-assign-user-role');
        Route::post('/update-role/{id}', [App\Http\Controllers\Administrator\RoleController::class, 'update'])->name('admin-update-role');

        Route::get('/permissions', [App\Http\Controllers\Administrator\PermissionController::class, 'index'])->name('admin-permissions');
        Route::post('/create-permission', [App\Http\Controllers\Administrator\PermissionController::class, 'create'])->name('admin-create-permission');


        // Custom Fields (Groups)
        Route::get('/custom-fields', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'index'])->name('admin-custom-fields');
        Route::get('/add-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'add'])->name('admin-add-custom-field');
        Route::post('/create-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'create'])->name('admin-create-custom-field');
        Route::get('/view-custom-field/{uuid}', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'show'])->name('admin-show-custom-field');
        Route::put('/update-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'update'])->name('admin-update-custom-field');
        Route::delete('/delete-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'delete'])->name('admin-delete-custom-field');
        Route::get('/custom-fields/model-records', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'getModelRecords'])->name('admin-custom-field-model-records');

        //Menus
        Route::get('/menus', [App\Http\Controllers\Administrator\MenuController::class, 'index'])->name('admin-menus');
        Route::get('/add-menu', [App\Http\Controllers\Administrator\MenuController::class, 'add'])->name('admin-add-menu');
        Route::post('/create-menu', [App\Http\Controllers\Administrator\MenuController::class, 'create'])->name('admin-create-menu');
        Route::get('/view-menu/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'show'])->name('admin-view-menu');
        Route::put('/update-menu', [App\Http\Controllers\Administrator\MenuController::class, 'update'])->name('admin-update-menu');
        Route::delete('/delete-menu', [App\Http\Controllers\Administrator\MenuController::class, 'delete'])->name('admin-delete-menu');
        Route::get('/menu-builder/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'builder'])->name('admin-menu-builder');

        //Menu Items
        Route::post('/create-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'create'])->name('admin-create-menu-item');
        Route::put('/update-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'update'])->name('admin-update-menu-item');
        Route::delete('/delete-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'delete'])->name('admin-delete-menu-item');
        Route::post('/order-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'order'])->name('admin-order-menu-item');
    });

    Route::group(['middleware' => ['auth']], function () {
        //Coupon Code
        Route::get('/', [App\Http\Controllers\Administrator\IndexController::class, 'dashboard'])->name('admin-dashboard');
        Route::get('/coupons', [App\Http\Controllers\Administrator\CouponController::class, 'index'])->name('admin-coupons');
        Route::get('/trash-coupons', [App\Http\Controllers\Administrator\CouponController::class, 'trash'])->name('admin-trash-coupons');
        Route::get('/add-coupon', [App\Http\Controllers\Administrator\CouponController::class, 'add'])->name('admin-add-coupon');
        Route::get('/coupon/{uuid}', [App\Http\Controllers\Administrator\CouponController::class, 'show'])->name('admin-view-coupon');
        Route::post('/create-coupon', [App\Http\Controllers\Administrator\CouponController::class, 'create'])->name('admin-create-coupon');
        Route::put('/update-coupon', [App\Http\Controllers\Administrator\CouponController::class, 'update'])->name('admin-update-coupon');
        Route::delete('/delete-coupon', [App\Http\Controllers\Administrator\CouponController::class, 'delete'])->name('admin-delete-coupon');
        Route::put('/restore-coupon', [App\Http\Controllers\Administrator\CouponController::class, 'restore'])->name('admin-restore-coupon');
        Route::put('/restore-all-coupons', [App\Http\Controllers\Administrator\CouponController::class, 'restoreAll'])->name('admin-restore-all-coupons');
        Route::get('/leads', [App\Http\Controllers\Administrator\LeadController::class, 'index'])->name('admin-leads');

    });
});

Route::group(['middleware' => ['auth', 'role:super-admin|admin']], function () {
    // ERP Sync Cron Job
    Route::get('/dev/cart', [App\Http\Controllers\DevController::class, 'cart'])->name('dev-cart');
});

Route::group(['middleware' => ['block_file_uploads']], function () {
    Route::get('/', [App\Http\Controllers\IndexController::class, 'index'])->name('website');
    Route::get('/{slug}', [App\Http\Controllers\PageController::class, 'index'])->name('page-view')->where('slug', '([A-Za-z0-9\-]+)');

    // Ad Pages
    Route::get('/ads/{slug}', [App\Http\Controllers\AdPageController::class, 'index'])->name('ad-page-view')->where('slug', '([A-Za-z0-9\-]+)');
    Route::post('/ad-page-capture-lead', [App\Http\Controllers\AdPageController::class, 'captureLead'])->name('ad-page-capture-lead');

    //Courses
    Route::get('/courses/{slug}', [App\Http\Controllers\CourseController::class, 'view'])->name('view-courses');
    Route::get('/category/{slug}', [App\Http\Controllers\CourseTypeController::class, 'view'])->name('category');
    Route::get('/training/{slug}', [App\Http\Controllers\TagController::class, 'view'])->name('tag');

    Route::post('/submit-mobile-otp', [App\Http\Controllers\IndexController::class, 'submitMobileOtp'])->name('submit-mobile-otp');
    Route::post('/insert-lead-records', [App\Http\Controllers\IndexController::class, 'insertLeadRecord'])->name('insert-lead-records');
    Route::post('/capture-lead', [App\Http\Controllers\IndexController::class, 'captureLead'])->name('capture-lead');
    Route::post('/save-contact', [App\Http\Controllers\IndexController::class, 'saveContact'])->name('save-contact');
    Route::post('/apply-coupon-code', [App\Http\Controllers\IndexController::class, 'applyCouponCode'])->name('apply-coupon-code');
    Route::post('/get-city-by-state-id', [App\Http\Controllers\IndexController::class, 'getCitiesByStateId'])->name('get-city-by-state-id');
    Route::post('/capture-webinar', [App\Http\Controllers\IndexController::class, 'captureWebinar'])->name('capture-webinar');
    Route::post('/capture-free-webinar', [App\Http\Controllers\IndexController::class, 'captureFreeWebinar'])->name('capture-free-webinar');

    //shobhit Blogs
    Route::get('/shobhit-online/category/{slug}', [App\Http\Controllers\ShobhitController::class, 'index'])->name('shobhit-online-category');
    Route::get('/shobhit-online/{slug}', [App\Http\Controllers\ShobhitController::class, 'view'])->name('shobhit-online-view');

    //Cart
    Route::get('loan/check-eligibility/{course_id}', [App\Http\Controllers\CartController::class, 'checkLoanEligibility'])->name('loan-check-eligibility');
    Route::post('/submit-loan-eligibility-form', [App\Http\Controllers\CartController::class, 'submitLoanEligibilityForm'])->name('submit-loan-eligibility-form');
    Route::post('/upload-payslips', [App\Http\Controllers\CartController::class, 'uploadPayslips'])->name('upload-payslips');

    Route::post('/add-to-cart', [App\Http\Controllers\CartController::class, 'addToCart'])->name('add-to-cart');
    Route::post('/add-addon-to-cart', [App\Http\Controllers\CartController::class, 'addAddonToCart'])->name('add-addon-to-cart');
    Route::get('/index/carts', [App\Http\Controllers\CartController::class, 'carts'])->name('carts');
    Route::post('/remove-from-cart', [App\Http\Controllers\CartController::class, 'removeFromCart'])->name('remove-from-cart');

    //Buy Now
    Route::post('/buy-now', [App\Http\Controllers\CartController::class, 'buyNow'])->name('buy-now');
    //Checkout
    Route::get('/cart/validate', [App\Http\Controllers\CheckoutController::class, 'studentValidate'])->name('validate');
    Route::post('/validate-lead', [App\Http\Controllers\CheckoutController::class, 'validateLead'])->name('validate-lead');
    Route::get('/cart/checkout', [App\Http\Controllers\CheckoutController::class, 'show'])->name('checkout')->middleware('check_cart_item');
    Route::post('/lead-capture-from-checkout', [App\Http\Controllers\CheckoutController::class, 'leadCaptureFromCheckout'])->name('lead-capture-from-checkout');
    Route::get('/cart/checkout/payment', [App\Http\Controllers\CheckoutController::class, 'paymentStep'])->name('checkout-to-payment')->middleware('check_cart_item');
    Route::post('/proceed-to-checkout', [App\Http\Controllers\CheckoutController::class, 'proceedToCheckout'])->name('proceed-to-checkout')->middleware('check_cart_item');
    Route::get('/cart/mail', [App\Http\Controllers\CheckoutController::class, 'mail'])->name('testInvoice');
    Route::post('/direct-course-purchese', [App\Http\Controllers\CheckoutController::class, 'directCoursePurchese'])->name('direct-course-purchese');

    //Payment
    Route::any('/payment/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment-success');
    Route::any('/payment/failed', [App\Http\Controllers\PaymentController::class, 'failed'])->name('payment-failed');

    //Webinar Payment
    Route::post('/payment/weninar/success', [App\Http\Controllers\PaymentController::class, 'webinarSuccess'])->name('weninar-payment-success');
    Route::post('/payment/weninar/failed', [App\Http\Controllers\PaymentController::class, 'webinarFailed'])->name('weninar-payment-failed');

    //Loan Application
    Route::get('/university/loan-eligibility', [App\Http\Controllers\LoanController::class, 'eligibility'])->name('loan-eligibility');
    Route::post('/university/loan-eligibility', [App\Http\Controllers\LoanController::class, 'submitEligibility'])->name('submit-loan-eligibility');
    Route::post('/university/loan-payment-success', [App\Http\Controllers\LoanController::class, 'success'])->name('loan-payment-success');
    Route::post('/university/loan-payment-failed', [App\Http\Controllers\LoanController::class, 'failed'])->name('loan-payment-failed');

    //Api
    Route::get('/api/primary-menu', [App\Http\Controllers\ApiController::class, 'primaryMenu'])->name('api-primary-menu');
    Route::get('/api/cart', [App\Http\Controllers\ApiController::class, 'cart'])->name('api-cart');
    Route::get('/api/footer-menu', [App\Http\Controllers\ApiController::class, 'footerMenu'])->name('api-footer-menu');
    Route::get('/api/courses', [App\Http\Controllers\ApiController::class, 'courses'])->name('api-courses');
    Route::get('/api/course-types', [App\Http\Controllers\ApiController::class, 'courseCategory'])->name('api-courses');
    Route::get('/api/setting/{key}', [App\Http\Controllers\ApiController::class, 'setting'])->name('api-setting');

    //Backup
    Route::get('/google/auth', [App\Http\Controllers\GoogleDriveController::class, 'auth'])->name('google-auth');
    Route::get('/google/callback', [App\Http\Controllers\GoogleDriveController::class, 'callback'])->name('google-callback');
    Route::get('/google/upload', [App\Http\Controllers\GoogleDriveController::class, 'upload'])->name('google-upload');

    // PhonePe
    Route::post('/phonepe/pay', [App\Http\Controllers\PhonepeController::class, 'pay'])->name('phonepe-pay');
    Route::get('/phonepe/callback', [App\Http\Controllers\PhonepeController::class, 'callback'])->name('phonepe.callback'); 
    Route::get('/phonepe/status/{order_id}', [App\Http\Controllers\PhonepeController::class, 'status'])->name('phonepe.status');
    Route::post('/phonepe-course-purchese', [App\Http\Controllers\PhonepeController::class, 'phonepeCoursePurchese'])->name('phonepe-course-purchese');

});