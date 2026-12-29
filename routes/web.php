<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::get('/', function () {
    return view('welcome');
});
Route::get('/logout', 'Auth\LoginController@logout');

// Route::get('sendPaymentFailed', 'PaymentController@sendPaymentFailed');
Route::get('permohonan', 'ApplicationController@index');
Route::get('permohonan/{id}/step1', 'ApplicationController@step1');
Route::post('permohonan/{id}/step1/store', 'ApplicationController@step1submit');
Route::get('permohonan/{id}/step2', 'ApplicationController@step2');
Route::post('permohonan/{id}/step2/store', 'ApplicationController@step2submit');
Route::get('permohonan/{id}/step3', 'ApplicationController@step3');
Route::post('permohonan/{id}/step3/store', 'ApplicationController@step3submit');
Route::get('permohonan/{id}/step4', 'ApplicationController@step4');
Route::post('permohonan/{id}/step4/store', 'ApplicationController@step4submit');
Route::get('permohonan/{id}/step5', 'ApplicationController@step5');
Route::post('permohonan/{id}/step5/store', 'ApplicationController@step5submit');
Route::get('permohonan/{id}/step6', 'ApplicationController@step6');
Route::post('permohonan/{id}/step6/store', 'ApplicationController@step6submit');
Route::get('permohonan/{id}/step7', 'ApplicationController@step7');
Route::post('permohonan/{id}/step7/store', 'ApplicationController@step7submit');
Route::get('permohonan/{id}/step8', 'ApplicationController@step8');
Route::post('permohonan/{id}/step8/store', 'ApplicationController@step8submit');
Route::get('permohonan/{id}/step9', 'ApplicationController@step9');
Route::post('permohonan/{id}/step9/store', 'ApplicationController@step9submit');
Route::post('permohonan/{id}/processDocument', 'ApplicationController@processDocument');

Route::get('license/select', 'LicenseController@select');
Route::get('license/delete/{id}', 'LicenseController@delete');
Route::get('store_sign/delete/{id}', 'StoreSignController@delete');
Route::get('address/delete/{id}', 'AddressController@delete');
Route::get('ssm/delete/{id}', 'SSMController@delete');
Route::get('ic/delete/{id}', 'ICController@delete');

Route::get('/payment/checkout/{id}', 'PaymentController@checkout');
Route::post('/payment/proceed/{id}', 'PaymentController@proceed');
Route::any('payment/callback/{id}', 'PaymentController@callback');

Route::get('certificate/{id}', 'CertificateController@index');
Route::get('certificate/detail/{id}', 'CertificateController@detail');
Route::get('receipt/{id}', 'CertificateController@receipt');
Route::get('sendUpdatedCertificate/{id}', 'PaymentController@sendUpdatedCertificate');
Route::get('sendUpdatedPermit/{id}', 'PaymentController@sendUpdatedPermit');

Route::prefix('pematuhan')->group(function () {
    Route::get('/requestor/{id1}/{id2}', 'ComplianceController@applicantDetail');

    Route::get('/requestor/{id1}/{id2}/result', 'ComplianceFeedbackController@result');
    Route::get('/requestor/{id1}/{id2}/feedback', 'ComplianceFeedbackController@feedback');
    Route::post('/requestor/{id1}/{id2}/feedback/store', 'ComplianceFeedbackController@feedbackStore');

    Route::group(['middleware' => ['auth', 'verified', 'role:officer']], function () {
        Route::get('/officer/{id1}/{id2}', 'ComplianceController@index');
        Route::post('/officer/{id1}/{id2}/index/store', 'ComplianceController@indexStore');
        Route::get('/officer/{id1}/{id2}/amendment', 'ComplianceController@amendment');
        Route::post('/officer/{id1}/{id2}/amendment/store', 'ComplianceController@amendmentStore');
        Route::get('/officer/{id1}/{id2}/amendment/delete', 'ComplianceController@amendmentDelete');
        Route::get('/officer/{id1}/{id2}/document', 'ComplianceController@document');
        Route::post('/officer/{id1}/{id2}/document/store', 'ComplianceController@documentStore');
        Route::get('/officer/{id1}/{id2}/{id3}/risk', 'ComplianceController@risk');
        Route::post('/officer/{id1}/{id2}/{id3}/risk/store', 'ComplianceController@riskStore');

        Route::get('/officer/{id1}/{id2}/result', 'ComplianceController@result');
        Route::get('/officer/{id1}/{id2}/notify', 'ComplianceController@notify');
        Route::get('/officer/{id1}/{id2}/complete', 'ComplianceController@complete');
        Route::post('/officer/{id1}/{id2}/cancel', 'ComplianceController@cancel');
    });

    Route::get('license/select/{id}', 'LicenseController@selectCompliance');
});
Route::get('sendResultCompliance/{compliance_id}/{application_ref_no}/notify', 'ComplianceController@notify1');

