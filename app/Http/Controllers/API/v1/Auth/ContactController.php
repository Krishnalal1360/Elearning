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
use App\Models\HelpCenter;

class ContactController extends Controller
{
    use ApiHelpers;
    protected $from_mail;
    protected $company_name;
    protected $smsRepository;
    protected $to_mail;

    public function __construct(SmsRepository $smsRepository)
    {
        $this->from_mail =  config()->get('services.sitesettings.from_mail');
        $this->company_name =  config()->get('services.sitesettings.company_name');
        $this->to_mail =  config()->get('services.tohelpcenter.to_mail');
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
    public function helpCenterSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required|digits:10',
            'message' => 'required',
        ]);
        if ($validator->fails()) {

            return $this->sendError('Error validation', $validator->errors(), 400);
        }
        if (Auth::check())
        {
            $success = [];
            $helpData=[];
                $helpData=[
                    'name' => $request->name,
                    'email' => $request->email,
                    'mobile' => $request->mobile,
                    'message' => $request->message,
                    'to_email' =>$this->to_mail,
                    'from_email' => $this->from_mail,
                ];
                $helpCreate = HelpCenter::create($helpData);
                if($helpCreate){
                    // try {
                    //     $view_name = 'emails.helpcentermail';
                    //     $to_email = $this->to_mail;
                    //     $to_name  = $helpCreate->name;
                    //     $subject = 'Help Center Mail';
                    //     $mail_data = array(
                    //         'message'        => $helpCreate->message,
                    //     );
                    //     $this->smsRepository->sendEmail($to_email, $to_name, $subject, $mail_data, $view_name);
                    //     HelpCenter::where('id',$helpCreate->id)->update([
                    //         'mail_send_status'=>1,
                    //     ]);
                    // } catch (\Exception $e) {
                    // }
                    $success['help_center'] = $helpCreate;
                    return $this->onSuccess($success, 'Help Center Create Successfully', 200);
                }else{
                    return $this->sendError('Help Center Not Create Successfully', ['error' => 'Help Center Not Create Successfully'], 400);
                }         
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }
}
