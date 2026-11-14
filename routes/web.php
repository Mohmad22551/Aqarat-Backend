<?php
use App\Http\Controllers\User\InquiryController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\ReactDashboardController as AdminReactDashboardController;
use App\Http\Controllers\Admin\ReactPropertyController as AdminReactPropertyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Inertia\PropertyController as InertiaPropertyController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Owner\ReactContractController as OwnerReactContractController;
use App\Http\Controllers\Owner\ReactDashboardController as OwnerReactDashboardController;
use App\Http\Controllers\Owner\ReactInvoiceController as OwnerReactInvoiceController;
use App\Http\Controllers\Owner\ReactPropertyController as OwnerReactPropertyController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyImageController;
use App\Http\Controllers\PropertyInquiryController;
use App\Http\Controllers\User\ReactContractController as UserReactContractController;
use App\Http\Controllers\User\ReactDashboardController as UserReactDashboardController;
use App\Http\Controllers\User\ReactInquiryController as UserReactInquiryController;
use App\Http\Controllers\User\ReactInvoiceController as UserReactInvoiceController;
use App\Models\Property;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\ReactMaintenanceRequestController
    as UserReactMaintenanceRequestController;
use App\Http\Controllers\Owner\ReactMaintenanceRequestController
    as OwnerReactMaintenanceRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\ReactFavoriteController;
use App\Http\Controllers\NotificationController;
/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $latestProperties = Property::query()
        ->with('images')
        ->latest()
        ->take(6)
        ->get();

    return view('welcome', compact('latestProperties'));
})->name('home');

/*
|--------------------------------------------------------------------------
| المصادقة المخصصة
|--------------------------------------------------------------------------
*/

Route::post(
    '/login',
    [\App\Http\Controllers\AuthController::class, 'login']
)->name('login');

Route::post(
    '/register',
    [\App\Http\Controllers\AuthController::class, 'register']
)->name('register');

/*
|--------------------------------------------------------------------------
| العقارات العامة - Blade
|--------------------------------------------------------------------------
| قائمة العقارات وتفاصيلها متاحة بدون تسجيل دخول.
*/

Route::get(
    '/reports/sales',
    [PropertyController::class, 'salesReport']
)->name('reports.sales');

Route::get(
    '/reports/rentals',
    [PropertyController::class, 'rentalsReport']
)->name('reports.rentals');
Route::get(
    '/reports/governorates',
    [PropertyController::class, 'governoratesReport']
)->name('reports.governorates');

Route::get(
    '/properties/report',
    [PropertyController::class, 'generateReport']
)->name('properties.report');

Route::get(
    '/search',
    [PropertyController::class, 'search']
)->name('properties.search');

Route::get(
    '/properties',
    [PropertyController::class, 'index']
)->name('properties.index');

Route::get(
    '/properties/{property}',
    [PropertyController::class, 'show']
)
    ->whereNumber('property')
    ->name('properties.show');

/*
|--------------------------------------------------------------------------
| العقارات العامة - React / Inertia
|--------------------------------------------------------------------------
| هذان المساران خارج auth حتى لا ينتقل الزائر إلى صفحة تسجيل الدخول
| عند الضغط على زر تفاصيل العقار.
*/

Route::get(
    '/react-properties',
    [InertiaPropertyController::class, 'index']
)->name('react.properties.index');

Route::get(
    '/react-properties/{property}',
    [InertiaPropertyController::class, 'show']
)
    ->whereNumber('property')
    ->name('react.properties.show');