Route::prefix('pindaan')->group(function () {
    Route::get('/', 'AmendmentController@index');
    Route::get('/list', 'AmendmentController@list');
    Route::get('/list/data', 'AmendmentController@getData');
    Route::get('/application/detail/{id}/edit', 'AmendmentController@edit');
    Route::post('/application/detail/{id}/update', 'AmendmentController@update');

    Route::get('/detail/{id}', 'AmendmentController@detail');

    Route::get('/checkout/{id}', 'AmendmentController@checkout');
    Route::post('/payment/proceed/{id}', 'AmendmentController@proceed');
    Route::any('payment/callback/{id}', 'PaymentController@callback');
});

Route::prefix('pembatalan')->group(function () {
    Route::get('/', 'ApplicationTerminateController@index');
    Route::get('/list/data', 'ApplicationTerminateController@getData');
    Route::get('/application/detail/{application_ref_no}/edit', 'ApplicationTerminateController@edit');
    Route::post('/application/detail/{application_ref_no}/update', 'ApplicationTerminateController@update')->middleware('throttle:pembatalan');

    Route::post('/otp/request/{application_ref_no}', 'ApplicationTerminateController@requestOtp')->middleware('throttle:pembatalan');
    Route::post('/otp/verify/{application_ref_no}', 'ApplicationTerminateController@verifyOtp')->middleware('throttle:pembatalan');
});

Route::prefix('pembaharuan')->group(function () {
    Route::get('/', 'RenewController@index');
    Route::get('/list', 'RenewController@list');
    Route::get('/list/data', 'RenewController@getData');
    Route::get('/application/detail/{id}/edit', 'RenewController@edit');
    Route::post('/application/detail/{id}/update', 'RenewController@update');

    Route::get('/checkout/{id}', 'RenewController@checkout');
    Route::post('/payment/proceed/{id}', 'RenewController@proceed');
});

Route::prefix('lanjut-tempoh')->group(function () {
    Route::get('/', 'LanjutTempohController@index');
    Route::get('/list/data', 'LanjutTempohController@getData');
    Route::get('/application/detail/{id}/edit', 'LanjutTempohController@edit');
    Route::post('/application/detail/{id}/update', 'LanjutTempohController@update');
});

Route::prefix('permit/pembaharuan/')->group(function () {
    Route::get('/', 'RenewPermitController@index');
    Route::get('/list', 'RenewPermitController@list');
    Route::get('/list/data', 'RenewPermitController@getData');
    Route::get('/detail/{id}/edit', 'RenewPermitController@edit');
    Route::post('/detail/{id}/update', 'RenewPermitController@update');

    Route::get('/checkout/{id}', 'RenewPermitController@checkout');
    Route::post('/payment/proceed/{id}', 'RenewPermitController@proceed');
});

