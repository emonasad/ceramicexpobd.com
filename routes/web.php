<?php

Route::get('/', 'CommonController@home')->name('home');

Route::post('/subscribe', 'CommonController@storSubscribe')->name('home.subscribe');

Route::get('/exhibitors/local-exhibitors', 'CommonController@localExhibitors')->name('exhibitors.local');
Route::get('/exhibitors/international-exhibitors', 'CommonController@internationalExhibitors')->name('exhibitors.international');

Route::get('/exhibitors/freight-forwarding', 'CommonController@freightForwarding')->name('exhibitors.freightForwarding');
Route::get('/exhibitors/booth-design-logistics', 'CommonController@boothDesignLogistics')->name('exhibitors.boothDesignLogistics');

Route::get('/floor-plan/{slug}', 'CommonController@floorPlan')->name('front.floorPlan');
Route::get('/floor-plan/{id}/pdf', 'CommonController@floorPlanShowPdf')->name('front.floorplan.pdf');

Route::get('/brochure', 'CommonController@brochure')->name('front.brochure');
Route::get('/brochure/{id}/pdf', 'CommonController@brochureShowPdf')->name('front.brochure.pdf');

Route::get('/exhibitor-manual', 'CommonController@exhibitorManual')->name('front.exhibitorManual');
Route::get('/exhibitor-manual/{id}/pdf', 'CommonController@exhibitorManualShowPdf')->name('front.exhibitorManual.pdf');

Route::get('/event-directory', 'CommonController@eventDirectory')->name('front.eventDirectory');
Route::get('/event-directory/{year}', 'CommonController@eventDirectoryYear')->name('front.eventDirectory.year');
Route::get('/event-directory/{id}/pdf', 'CommonController@eventDirectoryShowPdf')->name('front.eventDirectory.pdf');

Route::get('/event/{slug}', 'CommonController@eventPages')->name('front.event');

Route::get('/partners-and-associates', 'CommonController@partnersAndAssociates')->name('front.partnersAndAssociates');

Route::get('/post-event/{slug}', 'CommonController@postEvent')->name('front.postEvent');
Route::get('/post-event/{id}/pdf', 'CommonController@postEventShowPdf')->name('front.postEvent.pdf');

Route::get('/venue-details', 'CommonController@venueDetails')->name('front.venueDetails');

Route::get('/news/{type}', 'CommonController@news')->name('front.news');

Route::get('/gallery/{year}', 'CommonController@galleryYear')->name('front.gallery');
Route::get('/gallery/{year}/{slug}', 'CommonController@gallerySubcategory')->name('front.gallery.subcategory');

Route::get('/contact', 'CommonController@contact')->name('front.contact');
Route::post('/contact-store', 'CommonController@contactStore')->name('front.contact.store');

Route::get('/seminar-topic', 'CommonController@seminarTopic')->name('front.seminarTopic');
Route::get('/seminar-speakers', 'CommonController@seminarSpeakers')->name('front.seminarSpeakers');
Route::get('/accommodation', 'CommonController@accommodation')->name('front.accommodation');
Route::get('/videos', 'CommonController@videos')->name('front.videos');
Route::get('/chairman-message/{title}', 'CommonController@cm')->name('front.cm');



Route::get('/registration', 'CommonController@registration')->name('front.registration');
Route::get('/foreign-guest-registration', 'CommonController@registrationForeignGuest')->name('front.registrationForeignGuest');
Route::post('foreign-guest/registration-store', 'CommonController@registrationStoreForeign')->name('front.registrationStoreForeign');


Route::get('/registration-seminar', 'CommonController@registrationSeminar')->name('front.registration.seminar');
Route::post('/front-registration-store', 'CommonController@registrationStore')->name('front.registrationStore');
Route::post('/registration-store', 'CommonController@registrationSeminarStore')->name('front.registrationStore.seminar');




// Web.php or routes.php

