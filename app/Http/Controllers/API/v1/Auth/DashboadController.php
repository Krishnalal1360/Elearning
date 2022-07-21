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
            $data = [];
            $batch = Batch::where('is_active', 1)->where('validity_status', 1)->latest()->take(5)->get();
            $testSeriess = TestSeries::where('is_active', 1)->where('validity_status', 1)->latest()->take(5)->get();
            $banner = Banner::where('is_active', 1)->orderBy('banner_sequence','DESC')->get();
            if ($batch) {
                foreach ($batch as $btch => $bat) {
                    $data[$btch]['batch']['batch_id'] = $bat->id ?? '';
                    $data[$btch]['batch']['batch_name'] = $bat->batch_name ?? '';
                    $data[$btch]['batch']['batch_price'] = $bat->batch_price ?? '';
                    $data[$btch]['batch']['batch_discount_price'] = $bat->batch_discount_price ?? '';
                    $data[$btch]['batch']['batch_image'] = $bat->batch_image ?? '';
                    $data[$btch]['batch']['batch_picture_url'] = $bat->batch_picture?? '';
                }
            }
            if ($testSeriess) {
                foreach ($testSeriess as $testSeries => $test) {
                    $data[$testSeries]['testSeries']['testSeries_id'] = $test->id ?? '';
                    $data[$testSeries]['testSeries']['test_series_name'] = $test->test_series_name ?? '';
                    $data[$testSeries]['testSeries']['test_series_price'] = $test->test_series_price ?? '';
                    $data[$testSeries]['testSeries']['test_series_discount_price'] = $test->test_series_discount_price ?? '';
                    $data[$testSeries]['testSeries']['test_series_image'] = $test->test_series_image ?? '';
                    $data[$testSeries]['testSeries']['test_series_pic'] = $test->test_series_image ?? '';
                }
            }
            if ($banner) {
                foreach ($banner as $banners => $ban) {
                    $data[$banners]['banner']['banner_id'] = $ban->id;
                    $data[$banners]['banner']['banner_image'] = $ban->banner_image;
                    $data[$banners]['banner']['banner_sequence'] = $ban->banner_sequence;
                    $data[$banners]['banner']['is_active'] = $ban->is_active;
                    $data[$banners]['banner']['banner_picture'] = $ban->banner_image;
                    $data[$banners]['banner']['banner_picture_url'] = $ban->banner_picture;
                    
                }
            }

            $success = $data ?? '';

            return $this->onSuccess($success, 'Get dashboad list Successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}
