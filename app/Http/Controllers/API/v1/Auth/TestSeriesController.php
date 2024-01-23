<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB, Hash, Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tymon\JWTAuth\Exceptions\JWTException;
use Image;
use Exception;
use App\Library\ApiHelpers;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TestSeries;
use Laravel\Passport\Token;
use App\Models\TestSeriesSubject;
use App\Models\Test;
use App\Models\SitePaymentType;
class TestSeriesController extends Controller
{
    use ApiHelpers;
    protected $from_mail;
    protected $company_name;
    protected $smsRepository;

    public function __construct()
    {
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
    }
    /**
     * TestSeriesController test series list method.
     *
     */
    public function list()
    {
        if (Auth::check()) {
            $success = [];
            $testseries = [];
            if (Auth::user()->category_id) {
                if (Auth::user()->category_id == 1) {
                    $getcatName = Category::where('id', Auth::user()->category_id)->where('is_active', 1)->first();
                    //1=>paid, 0=>free batch paid
                    $test = TestSeries::where('is_active', 1)->where('validity_status', 1)->get();

                    foreach ($test as $tests => $bat) {
                        $testCount = Test::where('test_series_id', $bat->id)->count();
                        $testseries[$tests]['testseries_id'] = $bat->id ?? '';
                        $testseries[$tests]['test_series_name'] = $bat->test_series_name ?? '';
                        $testseries[$tests]['testseries_image_url'] = $bat->test_series_image_url ?? '';
                        $testseries[$tests]['test_series_description'] = $bat->test_series_description ?? '';
                        $testseries[$tests]['test_series_price'] = $bat->test_series_price ?? '';
                        $testseries[$tests]['test_series_discount_price'] = $bat->test_series_discount_price ?? '';
                        $testseries[$tests]['test_count'] = $testCount ?? '';
                        switch ($bat->paid_type) {
                            case 1:
                                $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                $testseries[$tests]['paid_type_name'] = 'paid' ?? '';
                                break;
                            case 0:
                                $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                $testseries[$tests]['paid_type_name'] = 'free' ?? '';
                                break;
                        }
                    }
                    $success['testserieses'] = $testseries;
                    $success['cat_name'] = $getcatName->name ?? '';
                    return $this->onSuccess($success, 'Get testseries list Successfully', 200);
                } else {
                    $getcatName = Category::where('id', Auth::user()->category_id)->where('is_active', 1)->first();
                    //1=>paid, 0=>free batch paid
                    $test = TestSeries::where('category_id', Auth::user()->category_id)->where('is_active', 1)->where('validity_status', 1)->get();
                    foreach ($test as $tests => $bat) {
                        $testCount = Test::where('test_series_id', $bat->id)->count();
                        $testseries[$tests]['testseries_id'] = $bat->id ?? '';
                        $testseries[$tests]['test_series_name'] = $bat->test_series_name ?? '';
                        $testseries[$tests]['testseries_image_url'] = $bat->test_series_image_url ?? '';
                        $testseries[$tests]['test_series_description'] = $bat->test_series_description ?? '';
                        $testseries[$tests]['test_series_price'] = $bat->test_series_price ?? '';
                        $testseries[$tests]['test_series_discount_price'] = $bat->test_series_discount_price ?? '';
                        $testseries[$tests]['test_count'] = $testCount ?? '';
                        switch ($bat->paid_type) {
                            case 1:
                                $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                $testseries[$tests]['paid_type_name'] = 'paid' ?? '';
                                break;
                            case 0:
                                $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                $testseries[$tests]['paid_type_name'] = 'free' ?? '';
                                break;
                        }
                    }
                    $success['testserieses'] = $testseries;
                    $success['cat_name'] = $getcatName->name ?? '';
                    return $this->onSuccess($success, 'Get testseries list Successfully', 200);
                }
            } else {
                $test = Transaction::with('getStudentApi' , 'getTestSeriesApi')
                ->where('student_id', Auth::user()->id)
                ->where('product_type',2)
                ->get();
                foreach ($test as $tests => $bat) {
                    $testCount = Test::where('test_series_id', $bat->id)->count();
                    $testseries[$tests]['testseries_id'] = $bat->id ?? '';
                    $testseries[$tests]['test_series_name'] = $bat->test_series_name ?? '';
                    $testseries[$tests]['testseries_image_url'] = $bat->test_series_image_url ?? '';
                    $testseries[$tests]['test_series_description'] = $bat->test_series_description ?? '';
                    $testseries[$tests]['test_series_price'] = $bat->test_series_price ?? '';
                    $testseries[$tests]['test_series_discount_price'] = $bat->test_series_discount_price ?? '';
                    $testseries[$tests]['test_count'] = $testCount ?? '';
                    switch ($bat->paid_type) {
                        case 1:
                            $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                            $testseries[$tests]['paid_type_name'] = 'paid' ?? '';
                            break;
                        case 0:
                            $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                            $testseries[$tests]['paid_type_name'] = 'free' ?? '';
                            break;
                    }
                }
                $success['testserieses'] = $testseries;
                $success['cat_name'] = $getcatName->name ?? '';
                return $this->onSuccess($success, 'Get testseries list Successfully', 200);
                //return $this->sendError('add category in your profile', ['error' => 'add category in your profile'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * TestSeriesController search series method.
     *
     */
    public function searchTestSeries(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'search_key' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }

        if (Auth::check()) {
            $success = [];
            $testseries = [];
            if (Auth::user()->category_id) {
                if (Auth::user()->category_id == 1) {
                    //1=>paid, 0=>free batch paid
                    $test = TestSeries::where('is_active', 1)->where('validity_status', 1)->where('test_series_name', 'LIKE', '%' . $request->search_key . '%')->get();
                    if ($test) {
                        foreach ($test as $tests => $bat) {
                            $testseries[$tests]['testseries_id'] = $bat->id ?? '';
                            $testseries[$tests]['test_series_name'] = $bat->test_series_name ?? '';
                            $testseries[$tests]['testseries_image_url'] = $bat->test_series_image_url ?? '';
                            $testseries[$tests]['test_series_description'] = $bat->test_series_description ?? '';
                            $testseries[$tests]['test_series_price'] = $bat->test_series_price ?? '';
                            $testseries[$tests]['test_series_discount_price'] = $bat->test_series_discount_price ?? '';
                            $testseries[$tests]['test_series_cat_name'] = Category::where('id', $bat->category_id)->where('is_active', 1)->first()->name ?? '';

                            switch ($bat->paid_type) {
                                case 1:
                                    $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                    $testseries[$tests]['paid_type_name'] = 'paid' ?? '';
                                    break;
                                case 0:
                                    $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                    $testseries[$tests]['paid_type_name'] = 'free' ?? '';
                                    break;
                            }
                        }
                        $success['testserieses'] = $testseries;
                        return $this->onSuccess($success, 'Get testseries search Successfully', 200);
                    } else {
                        return $this->sendError('not found', ['error' => 'not found'], 400);
                    }
                } else {
                    $test = TestSeries::where('category_id', Auth::user()->category_id)->where('is_active', 1)->where('validity_status', 1)->where('test_series_name', 'LIKE', '%' . $request->search_key . '%')->get();
                    if ($test) {
                        foreach ($test as $tests => $bat) {
                            $testseries[$tests]['testseries_id'] = $bat->id ?? '';
                            $testseries[$tests]['test_series_name'] = $bat->test_series_name ?? '';
                            $testseries[$tests]['testseries_image_url'] = $bat->test_series_image_url ?? '';
                            $testseries[$tests]['test_series_description'] = $bat->test_series_description ?? '';
                            $testseries[$tests]['test_series_price'] = $bat->test_series_price ?? '';
                            $testseries[$tests]['test_series_discount_price'] = $bat->test_series_discount_price ?? '';
                            $testseries[$tests]['test_series_cat_name'] = Category::where('id', $bat->category_id)->where('is_active', 1)->first()->name ?? '';

                            switch ($bat->paid_type) {
                                case 1:
                                    $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                    $testseries[$tests]['paid_type_name'] = 'paid' ?? '';
                                    break;
                                case 0:
                                    $testseries[$tests]['paid_type'] = $bat->paid_type ?? '';
                                    $testseries[$tests]['paid_type_name'] = 'free' ?? '';
                                    break;
                            }
                        }
                        $success['testserieses'] = $testseries;
                        return $this->onSuccess($success, 'Get testseries search Successfully', 200);
                    } else {
                        return $this->sendError('not found', ['error' => 'not found'], 400);
                    }
                }
            } else {
                return $this->sendError('add category in your profile', ['error' => 'add category in your profile'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * TestSeriesController details series method.
     *
     */
    // public function details(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'test_series_id' => 'required',

    //     ]);
    //     if ($validator->fails()) {
    //         return $this->sendError("Validation required", $validator->errors(), 400);
    //     }
    //     if (Auth::check()) {
    //         if (Auth::user()->category_id == 1) {
    //             $success = [];
    //             $studentTrans = [];
    //             $testSuject = [];
    //             $testDetails = TestSeries::where('id', $request->test_series_id)->where('is_active', 1)->where('validity_status', 1)->first();
    //             $getcatName = $testDetails->getCategoryApi()->select('name', 'id')->first();
    //             $getSubjectId = $testDetails->getTestSeriesSubject()->get();
    //             foreach ($getSubjectId as $subject => $val) {
    //                 $testSuject[$subject]['subject_id'] = $val->all_subject_id ?? '';
    //                 $testSuject[$subject]['subject_name'] = $val->all_subject_name ?? '';
    //                 $testSuject[$subject]['subject_test_count'] = $val->getTest()->count() ?? '';
    //             }
    //             $freesubScription = Transaction::where('student_id', Auth::user()->id)->where('test_series_id', $request->test_series_id)->where('category_id', $testDetails->cat_id)->where('paid_type', 0)->orderby('id', 'DESC')->first();
    //             dd()
    //             $paidSubScription = Transaction::where('student_id', Auth::user()->id)->where('test_series_id', $request->test_series_id)->where('category_id', $testDetails->cat_id)->where('paid_type', 1)->orderby('id', 'DESC')->first();
    //             if ($testDetails) {
    //                 if ($testDetails->paid_type == 1) {
    //                     $studentTrans['paid_type_status'] = 'paid';
    //                     if ($paidSubScription) {
    //                         $studentTrans['subscribe_status'] = true;
    //                         $studentTrans['expiry_date'] = date('d-M-y', strtotime($paidSubScription->expiry_date));
    //                     } else {
    //                         $studentTrans['subscribe_status'] = false;
    //                     }
    //                 } else {
    //                     $studentTrans['paid_type_status'] = 'free';
    //                     if ($freesubScription) {
    //                         $studentTrans['subscribe_status'] = true;
    //                     } else {
    //                         $studentTrans['subscribe_status'] = false;
    //                         $studentTrans['expiry_date'] = '';
    //                     }
    //                 }
    //             }

    //             $success['test'] = $testDetails ?? '';
    //             $success['test']['test_series_image_url'] = $testDetails->test_series_image_url ?? '';
    //             $success['cat_name'] = $getcatName ?? '';
    //             $success['subcription_details'] = $studentTrans ?? '';
    //             $success['subject'] = $testSuject ?? '';
    //             return $this->onSuccess($success, 'Get test series details Successfully', 200);
    //         } else {
    //             $success = [];
    //             $studentTrans = [];
    //             $testSuject = [];
    //             $testDetails = TestSeries::where('id', $request->test_series_id)->where('category_id', Auth::user()->category_id)->where('is_active', 1)->where('validity_status', 1)->first();
    //             $getcatName = $testDetails->getCategoryApi()->select('name', 'id')->first();
    //             $getSubjectId = $testDetails->getTestSeriesSubject()->get();
    //             foreach ($getSubjectId as $subject => $val) {
    //                 $testSuject[$subject]['subject_id'] = $val->all_subject_id ?? '';
    //                 $testSuject[$subject]['subject_name'] = $val->all_subject_name ?? '';
    //                 $testSuject[$subject]['subject_test_count'] = $val->getTest()->count() ?? '';
    //             }
    //             $freesubScription = Transaction::where('student_id', Auth::user()->id)->where('test_series_id', $request->test_series_id)->where('category_id', $testDetails->cat_id)->where('paid_type', 0)->orderby('id', 'DESC')->first();
    //             $paidSubScription = Transaction::where('student_id', Auth::user()->id)->where('test_series_id', $request->test_series_id)->where('category_id', $testDetails->cat_id)->where('paid_type', 1)->orderby('id', 'DESC')->first();
    //             if ($testDetails) {
    //                 if ($testDetails->paid_type == 1) {
    //                     $studentTrans['paid_type_status'] = 'paid';
    //                     if ($paidSubScription) {
    //                         $studentTrans['subscribe_status'] = true;
    //                         $studentTrans['expiry_date'] = date('d-M-y', strtotime($paidSubScription->expiry_date));
    //                     } else {
    //                         $studentTrans['subscribe_status'] = false;
    //                     }
    //                 } else {
    //                     $studentTrans['paid_type_status'] = 'free';
    //                     if ($freesubScription) {
    //                         $studentTrans['subscribe_status'] = true;
    //                     } else {
    //                         $studentTrans['subscribe_status'] = false;
    //                         $studentTrans['expiry_date'] = '';
    //                     }
    //                 }
    //             }

    //             $success['test'] = $testDetails ?? '';
    //             $success['test']['test_series_image_url'] = $testDetails->test_series_image_url ?? '';
    //             $success['cat_name'] = $getcatName ?? '';
    //             $success['subcription_details'] = $studentTrans ?? '';
    //             $success['subject'] = $testSuject ?? '';
    //             return $this->onSuccess($success, 'Get test series details Successfully', 200);
    //         }
    //     } else {
    //         return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
    //     }
    // }
    public function details(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_series_id' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $studentTrans = [];
            $testSuject = [];
            $testDetails = TestSeries::where('id', $request->test_series_id)->where('is_active', 1)->where('validity_status', 1)->first();
            $getcatName = $testDetails->getCategoryApi()->select('name', 'id')->first();
            $getSubjectId = $testDetails->getTestSeriesSubject()->get();
            foreach ($getSubjectId as $subject => $val) {
                $testSuject[$subject]['subject_id'] = $val->all_subject_id ?? '';
                $testSuject[$subject]['subject_name'] = $val->all_subject_name ?? '';
                $testSuject[$subject]['subject_test_count'] = $val->getTest()->count() ?? '';
            }
            $checkSubcription = Transaction::where('student_id', Auth::user()->id)->where('test_series_id', $request->test_series_id)->orderby('id', 'DESC')->first();
            //transaction_batch_buy_status = 0->batch not subscribe 
            //1->subcribe //batch type paid = 1
            //2->subcribe //batch type paid = 0
            if ($testDetails) {
                if ($checkSubcription) {
                    $typename = SitePaymentType::where('id', $checkSubcription->subscription_mode)->first();
                   // dd($typename);
                    if ($checkSubcription->paid_type == 1) {
                        $studentTrans['transaction_test_buy_status'] = 1;
                        $studentTrans['trans_test_type'] = 'paid';
                        $studentTrans['expiry_date'] = date('d-M-y', strtotime($checkSubcription->expiry_date)) ?? '';
                        if ($checkSubcription->subscription_type == 1) {
                            $studentTrans['subscription_type_id'] = 1;
                            $studentTrans['subscription_type'] = 'monthly';
                        }
                        if ($checkSubcription->subscription_type == 2) {
                            $studentTrans['subscription_type_id'] = 2;
                            $studentTrans['subscription_type'] = 'half_yearly';
                        }
                        if ($checkSubcription->subscription_type == 3) {
                            $studentTrans['subscription_type_id'] = 3;
                            $studentTrans['subscription_type'] = 'yearly';
                        }
                        $studentTrans['subscription_mode'] = $typename->name??'';
                        $studentTrans['subscription_mode_id'] = $typename->id??'';
                        if ($checkSubcription->is_validity == 1) {
                            $studentTrans['test_expiry_status'] = 'active';
                        } else {
                            $studentTrans['test_expiry_status'] = 'inactive';
                        }
                    } else {
                        //dd('h');
                        $studentTrans['transaction_test_buy_status'] = 2;
                        $studentTrans['trans_test_type'] = 'free';
                        $studentTrans['expiry_date'] = '';
                        $studentTrans['test_expiry_status'] = '';
                        $studentTrans['subscription_type_id'] = null;
                        $studentTrans['subscription_type'] = '';
                        $studentTrans['subscription_mode'] = '';
                        $studentTrans['subscription_mode_id'] = null;
                    }
                } else {
                    //dd('hfsdf');
                    if ($testDetails->paid_type == 1) {
                        $studentTrans['trans_test_type'] = 'paid';
                    } else {
                        $studentTrans['trans_test_type'] = 'free';
                    }
                    $studentTrans['transaction_test_buy_status'] = 0;
                    $studentTrans['expiry_date'] = '';
                    $studentTrans['test_expiry_status'] = '';
                    $studentTrans['subscription_type_id'] = null;
                    $studentTrans['subscription_type'] = '';
                    $studentTrans['subscription_mode'] = '';
                    $studentTrans['subscription_mode_id'] = null;
                }
                $success['test'] = $testDetails ?? '';
                $success['test']['test_series_image_url'] = $testDetails->test_series_image_url ?? '';
                $success['subject'] = $testSuject ?? '';
                $success['cat_name'] = $getcatName ?? '';
                $success['subcription_details'] = $studentTrans ?? '';
                return $this->onSuccess($success, 'Get test details Successfully', 200);
            } else {
                return $this->sendError('test details not found.', ['error' => 'test details not found'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * TestSeriesController subcribe testseries list method.
     *
     */
    public function subcribeTestSeries(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_type' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $testSeries = [];
            if (Auth::user()->category_id) {
                $getcatName = Category::where('id', Auth::user()->category_id)->where('is_active', 1)->first();
                //1=>paid, 0=>free batch paid
                switch ($request->test_type) {
                    case 1:
                        $tests = Transaction::where('student_id', Auth::user()->id)->where('paid_type', 1)->where('product_type', 2)->where('is_validity', 1)->orderBy('id', 'DESC')->groupBy('test_series_id')
                            ->with(['getTestSeriesApi' => function ($query) {
                                $query->select('test_series.*');
                            }])->get();
                        // $tests =TestSeries::where('test_series.id',$request->test_id)->where('test_series.is_active',1)->where('test_series.validity_status',1)
                        //     ->join('transactions', 'transactions.test_series_id', '=', 'test_series.id')
                        //     ->where('transactions.is_validity',1)
                        //     ->where('transactions.paid_type',1)
                        //     ->get();
                        break;
                    case 0:
                        $tests = Transaction::where('student_id', Auth::user()->id)->where('paid_type', 0)->where('product_type', 2)->where('is_validity', 1)->orderBy('id', 'DESC')->groupBy('test_series_id')
                            ->with(['getTestSeriesApi' => function ($query) {
                                $query->select('test_series.*');
                            }])->get();
                        // $tests =TestSeries::where('test_series.id',$request->test_id)->where('test_series.is_active',1)->where('test_series.validity_status',1)
                        //     ->join('transactions', 'transactions.test_series_id', '=', 'test_series.id')
                        //     ->where('transactions.is_validity',1)
                        //     ->where('transactions.paid_type',0)
                        //     ->get();
                        break;
                    case 2:
                        $tests = Transaction::where('student_id', Auth::user()->id)->where('product_type', 2)->where('is_validity', 1)->orderBy('id', 'DESC')->groupBy('test_series_id')
                            ->with(['getTestSeriesApi' => function ($query) {
                                $query->select('test_series.*');
                            }])->get();
                        // $tests =TestSeries::where('test_series.id',$request->test_id)->where('test_series.is_active',1)->where('test_series.validity_status',1)
                        // ->join('transactions', 'transactions.test_series_id', '=', 'test_series.id')
                        // ->where('transactions.is_validity',1)
                        // ->get();
                        break;
                }
                if ($tests->count() > 0) {
                foreach ($tests as $test => $bat) {
                    $testSeries[$test]['test_id'] = $bat->getTestSeriesApi->id ?? 0;
                    $testSeries[$test]['testseries_name'] = $bat->getTestSeriesApi->test_series_name ?? '';
                    $testSeries[$test]['testseries_desc'] = $bat->getTestSeriesApi->test_series_description ?? '';
                    $testSeries[$test]['testseries_image_url'] = $bat->getTestSeriesApi->test_series_image_url ?? '';
                    $testSeries[$test]['testseries_price'] = $bat->getTestSeriesApi->test_series_price ?? '';
                    $testSeries[$test]['testseries_discount_price'] = $bat->getTestSeriesApi->test_series_discount_price ?? '';
                    if ($bat->paid_type == 1) {

                        $testSeries[$test]['paid_type'] = $bat->paid_type ?? '';
                        $testSeries[$test]['paid_type_name'] = 'paid' ?? '';
                        $testSeries[$test]['paid_date'] = $bat->paid_date ?? '';
                        $testSeries[$test]['expiry_date'] = date('d-M-y', strtotime($bat->expiry_date)) ?? '';
                        if ($bat->subscription_type == 1) {
                            $testSeries[$test]['subscription_type_id'] = 1;
                            $testSeries[$test]['subscription_type'] = 'monthly';
                        }
                        if ($bat->subscription_type == 2) {
                            $testSeries[$test]['subscription_type_id'] = 2;
                            $testSeries[$test]['subscription_type'] = 'half_yearly';
                        }
                        if ($bat->subscription_type == 3) {
                            $testSeries[$test]['subscription_type_id'] = 3;
                            $testSeries[$test]['subscription_type'] = 'yearly';
                        }
                        if ($bat->is_validity == 1) {
                            $testSeries[$test]['testseries_expiry_status'] = 'active';
                        } else {
                            $testSeries[$test]['testseries_expiry_status'] = 'inactive';
                        }
                    } else {
                        $testSeries[$test]['paid_type'] = $bat->paid_type ?? '';
                        $testSeries[$test]['paid_type_name'] = 'free' ?? '';
                        $testSeries[$test]['paid_date'] = date('d-m-Y', strtotime($bat->paid_date))  ?? '';
                        $testSeries[$test]['expiry_date'] = '';
                        $testSeries[$test]['testseries_expiry_status'] = '';
                        $testSeries[$test]['subscription_type_id'] = '';
                        $testSeries[$test]['subscription_type'] = '';
                    }
                }
                $success['subscribe_test_series'] = $testSeries;
                $success['cat_name'] = $getcatName->name ?? '';
                return $this->onSuccess($success, 'Get subscribe test list Successfully', 200);
            }else{
                return $this->sendError('subscribe test list not found', ['error' => 'subscribe test list not found'], 400);
            }
                
            } else {
                return $this->sendError('add category in your profile', ['error' => 'add category in your profile'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}