/*
|--------------------------------------------------------------------------
| المسارات المشتركة للمستخدمين المسجلين
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::get(
        '/add-new-property',
        [PropertyController::class, 'create']
    )->name('properties.create');

    Route::resource(
        'properties',
        PropertyController::class
    )->except([
        'index',
        'show',
        'create',
    ]);

    Route::delete(
        '/properties/{property}/images/{image}',
        [PropertyImageController::class, 'destroy']
    )
        ->whereNumber(['property', 'image'])
        ->name('properties.images.destroy');

    Route::post(
        '/properties/images/{image}/set-main',
        [PropertyImageController::class, 'setMain']
    )
        ->whereNumber('image')
        ->name('properties.images.setMain');

    Route::get(
        '/react-inquiries',
        [PropertyInquiryController::class, 'reactIndex']
    )->name('react.inquiries.index');

    Route::get(
        '/inquiries',
        [PropertyInquiryController::class, 'index']
    )->name('inquiries.index');

    Route::post(
        '/properties/{property}/inquiries',
        [PropertyInquiryController::class, 'store']
    )
        ->whereNumber('property')
        ->name('inquiries.store');

    Route::patch(
        '/inquiries/{inquiry}/accept',
        [PropertyInquiryController::class, 'accept']
    )
        ->whereNumber('inquiry')
        ->name('inquiries.accept');

    Route::patch(
        '/inquiries/{inquiry}/reject',
        [PropertyInquiryController::class, 'reject']
    )
        ->whereNumber('inquiry')
        ->name('inquiries.reject');

    Route::patch(
        '/properties/{property}/approve',
        [PropertyController::class, 'approve']
    )
        ->whereNumber('property')
        ->middleware('role:admin')
        ->name('properties.approve');

    Route::patch(
        '/properties/{property}/reject',
        [PropertyController::class, 'reject']
    )
        ->whereNumber('property')
        ->middleware('role:admin')
        ->name('properties.reject');

    Route::view(
        '/two-factor',
        'profile.two-factor'
    )->name('two-factor.page');
});

/*
|--------------------------------------------------------------------------
| لوحة الأدمن
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::patch(
    'react-contracts/{contract}/approve',
    [ContractController::class, 'approve']
)
    ->whereNumber('contract')
    ->name('react.contracts.approve');

Route::patch(
    'react-contracts/{contract}/reject',
    [ContractController::class, 'reject']
)
    ->whereNumber('contract')
    ->name('react.contracts.reject');
        Route::delete(
    'react-properties/{property}',
    [AdminReactPropertyController::class, 'destroy']
)
    ->middleware(['auth', 'role:admin'])
    ->whereNumber('property')
    ->name('react.properties.destroy');
        Route::get(
            'react-dashboard',
            AdminReactDashboardController::class
        )->name('react.dashboard');

        Route::get(
            'react-properties',
            [AdminReactPropertyController::class, 'index']
        )->name('react.properties.index');

        Route::get(
            'react-properties/{property}/edit',
            [AdminReactPropertyController::class, 'edit']
        )
            ->whereNumber('property')
            ->name('react.properties.edit');

        Route::patch(
            'react-properties/{property}',
            [AdminReactPropertyController::class, 'update']
        )
            ->whereNumber('property')
            ->name('react.properties.update');

        Route::patch(
            'react-properties/{property}/approve',
            [AdminReactPropertyController::class, 'approve']
        )
            ->whereNumber('property')
            ->name('react.properties.approve');

        Route::patch(
            'react-properties/{property}/reject',
            [AdminReactPropertyController::class, 'reject']
        )
            ->whereNumber('property')
            ->name('react.properties.reject');

        Route::delete(
            'react-properties/{property}/images/{image}',
            [AdminReactPropertyController::class, 'destroyImage']
        )
            ->whereNumber(['property', 'image'])
            ->name('react.properties.images.destroy');

        Route::get(
            'react-properties/{property}',
            [AdminReactPropertyController::class, 'show']
        )
            ->whereNumber('property')
            ->name('react.properties.show');

        Route::get(
            'react-invoices',
            [InvoiceController::class, 'reactIndex']
        )->name('react.invoices.index');

        Route::get(
            'react-invoices/create',
            [InvoiceController::class, 'reactCreate']
        )->name('react.invoices.create');

        Route::get(
            'react-invoices/{invoice}/edit',
            [InvoiceController::class, 'reactEdit']
        )
            ->whereNumber('invoice')
            ->name('react.invoices.edit');

        Route::get(
            'react-invoices/{invoice}',
            [InvoiceController::class, 'reactShow']
        )
            ->whereNumber('invoice')
            ->name('react.invoices.show');

        Route::get(
            'react-contracts',
            [ContractController::class, 'reactIndex']
        )->name('react.contracts.index');

        Route::get(
            'react-contracts/create',
            [ContractController::class, 'reactCreate']
        )->name('react.contracts.create');

        Route::post(
            'react-contracts',
            [ContractController::class, 'store']
        )->name('react.contracts.store');

        Route::get(
            'react-contracts/{contract}/edit',
            [ContractController::class, 'reactEdit']
        )
            ->whereNumber('contract')
            ->name('react.contracts.edit');

        Route::get(
            'react-contracts/{contract}',
            [ContractController::class, 'reactShow']
        )
            ->whereNumber('contract')
            ->name('react.contracts.show');

        Route::patch(
            'invoices/{invoice}/pay',
            [InvoiceController::class, 'markAsPaid']
        )
            ->whereNumber('invoice')
            ->name('invoices.pay');

     
        Route::resource(
            'invoices',
            InvoiceController::class
        );

        Route::patch(
            'contracts/{contract}/approve',
            [ContractController::class, 'approve']
        )
            ->whereNumber('contract')
            ->name('contracts.approve');

        Route::patch(
            'contracts/{contract}/cancel',
            [ContractController::class, 'cancel']
        )
            ->whereNumber('contract')
            ->name('contracts.cancel');

        Route::get(
            'contracts/{contract}/print',
            [ContractController::class, 'print']
        )
            ->whereNumber('contract')
            ->name('contracts.print');

        Route::resource(
            'contracts',
            ContractController::class
        );
    });

/*
|--------------------------------------------------------------------------
| لوحة المالك
|--------------------------------------------------------------------------
*/

