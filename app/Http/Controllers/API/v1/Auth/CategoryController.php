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
use App\Models\Banner;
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
        $data=[];
        //get category list 
        $category = Category::where('is_active', 1)->get();
        // $banner = Banner::where('is_active',1)->latest()->take(5)->get();
        $banner = Banner::where('is_active',1)->latest()->get();
        if($category ||$banner || $category && $banner){
            if($banner){
                foreach($banner as $banners => $ban){
                    $data[$banners]['banner_id'] = $ban->id;
                    $data[$banners]['banner_image'] = $ban->banner_image;
                    $data[$banners]['banner_sequence'] = $ban->banner_sequence;
                    $data[$banners]['is_active'] = $ban->is_active;
                    $data[$banners]['banner_img_link'] = $ban->banner_picture;   
                    
                }
            }
            $success['list_of_category'] = $category?? '';
            $success['dashboad_banner'] = $data?? '';
            $success['app_share_link'] = config()->get('services.sitesettings.app_share_link')?? '';
            $success['app_share_msg'] = config()->get('services.sitesettings.app_share_msg')?? '';
            return $this->onSuccess($success, 'Get all category and banners list',200);
        }else{
            return $this->sendError('something went wrong.', ['error' => 'something went wrong'], 400);
        }
       
       
    }
    /**
     * CategoryController class type list method.
     *
     */
    public function typeList(Request $request)
    {
        $success = [];
        //get classtype list 
        $class_type = ClassType::all();
        $degree_type = DegreeType::all();
        $trade_type = TradeType::all();
        
            $success['list_of_class'] = $class_type?? '';
            $success['list_of_degree'] = $degree_type?? '';
            $success['list_of_trade'] = $trade_type?? '';
            return $this->onSuccess($success, 'Get all  list',200);
        
    }
   
}
