<?php

namespace App\Http\Controllers\API\v1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB, Hash, Mail;
use Illuminate\Support\Facades\Password;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Image;
use Exception;
use App\Traits\ApiResponseTrait;
use App\Traits\CommonTrait;
use App\Services\DefaultServices;
use App\Library\ApiHelpers;
use App\Models\Student;
use App\Models\StudentDeviceToken;
use App\Models\ClassType;
use App\Models\Category;
use App\Models\DegreeType;
use App\Models\TradeType;

class CategoryController extends Controller
{
    use ApiHelpers;
    /**
     * CategoryController category list method.
     *
     */
    public function categoryList(Request $request)
    {
        $success = [];
        //get category list 
        $category = Category::where('is_active', 1)->get();
        if ($category) {
            $success['list_of_category'] = $category?? '';
            return $this->onSuccess($success, 'Get all category list',200);
        } else {
            return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
        }
    }
    /**
     * CategoryController class type list method.
     *
     */
    public function classTypeList(Request $request)
    {
        $success = [];
        //get classtype list 
        $class_type = ClassType::get();
        if ($class_type) {
            $success['list_of_class'] = $class_type?? '';
            return $this->onSuccess($success, 'Get all class list',200);
        } else {
            return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
        }
    }
    /**
     * CategoryController degree type list method.
     *
     */
    public function degreeTypeList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_type_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];
        //get category list 
        $degree_type = DegreeType::where('class_type_id', $request->class_type_id)->get();
        if ($degree_type) {
            $success['list_of_degree'] = $degree_type?? '';
            return $this->onSuccess($success, 'Get all degree list ',200);
        } else {
            return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
        }
    }
    /**
     * CategoryController traade type list method.
     *
     */
    public function tradeTypeList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_type_id' => 'required',
            'degree_type_id' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->sendError("Validation required", $validator->errors(), 400);
        }
        $success = [];
        //get category list 
        $trade_type = TradeType::where('class_type_id', $request->class_type_id)->where('degree_type_id', $request->degree_type_id)->get();
        if ($trade_type) {
            $success['list_of_trade'] = $trade_type?? '';
            return $this->onSuccess($success, 'Get all trade list ',200);
        } else {
            return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
        }
    }
}