Route::get('/getSubCategories/{category_id}', 'Controller@getSubCategories');
Route::get('/getChildCategories/{sub_category_id}', 'Controller@getChildCategories');

/*Route::redirect('/', '/login');*/
Route::get('/home', function () {
    if (session('status')) {
        return redirect()->route('admin.home')->with('status', session('status'));
    }

    return redirect()->route('admin.home');
});

Auth::routes(['register' => false]);

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['auth']], function () {
    Route::get('/', 'HomeController@index')->name('home');
    // Permissions
    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::resource('permissions', 'PermissionsController');

    // Roles
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    // Users
    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    Route::resource('users', 'UsersController');

    // Slider
    Route::delete('sliders/destroy', 'SliderController@massDestroy')->name('sliders.massDestroy');
    Route::post('sliders/media', 'SliderController@storeMedia')->name('sliders.storeMedia');
    Route::post('sliders/ckmedia', 'SliderController@storeCKEditorImages')->name('sliders.storeCKEditorImages');
    Route::resource('sliders', 'SliderController');

    // Product Category
    Route::delete('product-categories/destroy', 'ProductCategoryController@massDestroy')->name('product-categories.massDestroy');
    Route::post('product-categories/media', 'ProductCategoryController@storeMedia')->name('product-categories.storeMedia');
    Route::post('product-categories/ckmedia', 'ProductCategoryController@storeCKEditorImages')->name('product-categories.storeCKEditorImages');
    Route::resource('product-categories', 'ProductCategoryController');

    // Sub Category
    Route::delete('sub-categories/destroy', 'SubCategoryController@massDestroy')->name('sub-categories.massDestroy');
    Route::post('sub-categories/media', 'SubCategoryController@storeMedia')->name('sub-categories.storeMedia');
    Route::post('sub-categories/ckmedia', 'SubCategoryController@storeCKEditorImages')->name('sub-categories.storeCKEditorImages');
    Route::resource('sub-categories', 'SubCategoryController');

    // Child Category
    Route::delete('child-categories/destroy', 'ChildCategoryController@massDestroy')->name('child-categories.massDestroy');
    Route::post('child-categories/media', 'ChildCategoryController@storeMedia')->name('child-categories.storeMedia');
    Route::post('child-categories/ckmedia', 'ChildCategoryController@storeCKEditorImages')->name('child-categories.storeCKEditorImages');
    Route::resource('child-categories', 'ChildCategoryController');

    // Product
    Route::delete('products/destroy', 'ProductController@massDestroy')->name('products.massDestroy');
    Route::post('products/media', 'ProductController@storeMedia')->name('products.storeMedia');
    Route::post('products/ckmedia', 'ProductController@storeCKEditorImages')->name('products.storeCKEditorImages');
    Route::resource('products', 'ProductController');

    // Category
    Route::delete('categories/destroy', 'CategoryController@massDestroy')->name('categories.massDestroy');
    Route::post('categories/media', 'CategoryController@storeMedia')->name('categories.storeMedia');
    Route::post('categories/ckmedia', 'CategoryController@storeCKEditorImages')->name('categories.storeCKEditorImages');
    Route::resource('categories', 'CategoryController');

    // Project
    Route::delete('projects/destroy', 'ProjectController@massDestroy')->name('projects.massDestroy');
    Route::post('projects/media', 'ProjectController@storeMedia')->name('projects.storeMedia');
    Route::post('projects/ckmedia', 'ProjectController@storeCKEditorImages')->name('projects.storeCKEditorImages');
    Route::resource('projects', 'ProjectController');

    // Newslatter
    Route::delete('newslatters/destroy', 'NewslatterController@massDestroy')->name('newslatters.massDestroy');
    Route::post('newslatters/media', 'NewslatterController@storeMedia')->name('newslatters.storeMedia');
    Route::post('newslatters/ckmedia', 'NewslatterController@storeCKEditorImages')->name('newslatters.storeCKEditorImages');
    Route::resource('newslatters', 'NewslatterController');

    // Platform
    Route::delete('platforms/destroy', 'PlatformController@massDestroy')->name('platforms.massDestroy');
    Route::post('platforms/media', 'PlatformController@storeMedia')->name('platforms.storeMedia');
    Route::post('platforms/ckmedia', 'PlatformController@storeCKEditorImages')->name('platforms.storeCKEditorImages');
    Route::resource('platforms', 'PlatformController');

    // Office Address
    Route::delete('office-addresses/destroy', 'OfficeAddressController@massDestroy')->name('office-addresses.massDestroy');
    Route::resource('office-addresses', 'OfficeAddressController');

    // Client
    Route::delete('clients/destroy', 'ClientController@massDestroy')->name('clients.massDestroy');
    Route::post('clients/media', 'ClientController@storeMedia')->name('clients.storeMedia');
    Route::post('clients/ckmedia', 'ClientController@storeCKEditorImages')->name('clients.storeCKEditorImages');
    Route::resource('clients', 'ClientController');

    // About Us
    Route::delete('about-uss/destroy', 'AboutUsController@massDestroy')->name('about-uss.massDestroy');
    Route::post('about-uss/media', 'AboutUsController@storeMedia')->name('about-uss.storeMedia');
    Route::post('about-uss/ckmedia', 'AboutUsController@storeCKEditorImages')->name('about-uss.storeCKEditorImages');
    Route::resource('about-uss', 'AboutUsController');

    // About Service
    Route::delete('about-services/destroy', 'AboutServiceController@massDestroy')->name('about-services.massDestroy');
    Route::post('about-services/media', 'AboutServiceController@storeMedia')->name('about-services.storeMedia');
    Route::post('about-services/ckmedia', 'AboutServiceController@storeCKEditorImages')->name('about-services.storeCKEditorImages');
    Route::resource('about-services', 'AboutServiceController');

    // Contact
    Route::delete('contacts/destroy', 'ContactController@massDestroy')->name('contacts.massDestroy');
    Route::resource('contacts', 'ContactController');

    // Blog
    Route::delete('blogs/destroy', 'BlogController@massDestroy')->name('blogs.massDestroy');
    Route::post('blogs/media', 'BlogController@storeMedia')->name('blogs.storeMedia');
    Route::post('blogs/ckmedia', 'BlogController@storeCKEditorImages')->name('blogs.storeCKEditorImages');
    Route::resource('blogs', 'BlogController');

    // Servicee Page
    Route::delete('servicee-pages/destroy', 'ServiceePageController@massDestroy')->name('servicee-pages.massDestroy');
    Route::resource('servicee-pages', 'ServiceePageController');

    // Workflow Category
    Route::delete('workflow-categories/destroy', 'WorkflowCategoryController@massDestroy')->name('workflow-categories.massDestroy');
    Route::resource('workflow-categories', 'WorkflowCategoryController');

    // Workflow Service
    Route::delete('workflow-services/destroy', 'WorkflowServiceController@massDestroy')->name('workflow-services.massDestroy');
    Route::resource('workflow-services', 'WorkflowServiceController');

    // Service
    Route::delete('services/destroy', 'ServiceController@massDestroy')->name('services.massDestroy');
    Route::post('services/media', 'ServiceController@storeMedia')->name('services.storeMedia');
    Route::post('services/ckmedia', 'ServiceController@storeCKEditorImages')->name('services.storeCKEditorImages');
    Route::resource('services', 'ServiceController');

    // Award List
    Route::delete('award-lists/destroy', 'AwardListController@massDestroy')->name('award-lists.massDestroy');
    Route::resource('award-lists', 'AwardListController');

    // Brand
    Route::delete('brands/destroy', 'BrandController@massDestroy')->name('brands.massDestroy');
    Route::post('brands/media', 'BrandController@storeMedia')->name('brands.storeMedia');
    Route::post('brands/ckmedia', 'BrandController@storeCKEditorImages')->name('brands.storeCKEditorImages');
    Route::resource('brands', 'BrandController');

    // Brand List
    Route::delete('brand-lists/destroy', 'BrandListController@massDestroy')->name('brand-lists.massDestroy');
    Route::post('brand-lists/media', 'BrandListController@storeMedia')->name('brand-lists.storeMedia');
    Route::post('brand-lists/ckmedia', 'BrandListController@storeCKEditorImages')->name('brand-lists.storeCKEditorImages');
    Route::resource('brand-lists', 'BrandListController');
});
Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'Auth', 'middleware' => ['auth']], function () {
    // Change password
    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
});

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
});