Route::prefix('permit/permohonan')->group(function () {
    Route::get('', 'PermitController@step0');
    Route::post('{id}/step0/store', 'PermitController@step0submit');
    Route::get('{id}/step1', 'PermitController@step1');
    Route::post('{id}/step1/store', 'PermitController@step1submit');
    Route::get('{id}/step2', 'PermitController@step2');
    Route::post('{id}/step2/store', 'PermitController@step2submit');
    Route::get('{id}/step3', 'PermitController@step3');
    Route::post('{id}/step3/store', 'PermitController@step3submit');
    Route::get('{id}/step4', 'PermitController@step4');
    Route::post('{id}/step4/store', 'PermitController@step4submit');
    Route::get('{id}/step5', 'PermitController@step5');
    Route::post('{id}/step5/store', 'PermitController@step5submit');
    Route::get('{id}/step6', 'PermitController@step6');
    Route::post('{id}/step6/store', 'PermitController@step6submit');
    Route::get('{id}/step7', 'PermitController@step7');
    Route::post('{id}/step7/store', 'PermitController@step7submit');
    Route::get('{id}/step8', 'PermitController@step8');
    Route::post('{id}/step8/store', 'PermitController@step8submit');
    Route::get('{id}/step9', 'PermitController@step9');
    Route::post('{id}/step9/store', 'PermitController@step9submit');

    Route::post('{id}/processIC', 'PermitController@processIC');
    Route::post('{id}/existingIC', 'PermitController@existingIC');
    Route::post('{id}/processSSM', 'PermitController@processSSM');
    Route::post('{id}/existingSSM', 'PermitController@existingSSM');

    // payment
    Route::get('/checkout/processing/{id}', 'PermitController@checkoutProcessing');
    Route::post('/payment/processing/proceed/{id}', 'PermitController@proceedProcessing');
    Route::get('/checkout/complete/{id}', 'PermitController@checkoutComplete');
    Route::post('/payment/complete/proceed/{id}', 'PermitController@proceedComplete');

    // Route::get('addDocument', 'PermitController@addDocument');
});
Route::get('permit/certificate/{id}', 'CertificateController@indexPermit');
Route::get('permit/receipt/{id}', 'PermitController@indexReceipt');
Route::get('permit/rejected/{id}', 'PermitController@rejectedMessage');

Route::get('/mpsbot', 'MPSBotController@index')->name('mpsbot.index');
Route::post('/mpsbot/ask', 'MPSBotController@ask')->name('mpsbot.ask');
Route::get('/mpsbot/analytics', 'MPSBotController@analytics')->name('mpsbot.analytics');

Route::get('semakan/esim', 'SemakanController@indexEsim');
Route::get('semakan/esim/process', 'SemakanController@esim');

// Route::get('semakan/cagaran', 'SemakanController@cagaran');

