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
use App\Models\Category;
use App\Models\Batch;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;

class BatchController extends Controller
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
     * BatchController batch list method.
     *
     */
    public function list()
    {
        if (Auth::check()) {
            $success = [];
            if (Auth::user()->category_id) {
                $getcatName = Category::findOrFail(Auth::user()->category_id);
                $batch = $getcatName->getBatchApi()->get();
                $success['batches'] = $batch?? '';
                $success['cat_name'] = $getcatName->name?? '';
                return $this->onSuccess($success, 'Get batch list Successfully', 200);
            } else {
                return $this->sendError('add category in your profile', ['error' => 'add category in your profile'], 400);
            }
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
    /**
     * BatchController batch details method.
     *
     */
    public function details(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'batch_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];
            $studentData = [];
            $batchDetails = Batch::findOrFail($request->batch_id);
            $getcatName = $batchDetails->getCategoryApi()->select('name','id')->first();
            $subjects = $batchDetails->getSubjectApi()->select('subject_name','id')->get();
            foreach($subjects as $subject => $val){
               $studentData[$subject]['subject_name']= $val->id?? '';
               $studentData[$subject]['subject_name']= $val->subject_name?? '';
               $studentData[$subject]['subject_class_count']=$val->getClassApi()->count()?? '';
            }

            $success['batch'] = $batchDetails?? '';
            $success['subject'] = $studentData?? '';
            
            $success['cat_name'] = $getcatName;
            return $this->onSuccess($success, 'Get batch details Successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}
