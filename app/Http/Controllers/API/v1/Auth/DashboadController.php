<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB, Hash, Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Tymon\JWTAuth\Exceptions\JWTException;
use Image;
use Exception;
use App\Library\ApiHelpers;
use App\Models\Batch;
use App\Models\Banner;
use App\Models\TestSeries;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;

class DashboadController extends Controller
{
    use ApiHelpers;
    protected $from_mail;
    protected $company_name;
    protected $smsRepository;

    public function __construct(SmsRepository $smsRepository)
    {
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
        $this->smsRepository = $smsRepository;
    }
    /**
     * SubjectClassController class list method.
     *
     */
    public function dashboad(Request $request)
    {
        if (Auth::check()) {
            $success = [];
            $dataBatch = [];
            $dataBanner = [];
            $datatestseries = [];
            if(Auth::user()->category_id)
            {
                if(Auth::user()->category_id == 1){
                    $batch = Batch::where('is_active', 1)->where('validity_status', 1)->latest()->take(5)->get();
                    $testSeriess = TestSeries::where('is_active', 1)->where('validity_status', 1)->latest()->take(5)->get();
                    $banner = Banner::where('is_active', 1)->orderBy('banner_sequence','DESC')->get();
                    if ($batch) {
                        foreach ($batch as $btch => $bat) {
                            $dataBatch[$btch]['batch_id'] = $bat->id ?? '';
                            $dataBatch[$btch]['batch_name'] = $bat->batch_name ?? '';
                            $dataBatch[$btch]['batch_price'] = $bat->batch_price ?? '';
                            $dataBatch[$btch]['batch_discount_price'] = $bat->batch_discount_price ?? '';
                            $dataBatch[$btch]['batch_image'] = $bat->batch_image ?? '';
                            $dataBatch[$btch]['batch_picture_url'] = $bat->batch_picture?? '';
                            switch ($bat->paid_type){
                                case 1:
                                    $dataBatch[$btch]['paid_type'] =$bat->paid_type?? '';
                                    $dataBatch[$btch]['paid_type_name'] = 'paid'?? '';
                                    $dataBatch[$btch]['paid_date'] = $bat->paid_date?? '';
                                    $dataBatch[$btch]['expiry_date'] = $bat->expiry_date?? '';
                                  break;
                                case 0:
                                    $dataBatch[$btch]['paid_type'] =$bat->paid_type?? '';
                                    $dataBatch[$btch]['paid_type_name'] = 'free'?? '';
                                    $dataBatch[$btch]['paid_date'] = $bat->paid_date?? '';
                                    $dataBatch[$btch]['expiry_date'] ='';
                                  break;
                            }
                        }
                    }
                    if ($testSeriess) { 
                        foreach ($testSeriess as $testSeries => $test) {
                            $datatestseries[$testSeries]['testSeries_id'] = $test->id ?? '';
                            $datatestseries[$testSeries]['test_series_name'] = $test->test_series_name ?? '';
                            $datatestseries[$testSeries]['test_series_price'] = $test->test_series_price ?? '';
                            $datatestseries[$testSeries]['test_series_discount_price'] = $test->test_series_discount_price ?? '';
                            $datatestseries[$testSeries]['test_series_image'] = $test->test_series_image_url ?? '';
                            $datatestseries[$testSeries]['test_series_pic'] = $test->test_series_image ?? '';
                            switch ($test->paid_type){
                                case 1:
                                    $datatestseries[$testSeries]['paid_type'] =$test->paid_type?? '';
                                    $datatestseries[$testSeries]['paid_type_name'] = 'paid'?? '';
                                    $datatestseries[$testSeries]['paid_date'] = $test->paid_date?? '';
                                    $datatestseries[$testSeries]['expiry_date'] = $test->expiry_date?? '';
                                  break;
                                case 0:
                                    $datatestseries[$testSeries]['paid_type'] =$test->paid_type?? '';
                                    $datatestseries[$testSeries]['paid_type_name'] = 'free'?? '';
                                    $datatestseries[$testSeries]['paid_date'] = $test->paid_date?? '';
                                    $datatestseries[$testSeries]['expiry_date'] ='';
                                  break;
                            }
                        }
                    }
                   
                    $success['batch'] = $dataBatch ?? '';
                    $success['testSeries'] = $datatestseries ?? '';
                    return $this->onSuccess($success, 'Get dashboad list all category Successfully', 200);
                }else{
                    $batch = Batch::where('is_active', 1)->where('validity_status', 1)->where('cat_id',Auth::user()->category_id)->latest()->take(5)->get();
                    $testSeriess = TestSeries::where('is_active', 1)->where('validity_status', 1)->where('category_id',Auth::user()->category_id)->latest()->take(5)->get();
                    $banner = Banner::where('is_active', 1)->orderBy('banner_sequence','DESC')->get();
                    if ($batch) {
                        foreach ($batch as $btch => $bat) {
                            $dataBatch[$btch]['batch_id'] = $bat->id ?? '';
                            $dataBatch[$btch]['batch_name'] = $bat->batch_name ?? '';
                            $dataBatch[$btch]['batch_price'] = $bat->batch_price ?? '';
                            $dataBatch[$btch]['batch_discount_price'] = $bat->batch_discount_price ?? '';
                            $dataBatch[$btch]['batch_image'] = $bat->batch_image ?? '';
                            $dataBatch[$btch]['batch_picture_url'] = $bat->batch_picture?? '';
                            switch ($bat->paid_type){
                                case 1:
                                    $dataBatch[$btch]['paid_type'] =$bat->paid_type?? '';
                                    $dataBatch[$btch]['paid_type_name'] = 'paid'?? '';
                                    $dataBatch[$btch]['paid_date'] = $bat->paid_date?? '';
                                    $dataBatch[$btch]['expiry_date'] = $bat->expiry_date?? '';
                                  break;
                                case 0:
                                    $dataBatch[$btch]['paid_type'] =$bat->paid_type?? '';
                                    $dataBatch[$btch]['paid_type_name'] = 'free'?? '';
                                    $dataBatch[$btch]['paid_date'] = $bat->paid_date?? '';
                                    $dataBatch[$btch]['expiry_date'] ='';
                                  break;
                            }
                        }
                    }
                    if ($testSeriess) {
                        foreach ($testSeriess as $testSeries => $test) {
                            $datatestseries[$testSeries]['testSeries_id'] = $test->id ?? '';
                            $datatestseries[$testSeries]['test_series_name'] = $test->test_series_name ?? '';
                            $datatestseries[$testSeries]['test_series_price'] = $test->test_series_price ?? '';
                            $datatestseries[$testSeries]['test_series_discount_price'] = $test->test_series_discount_price ?? '';
                            $datatestseries[$testSeries]['test_series_image'] = $test->test_series_image_url ?? '';
                            $datatestseries[$testSeries]['test_series_pic'] = $test->test_series_image ?? '';
                            switch ($test->paid_type){
                                case 1:
                                    $datatestseries[$testSeries]['paid_type'] =$test->paid_type?? '';
                                    $datatestseries[$testSeries]['paid_type_name'] = 'paid'?? '';
                                    $datatestseries[$testSeries]['paid_date'] = $test->paid_date?? '';
                                    $datatestseries[$testSeries]['expiry_date'] = $test->expiry_date?? '';
                                  break;
                                case 0:
                                    $datatestseries[$testSeries]['paid_type'] =$test->paid_type?? '';
                                    $datatestseries[$testSeries]['paid_type_name'] = 'free'?? '';
                                    $datatestseries[$testSeries]['paid_date'] = $test->paid_date?? '';
                                    $datatestseries[$testSeries]['expiry_date'] ='';
                                  break;
                            }
                        }
                    }
                    // if ($banner) {
                    //     foreach ($banner as $banners => $ban) {
                    //         $dataBanner[$banners]['banner_id'] = $ban->id;
                    //         $dataBanner[$banners]['banner_image'] = $ban->banner_image;
                    //         $dataBanner[$banners]['banner_sequence'] = $ban->banner_sequence;
                    //         $dataBanner[$banners]['is_active'] = $ban->is_active;
                    //         $dataBanner[$banners]['banner_picture'] = $ban->banner_image;
                    //         $dataBanner[$banners]['banner_picture_url'] = $ban->banner_picture;
                            
                    //     }
                    // }
        
                    $success['batch'] = $dataBatch ?? '';
                    $success['testSeries'] = $datatestseries ?? '';
                   // $success['banner'] = $dataBanner ?? '';
        
                    return $this->onSuccess($success, 'Get dashboad list by category Successfully', 200);
                }
             
            }else{
                return $this->sendError('cat not found.', ['error' => 'cat not found'], 400);
            }
            
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}