Route::prefix('owner')
    ->name('owner.')
    ->middleware(['auth', 'role:owner'])
    ->group(function () {
        Route::delete(
    'react-properties/{property}',
    [OwnerReactPropertyController::class, 'destroy']
)
    ->whereNumber('property')
    ->name('react.properties.destroy');
        Route::delete(
    'react-properties/{property}/images/{image}',
    [OwnerReactPropertyController::class, 'destroyImage']
)
    ->whereNumber(['property', 'image'])
    ->name('react.properties.images.destroy');

        Route::patch(
    'react-invoices/{invoice}/pay',
    [OwnerReactInvoiceController::class, 'markAsPaid']
)
    ->whereNumber('invoice')
    ->name('react.invoices.pay');
        Route::get(
    'react-contracts/create',
    [OwnerReactContractController::class, 'create']
)->name('react.contracts.create');

Route::post(
    'react-contracts',
    [OwnerReactContractController::class, 'store']
)->name('react.contracts.store');

Route::get(
    'react-contracts/{contract}/edit',
    [OwnerReactContractController::class, 'edit']
)
    ->whereNumber('contract')
    ->name('react.contracts.edit');

Route::patch(
    'react-contracts/{contract}',
    [OwnerReactContractController::class, 'update']
)
    ->whereNumber('contract')
    ->name('react.contracts.update');

Route::patch(
    'react-contracts/{contract}/submit',
    [
        OwnerReactContractController::class,
        'submitForApproval',
    ]
)
    ->whereNumber('contract')
    ->name('react.contracts.submit');
        Route::patch(
    'react-maintenance/{maintenance}/status',
    [
        OwnerReactMaintenanceRequestController::class,
        'updateStatus',
    ]
)
    ->whereNumber('maintenance')
    ->name('react.maintenance.status');
        Route::get(
    'react-contracts/{contract}/print',
    [OwnerReactContractController::class, 'print']
)
    ->whereNumber('contract')
    ->name('react.contracts.print');
        Route::get(
            'react-dashboard',
            OwnerReactDashboardController::class
        )->name('react.dashboard');

        Route::get(
            'react-properties',
            [OwnerReactPropertyController::class, 'index']
        )->name('react.properties.index');

        Route::get(
            'react-properties/{property}/edit',
            [OwnerReactPropertyController::class, 'edit']
        )
            ->whereNumber('property')
            ->name('react.properties.edit');

        Route::patch(
            'react-properties/{property}',
            [OwnerReactPropertyController::class, 'update']
        )
            ->whereNumber('property')
            ->name('react.properties.update');

        Route::get(
            'react-invoices',
            [OwnerReactInvoiceController::class, 'index']
        )->name('react.invoices.index');

        Route::get(
            'react-invoices/{invoice}',
            [OwnerReactInvoiceController::class, 'show']
        )
            ->whereNumber('invoice')
            ->name('react.invoices.show');

        Route::get(
            'react-contracts',
            [OwnerReactContractController::class, 'index']
        )->name('react.contracts.index');

        Route::get(
            'react-contracts/{contract}',
            [OwnerReactContractController::class, 'show']
        )
            ->whereNumber('contract')
            ->name('react.contracts.show');
            Route::get(
    'react-maintenance',
    [OwnerReactMaintenanceRequestController::class, 'index']
)->name('react.maintenance.index');

Route::get(
    'react-maintenance/{maintenance}',
    [OwnerReactMaintenanceRequestController::class, 'show']
)
    ->whereNumber('maintenance')
    ->name('react.maintenance.show');
    });

