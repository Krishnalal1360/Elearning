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
use App\Traits\ApiResponseTrait;
use App\Traits\CommonTrait;
use App\Services\DefaultServices;
use App\Library\ApiHelpers;
use App\Models\Student;
use App\Models\Studentdevicetoken;
use App\Models\Classtype;
use App\Models\Category;
use App\Models\Degreetype;
use App\Models\Tradetype;

class CategoryController extends Controller
{
    use ApiHelpers;
    public function categoryList(Request $request)
    {

        if (Auth::check()) {
            $success = [];
            //get category list 
            $category = Category::where('is_active', 1)->get();
            $success['list_of_category'] = $category;
            return $this->sendResponse($success, 'Get all category list ');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    public function classTypeList(Request $request)
    {

        if (Auth::check()) {
            $success = [];
            //get classtype list 
            $class_type = Classtype::get();
            $success['list_of_class'] = $class_type;
            return $this->sendResponse($success, 'Get all class list ');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    public function degreeTypeList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_type_id' => 'required',
            
        ]);

        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }

        if (Auth::check()) {
            $success = [];
            //get category list 
            $degree_type = Degreetype::where('class_type_id',$request->class_type_id)->get();
            if($degree_type){
                $success['list_of_degree'] = $degree_type;
                return $this->sendResponse($success, 'Get all dgree list ');
            }else{
                
                return $this->sendResponse($success, 'Get all category list ');
            }
           
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
    public function tradeTypeList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_type_id' => 'required',
            'degree_type_id'=>'required'
            
        ]);

        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }

        if (Auth::check()) {
            $success = [];
            //get category list 
            $trade_type = Tradetype::where('class_type_id',$request->class_type_id)->where('degree_type_id',$request->degree_type_id)->get();
            if($trade_type){
                $success['list_of_trade'] = $trade_type;
                return $this->sendResponse($success, 'Get all trade list ');
            }else{
                
                return $this->sendResponse($success, 'Get all trade list ');
            }
           
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 400);
        }
    }
}
