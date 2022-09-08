<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB, Hash, Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Image;
use Exception;
use App\Library\ApiHelpers;
use App\Models\Contact;
use Laravel\Passport\Token;
use App\Repositories\SmsRepository;

class ContactController extends Controller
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
        if (Auth::check())
        {
            $success = [];
            $contactData=[];
                $contacts=Contact::orderBy('id', 'DESC')->get();
                if($contacts)
                {
                    foreach($contacts as $contact => $con)
                    {
                        $contactData[$contact]['contact_id'] = $con->id?? '';
                        $contactData[$contact]['contact_name'] = $con->name?? '';
                        $contactData[$contact]['contact_slug'] = $con->slug?? '';
                        $contactData[$contact]['contact_slug'] = $con->value?? '';
                    }
                    $success['contact'] = $contactData;
                    return $this->onSuccess($success, 'Get contact list Successfully', 200);
                }else{
                    return $this->sendError('contact list not found', ['error' => 'contact list not found'], 400);
                }   
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}