// Page Manage
Route::group(['prefix' => 'admin/pages', 'namespace' => 'Admin\Pages', 'middleware' => ['auth']], function () {
    Route::get('/home', 'HomeManageController@index')->name('pages.home');
    Route::post('/save', 'HomeManageController@save')->name('pages.save');

    // Subscribe
    Route::get('/subscribe', 'SubscribeManageController@index')->name('pages.subscribe');
    Route::delete('/delete/{id}', 'SubscribeManageController@delete')->name('pages.subscribe.delete');

    // Sponsor
    Route::delete('/sponsors/destroy', 'SponsorController@massDestroy')->name('sponsors.massDestroy');
    Route::post('/sponsors/media', 'SponsorController@storeMedia')->name('sponsors.storeMedia');
    Route::post('/sponsors/ckmedia', 'SponsorController@storeCKEditorImages')->name('sponsors.storeCKEditorImages');
    Route::resource('/sponsors', 'SponsorController');

    // Exhibitors
    Route::delete('/exhibitors/destroy', 'ExhibitorController@massDestroy')->name('exhibitors.massDestroy');
    Route::post('/exhibitors/media', 'ExhibitorController@storeMedia')->name('exhibitors.storeMedia');
    Route::post('/exhibitors/ckmedia', 'ExhibitorController@storeCKEditorImages')->name('exhibitors.storeCKEditorImages');
    Route::resource('/exhibitors', 'ExhibitorController');

    // Floor Plan
    Route::delete('/floorplan/destroy', 'FloorplanController@massDestroy')->name('floorplan.massDestroy');
    Route::post('/floorplan/media', 'FloorplanController@storeMedia')->name('floorplan.storeMedia');
    Route::post('/floorplan/ckmedia', 'FloorplanController@storeCKEditorImages')->name('floorplan.storeCKEditorImages');
    Route::get('/floorplan/{id}/pdf', 'FloorplanController@showPdf')->name('floorplan.pdf');
    Route::resource('/floorplan', 'FloorplanController');

    // Brochure
    Route::post('/brochure/store', 'BrochureController@store')->name('brochure.store');
    Route::get('/brochure', 'BrochureController@index')->name('brochure.index');
    Route::get('/brochure/{id}/pdf', 'BrochureController@showPdf')->name('brochure.pdf');
    
    // eventDirectory
    // Route::post('/eventDirectory/store', 'EventDirectoryController@store')->name('eventDirectory.store');
    // Route::get('/eventDirectory', 'EventDirectoryController@index')->name('eventDirectory.index');
    // Route::get('/event-directory/{year}', 'CommonController@eventDirectoryYear')->name('front.eventDirectory.year');
    // Route::get('/eventDirectory/{id}/pdf', 'EventDirectoryController@showPdf')->name('eventDirectory.pdf');

    // eventDirectory
    Route::post('/eventDirectory/store', 'EventDirectoryController@store')->name('eventDirectory.store');
    Route::get('/eventDirectory', 'EventDirectoryController@index')->name('eventDirectory.index');
    Route::get('/eventDirectory/{id}/edit', 'EventDirectoryController@edit')->name('eventDirectory.edit');
    Route::put('/eventDirectory/{id}/update', 'EventDirectoryController@update')->name('eventDirectory.update');
    Route::delete('/eventDirectory/{id}', 'EventDirectoryController@destroy')->name('eventDirectory.destroy');
    Route::get('/eventDirectory/upload/{id}', 'EventDirectoryController@imageUpload')->name('eventDirectory.imageUpload');
    Route::post('/eventDirectory/upload/image/{id}', 'EventDirectoryController@imageStore')->name('eventDirectory.imageStore');
    Route::post('/eventDirectory/media', 'EventDirectoryController@storeMedia')->name('eventDirectory.storeMedia');
    Route::delete('/eventDirectory/media/delete/{eventDirectoryId}/{mediaId}', 'EventDirectoryController@deleteMedia')->name('eventDirectory.deleteMedia');
    Route::get('/eventDirectory/{id}/pdf', 'EventDirectoryController@showPdf')->name('eventDirectory.pdf');
    
    // Exhibitor manual
    Route::post('/exhibitor-manual/store', 'ExhibitorManualController@store')->name('exhibitorManual.store');
    Route::get('/exhibitor-manual', 'ExhibitorManualController@index')->name('exhibitorManual.index');
    Route::get('/exhibitor-manual/{id}/pdf', 'ExhibitorManualController@showPdf')->name('exhibitorManual.pdf');

    // Event
    Route::get('/event', 'EventController@index')->name('event.index');
    Route::get('/event/create', 'EventController@create')->name('event.create');
    Route::get('/event/{id}/edit', 'EventController@edit')->name('event.edit');
    Route::put('/event/{id}/update', 'EventController@update')->name('event.update');
    Route::post('/event/store', 'EventController@store')->name('event.store');

    Route::delete('/event/{event}', 'EventController@destroy')->name('event.destroy');
    Route::delete('/event/destroy', 'EventController@massDestroy')->name('event.massDestroy');
    Route::post('/event/media', 'EventController@storeMedia')->name('event.storeMedia');
    Route::post('/event/ckmedia', 'EventController@storeCKEditorImages')->name('event.storeCKEditorImages');

    // PARTNERS & ASSOCIATES
    Route::delete('/partners-and-associates/destroy', 'PartnersAndAssociatesController@massDestroy')->name('partners-and-associates.massDestroy');
    Route::post('/partners-and-associates/media', 'PartnersAndAssociatesController@storeMedia')->name('partners-and-associates.storeMedia');
    Route::post('/partners-and-associates/ckmedia', 'PartnersAndAssociatesController@storeCKEditorImages')->name('partners-and-associates.storeCKEditorImages');
    Route::resource('/partners-and-associates', 'PartnersAndAssociatesController');

    // Event Post
    Route::get('/post-event', 'EventController@posts')->name('postEvent');
    Route::get('/post-event/create', 'EventController@postCreate')->name('postEvent.create');
    Route::get('/post-event/edit/{id}', 'EventController@postEdit')->name('postEvent.edit');
    Route::post('/post-event/update/{id}', 'EventController@postUpdate')->name('postEvent.postUpdate');
    Route::post('/post-event/store', 'EventController@postStore')->name('postEvent.postStore');
    Route::delete('/post-event/delete/{id}', 'EventController@postDelete')->name('postEvent.postDelete');
    Route::get('/post-event/{id}/pdf', 'EventController@showPdf')->name('postevent.pdf');

    Route::get('/post-event/upload/{id}', 'EventController@postImageUpload')->name('postEvent.imageUpload');
    Route::post('/post-event/upload/image/{id}', 'EventController@postImageStore')->name('postEvent.postImageStore');
    Route::post('/post-event/media', 'EventController@storeMedia')->name('postEvent.storeMedia');
    Route::delete('/post-event/media/delete/{postId}/{mediaId}', 'EventController@deleteMedia')->name('postEvent.deleteMedia');

    // Venue Details
    Route::post('/venue-details/media', 'VenueDetailController@storeMedia')->name('venue-details.storeMedia');
    Route::resource('/venue-details', 'VenueDetailController');

    // News
    Route::delete('/news/destroy', 'NewsController@massDestroy')->name('news.massDestroy');
    Route::post('/news/media', 'NewsController@storeMedia')->name('news.storeMedia');
    Route::post('/news/ckmedia', 'NewsController@storeCKEditorImages')->name('news.storeCKEditorImages');
    Route::resource('/news', 'NewsController');

    // Gallery
    Route::get('/gallery', 'GalleryController@gallery')->name('gallery.index');
    Route::get('/gallery/create', 'GalleryController@galleryCreate')->name('gallery.create');
    Route::get('/gallery/edit/{id}', 'GalleryController@galleryEdit')->name('gallery.edit');
    Route::post('/gallery/update/{id}', 'GalleryController@galleryUpdate')->name('gallery.postUpdate');
    Route::post('/gallery/store', 'GalleryController@galleryStore')->name('gallery.postStore');
    Route::delete('/gallery/delete/{id}', 'GalleryController@galleryDelete')->name('gallery.postDelete');

    Route::get('/gallery/upload/{id}', 'GalleryController@galleryImageUpload')->name('gallery.imageUpload');
    Route::post('/gallery/upload/image/{id}', 'GalleryController@galleryImageStore')->name('gallery.postImageStore');
    Route::post('/gallery/media', 'GalleryController@storeMedia')->name('gallery.storeMedia');
    Route::delete('/gallery/media/delete/{galleryId}/{mediaId}', 'GalleryController@deleteMedia')->name('gallery.deleteMedia');

    // Registration
    Route::delete('/registration/destroy', 'RegistrationController@massDestroy')->name('registration.massDestroy');
    Route::resource('/registration', 'RegistrationController');
    
    Route::delete('/seminar-registration/destroy', 'SeminarRegistrationController@massDestroy')->name('seminar.registration.massDestroy');
    Route::resource('/seminar-registration', 'SeminarRegistrationController');
    
    //foreign registration
    Route::delete('/foreign-registration/destroy', 'ForeignRegistrationController@massDestroy')->name('foreign.registration.massDestroy');
    Route::resource('/foreign-registration', 'ForeignRegistrationController');

    // Speakers
    Route::delete('/speakers/destroy', 'SpeakersController@massDestroy')->name('speakers.massDestroy');
    Route::post('/speakers/media', 'SpeakersController@storeMedia')->name('speakers.storeMedia');
    Route::post('/speakers/ckmedia', 'SpeakersController@storeCKEditorImages')->name('speakers.storeCKEditorImages');
    Route::resource('/speakers', 'SpeakersController');

    // Seminar Topic
    Route::resource('/seminar-topic', 'SeminarTopicController');
    // Video Galary
    Route::resource('/video-gallery', 'VideoGalleryController');

    // Accommodation
    Route::delete('/accommodation/destroy', 'AccommodationController@massDestroy')->name('accommodation.massDestroy');
    Route::post('/accommodation/media', 'AccommodationController@storeMedia')->name('accommodation.storeMedia');
    Route::post('/accommodation/ckmedia', 'AccommodationController@storeCKEditorImages')->name('accommodation.storeCKEditorImages');
    Route::resource('/accommodation', 'AccommodationController');
    
    // messages
    Route::delete('/message/destroy', 'MessageController@massDestroy')->name('message.massDestroy');
    Route::post('/message/media', 'MessageController@storeMedia')->name('message.storeMedia');
    Route::post('/message/ckmedia', 'MessageController@storeCKEditorImages')->name('message.storeCKEditorImages');
    Route::resource('/messages', 'MessageController');
});



// use Illuminate\Support\Facades\Route;

// Route::get('/registration', function () {
//     return redirect()->away('https://ceb25.ceramicexpobd.com');
// });