/*
|--------------------------------------------------------------------------
| لوحة المستخدم
|--------------------------------------------------------------------------
*/

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'role:user'])
    ->group(function () {
        Route::get(
    'react-favorites',
    [ReactFavoriteController::class, 'index']
)->name('react.favorites.index');

Route::post(
    'react-favorites/{property}',
    [ReactFavoriteController::class, 'store']
)
    ->whereNumber('property')
    ->name('react.favorites.store');

Route::delete(
    'react-favorites/{property}',
    [ReactFavoriteController::class, 'destroy']
)
    ->whereNumber('property')
    ->name('react.favorites.destroy');
    Route::delete(
    'react-inquiries/{inquiry}',
    [UserReactInquiryController::class, 'destroy']
)
    ->whereNumber('inquiry')
    ->name('react.inquiries.destroy');    

        Route::get(
            'react-dashboard',
            UserReactDashboardController::class
        )->name('react.dashboard');

        Route::get(
            'react-invoices',
            [UserReactInvoiceController::class, 'index']
        )->name('react.invoices.index');
        Route::get(
            'react-invoices/{invoice}',
            [UserReactInvoiceController::class, 'show']
        )
            ->whereNumber('invoice')
            ->name('react.invoices.show');

        Route::get(
            'react-inquiries',
            [UserReactInquiryController::class, 'index']
        )->name('react.inquiries.index');

        Route::post(
            'react-inquiries',
            [UserReactInquiryController::class, 'store']
        )->name('react.inquiries.store');

        Route::get(
            'react-inquiries/{inquiry}',
            [UserReactInquiryController::class, 'show']
        )
            ->whereNumber('inquiry')
            ->name('react.inquiries.show');

        Route::get(
            'react-contracts',
            [UserReactContractController::class, 'index']
        )->name('react.contracts.index');

        Route::get(
            'react-contracts/{contract}',
            [UserReactContractController::class, 'show']
        )
            ->whereNumber('contract')
            ->name('react.contracts.show');
            Route::get(
    'react-maintenance',
    [UserReactMaintenanceRequestController::class, 'index']
)->name('react.maintenance.index');

Route::get(
    'react-maintenance/create',
    [UserReactMaintenanceRequestController::class, 'create']
)->name('react.maintenance.create');

Route::post(
    'react-maintenance',
    [UserReactMaintenanceRequestController::class, 'store']
)->name('react.maintenance.store');

Route::get(
    'react-maintenance/{maintenance}',
    [UserReactMaintenanceRequestController::class, 'show']
)
    ->whereNumber('maintenance')
    ->name('react.maintenance.show');
    });
    Route::get(
    '/verify-email-code',
    [AuthController::class, 'showEmailVerificationForm']
)->name('verification.code.form');

Route::post(
    '/verify-email-code',
    [AuthController::class, 'verifyEmailCode']
)->name('verification.code.verify');

Route::post(
    '/verify-email-code/resend',
    [AuthController::class, 'resendEmailVerificationCode']
)
    ->middleware('throttle:3,1')
    ->name('verification.code.resend');
Route::middleware('auth')->group(function () {

    Route::get(
        '/notifications',
        [NotificationController::class, 'index']
    )->name('notifications.index');

    Route::post(
        '/notifications/read-all',
        [NotificationController::class, 'readAll']
    )->name('notifications.read-all');

    Route::delete(
        '/notifications/clear-read',
        [NotificationController::class, 'clearRead']
    )->name('notifications.clear-read');

    Route::post(
        '/notifications/{id}/read',
        [NotificationController::class, 'read']
    )->name('notifications.read');

    Route::delete(
        '/notifications/{id}',
        [NotificationController::class, 'destroy']
    )->name('notifications.destroy');
});
/*
|--------------------------------------------------------------------------
| ملفات المسارات الإضافية
|--------------------------------------------------------------------------
*/

require __DIR__ . '/dashboard.php';
