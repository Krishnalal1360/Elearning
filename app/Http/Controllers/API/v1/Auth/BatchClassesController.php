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
use App\Models\Classs;
use App\Models\Batch;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;

class BatchClassesController extends Controller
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
     * BatchClassesController class list method.
     *
     */
    public function list(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'batch_id' => 'required',

        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        if (Auth::check()) {
            $success = [];

            $batch = Batch::findOrFail($request->batch_id);
            $classes = $batch->getClasses()->get();
            $subject = $batch->$success['classes'] = $classes;
            $success['batch_name'] = $batch->batch_name;
            $success['subject_name'] = $batch->batch_name;
            return $this->onSuccess($success, 'Get class list Successfully', 200);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}