Route::get('semakan/lesen', 'SemakanController@indexLesen');
Route::post('semakan/lesen', 'SemakanController@lesen')->middleware('throttle:20,1');
Route::get('semakan/resit/{id}', 'SemakanController@receiptPayment');

Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::group(['middleware' => ['role:admin']], function () {
        Route::prefix('admin')->group(function () {
            Route::get('/', function () {
                return redirect('admin/home');
            });
            Route::get('home', 'AdminController@index');

            Route::get('application', 'AdminController@list');
            Route::get('application/data', 'AdminController@getData');
            Route::get('application/detail/{id}', 'AdminController@detail');

            Route::get('compliance', 'AdminController@indexCompliance');
            Route::get('compliance/list', 'AdminController@listAudited');
            Route::get('compliance/data', 'AdminController@getDataAudited');
            Route::get('compliance/report/{id1}/{id2}', 'OfficerController@report');

            Route::get('amendment', 'AdminController@indexAmendment');
            Route::get('amendment/list', 'AdminController@listAmendment');
            Route::get('amendment/data', 'AdminController@getDataAmendment');
            Route::get('amendment/detail/{id}', 'AdminController@detailAmendment');

            Route::get('permit', 'AdminController@indexPermit');
            Route::get('permit/list', 'AdminController@listPermit');
            Route::get('permit/data', 'AdminController@getDataPermit');
            Route::get('permit/detail/{id}', 'AdminController@detailPermit');
            Route::get('permit_type/data', 'AdminController@getDataPermitType');

            Route::get('renew', 'AdminController@indexRenew');
            Route::get('renew/list', 'AdminController@listRenew');
            Route::get('renew/data', 'AdminController@getDataRenew');

            Route::get('renew_permit', 'AdminController@indexRenewPermit');
            Route::get('renew_permit/list', 'AdminController@listRenewPermit');
            Route::get('renew_permit/data', 'AdminController@getDataRenewPermit');
        });
    });
    Route::group(['middleware' => ['role:officer']], function () {
        Route::prefix('officer')->group(function () {
            Route::get('/', function () {
                return redirect('officer/home');
            });
            Route::get('home', 'OfficerController@index');
            Route::get('new', 'OfficerController@new');
            Route::get('new/data', 'OfficerController@getDataNew');
            Route::get('scheduled', 'OfficerController@scheduled');
            Route::get('scheduled/data', 'OfficerController@getDataScheduled');
            Route::get('audited', 'OfficerController@audited');
            Route::get('audited/data', 'OfficerController@getDataAudited');
            Route::get('completed', 'OfficerController@completed');
            Route::get('completed/data', 'OfficerController@getDataCompleted');
            Route::get('pematuhan/create/{id}', 'OfficerController@create');
            Route::post('pematuhan/store/{id}', 'OfficerController@store');
            Route::get('pematuhan/edit/{id1}/{id2}', 'OfficerController@edit');
            Route::put('pematuhan/update/{id1}/{id2}', 'OfficerController@update');
            Route::get('pematuhan/report/{id1}/{id2}', 'OfficerController@report');
            Route::get('pematuhan/feedback/{id1}', 'OfficerController@feedback');

            Route::get('pematuhan/complete/{id1}/{id2}', 'OfficerController@complete');
            Route::post('pematuhan/cancel/{id1}/{id2}', 'OfficerController@cancel');

            Route::post('change_zone', 'OfficerController@changeZone');

            Route::get('kakilima', 'OfficerController@listKakiLima');
            Route::get('kakilima/data', 'OfficerController@getDataKakiLima');
            Route::get('kakilima/{id}/edit', 'OfficerController@editKakiLima');
            Route::post('kakilima/{id}/update', 'OfficerController@updateKakiLima');

            Route::get('keterangan', 'OfficerController@listKeterangan');
            Route::get('keterangan/data', 'OfficerController@getDataKeterangan');
            Route::get('keterangan/{id}/edit', 'OfficerController@editKeterangan');
            Route::post('keterangan/{id}/update', 'OfficerController@updateKeterangan');
        });
    });
    Route::group(['middleware' => ['role:officer1']], function () {
        Route::prefix('officer1')->group(function () {
            Route::get('/', function () {
                return redirect('officer1/home');
            });
            Route::get('home', 'Officer\PermitController@indexSuccess');
            // Route::get('/permit/success', 'Officer\PermitController@indexSuccess');
            Route::get('/permit/success/data', 'Officer\PermitController@getDataSuccess');
            Route::get('/permit/processing', 'Officer\PermitController@indexProcessing');
            Route::get('/permit/processing/data', 'Officer\PermitController@getDataProcessing');
            Route::get('/permit/detail/{id}', 'Officer\PermitController@detail');

            Route::get('/permit/edit/{id}', 'Officer\PermitController@edit');
            Route::post('/permit/approve/{id}', 'Officer\PermitController@approve');
            Route::post('/permit/reject/{id}', 'Officer\PermitController@reject');

            Route::get('/permit/rejected', 'Officer\PermitController@indexRejected');
            Route::get('/permit/rejected/data', 'Officer\PermitController@getDataRejected');

            Route::get('/permit/approved', 'Officer\PermitController@indexapproved');
            Route::get('/permit/approved/data', 'Officer\PermitController@getDataApproved');

            Route::post('change_zone', 'Officer\PermitController@changeZone');
        });
    });
    Route::group(['middleware' => ['role:kewangan']], function () {
        Route::prefix('kewangan')->group(function () {
            Route::get('/', function () {
                return redirect('kewangan/home');
            });
            Route::get('home', 'KewanganController@index');
            Route::get('bayaran/data', 'KewanganController@getData');
            Route::get('bayaran/excel', 'KewanganController@export');
            Route::get('bayaran/{id}', 'KewanganController@detail')->where('id', '[0-9]+');
            Route::post('bayaran/{id}/hantar', 'KewanganController@send')->where('id', '[0-9]+');
            Route::post('bayaran/{id}/manual/{step}', 'KewanganController@manual')->where(['id' => '[0-9]+', 'step' => 'jana|sahkan|batal']);
        });
    });
});

// Route::get('hafizi/index', 'HafiziController@index');
// Route::get('hafizi/sendPaymentLink', 'HafiziController@sendPaymentLink');
// Route::get('hafizi/sendComplianceFeedback', 'HafiziController@sendComplianceFeedback');

Auth::routes();
