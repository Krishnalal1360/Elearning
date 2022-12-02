<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Image;
use File;
use Hash;
use DB;
use URL;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\Classs;
use App\Models\Chapter;
use App\Models\StudyMetarial;
use App\Models\Transaction;
use Storage;
/**
 * Class StudyMaterialController.
 */
class StudyMaterialController extends Controller
{
   /**
     * @var model
     * @var categoryModel
     * @var batchModel
     * @var subjectModel
     * @var classModel
     * @var chapterModel
     * @var transactionModel
    */
    protected $model;
    protected $categoryModel;
    protected $batchModel;
    protected $subjectModel;
    protected $classModel;
    protected $chapterModel;
    protected $transactionModel;
    
    /**
     * StudyMaterialController constructor.
     *
     * @param model $model
     * @param categoryModel $categoryModel
     * @param batchModel $batchModel
     * @param subjectModel $subjectModel
     * @param classModel $classModel
     * @param chapterModel $chapterModel
     * @param transactionModel $transactionModel
    */
    public function __construct()
    {
        $this->model = new StudyMetarial; 
        $this->categoryModel = new Category;       
        $this->batchModel = new Batch;       
        $this->subjectModel = new Subject;       
        $this->classModel = new Classs;       
        $this->chapterModel = new Chapter; 
        $this->transactionModel = new Transaction;      
    }
    /**
     * StudyMaterialController class list method.
     *
     */
    public function index(Request $req)
    {
        if($req->post()){
            // dd($req->post());
            $draw = $req->draw;
            $row = $req->start;
            $rowperpage = $req->length; // Rows display per page
            $columnIndex = $req->order[0]['column']; // Column index
            $columnName = $req->columns[$columnIndex]['data'] ? $req->columns[$columnIndex]['data'] : 'id'; // Column name
            $columnSortOrder = $req->order[0]['dir']; // asc or desc
            ## Total number of records without filtering
            $outputtotalRecord = $this->model
                                      ->get()
                                      ->count();
            ## Total number of record with filtering
            $outputtotalRecordwithFilter = $this->model;
            ## Fetch records
            $outputs = $this->model
                            ->select(DB::raw("study_materials.*"))
                            ->orderBy($columnName, $columnSortOrder)
                            ->skip($row)
                            ->take($rowperpage);   

            if($req->category_filter){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('study_materials.category_id', $req->category_filter);
                $outputs = $outputs->where('study_materials.category_id', $req->category_filter);
            }
            if($req->batch_filter){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('study_materials.batch_id', $req->batch_filter);
                $outputs = $outputs->where('study_materials.batch_id', $req->batch_filter);
            }
            if($req->subject_filter){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('study_materials.subject_id', $req->subject_filter);
                $outputs = $outputs->where('study_materials.subject_id', $req->subject_filter);
            }
            if($req->chapter_filter){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('study_materials.chapter_id', $req->chapter_filter);
                $outputs = $outputs->where('study_materials.chapter_id', $req->chapter_filter);
            }
            if($req->class_filter){
                $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->where('study_materials.class_id', $req->class_filter);
                $outputs = $outputs->where('study_materials.class_id', $req->class_filter);
            }         
            $outputtotalRecordwithFilter = $outputtotalRecordwithFilter->get()->count();
            $outputs = $outputs->get();
            $data = array();
            if($outputs) {
                foreach($outputs as $key=>$output) {
                    if($output->is_active == 1) {
                        $status = 'Active';
                        $icon = '<i class="fa fa-toggle-on" style="color: #85bc3e"></i></a>';
                    } else {
                        $status = 'Inactive';
                        $icon = '<i class="fa fa-toggle-off" style="color: #85bc3e"></i></a>';
                    }
                    $file_name = '';
                    if(isset($output->pdf_file)){                         
                        // $url =  \Storage::url('studymaterials_pdf/'.$output->pdf_file);
                        // $url =  url('storage/studymaterials_pdf/'.$output->pdf_file);
                        $url =  asset('admin/images/studymaterials_pdf').'/'.$output->pdf_file;
                        // $file_name = '<a href="'. $url.'" target="_blank">Pdf </a>';
                        $file_name = '<a href="'. $output->pdf_file.'" target="_blank">Pdf </a>';
                    }
                    $transaction = $this->transactionModel->where('batch_id', $output->batch_id)->where('is_validity', 1)->count();
                    // if($transaction == 0) { 
                        $action = '<a href="'.route('admin.studymaterial.edit', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-pencil" style="color: #85bc3e"></i></a>'.
                                '<a href="'.route('admin.studymaterial.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>'.
                                '<a href="javascript:void(0)" class="study_material_status" data-id="'.base64_encode($output->id).'" style="padding: 5px;">'.$icon.
                                '<a href="javascript:void(0)" class="study_material_delete" data-id="'.base64_encode($output->id).'" style="padding: 5px;"><i class="fa fa-trash" style="color: #85bc3e"></i></a>';
                    // } else {
                    //     $action = '<a href="'.route('admin.studymaterial.view', base64_encode($output->id)).'" style="padding: 5px;"><i class="fa fa-eye" style="color: #85bc3e"></i></a>';
                    // }
                    $data[] = array(
                        "id"=>$key+1,
                        "category_id"=> isset($output->getCategory->name) ? $output->getCategory->name : ' ',
                        "batch_id"=> isset($output->getBatch->batch_name) ? $output->getBatch->batch_name : ' ',
                        "subject_id"=> isset($output->getSubject->subject_name) ? $output->getSubject->subject_name : ' ',                       
                        "chapter_id"=> isset($output->getChapter->chapter_name) ? $output->getChapter->chapter_name : ' ',                       
                        "class_id"=> isset($output->getClass->class_name) ? $output->getClass->class_name : ' ',                       
                        "pdf_file"=> $file_name,                       
                        "youtube_link"=>isset($output->youtube_link) ? $output->youtube_link : ' ',                       
                        "action"=>$action.'</div>
                              </div>',
                    );
                }
            }
            $response = array(
                "draw" => intval($draw),
                "iTotalRecords" => $outputtotalRecord,
                "iTotalDisplayRecords" => $outputtotalRecordwithFilter,
                "aaData" => $data
            );
            echo json_encode($response);die;
        }
        $category = $this->categoryModel->where('show_status', 1)->get();
        return view('admin.pages.studymaterial.list', compact('category'));
    }
    /**
     * StudyMaterialController class add method.
     *
     */
    public function add(Request $req)
    {
        $category = $this->categoryModel->where('is_active', 1)->where('show_status', 1)->get();
        return view('admin.pages.studymaterial.add', compact('category'));
    }
    /**
     * StudyMaterialController class get batch list method.
     *
     */
    public function getCaterogyBatch(Request $req)
    {
        try {
            $batch = $this->batchModel->where('cat_id',$req->catId );
            if($req->dataId != 1) {
                $batch = $batch->where('is_active', 1);
            } 
            $batch = $batch->get();
            // foreach ($batch as $key => $value) {
            //     $batch[$key]['count'] = $this->transactionModel->where('batch_id', $value->id)->where('is_validity', 1)->count();
            // }
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $batch];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }

    /**
     * StudyMaterialController class get subject list method.
     *
    */
    public function getBatchSubject(Request $req)
    {
        try {
            // $subject = $this->subjectModel->where('batch_id',$req->batchId )->where('is_active', 1)->get();
            $subject = $this->subjectModel->where('batch_id',$req->batchId );
            if($req->dataId != 1) {
                $subject = $subject->where('is_active', 1);
            } 
            $subject = $subject->get();
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $subject];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * StudyMaterialController class get chapter list method.
     *
    */
    public function getSubjectchapter(Request $req)
    {
        try {            
            $chapter =$this->chapterModel->where('subject_id',$req->subjectId )->get();          
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $chapter];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * StudyMaterialController class get class list method.
     *
    */
    public function getsubjectclass(Request $req)
    {
        try {
            $classes = $this->classModel->where('batch_id',$req->batchId )->where('subject_id',$req->subjectId )->get();  
            $myArray = ['status' => 200, 'message' => 'success', 'result' => $classes];
            return response()->json($myArray);
        } catch(\Exception $e) {
            $myArray = ['status' => 200, 'message' => 'failure', 'result' => []];
            return response()->json($myArray);
        }  
    }
    /**
     * StudyMaterialController class save and update method.
     *
     */
    public function saveUpdate(Request $req)
    {        
        if ($req->post()) {
            $category_name = $req->category_name;
            $batch_name = $req->batch_name;
            $subject_name = $req->subject_name;
            $chapter_name = $req->chapter_name;
            $class_name = $req->class_name;
            // $pdf_file = $req->pdf_file;
            $pdf_link = $req->pdf_link;
            $youtube_link = $req->youtube_link;
            $status = $req->status;
            $edit_id = $req->edit_id;
            $study_material_add_rules = [
                'category_name'    => 'required',
                'batch_name' => 'required',         
                'subject_name' => 'required',                    
                'chapter_name' => 'required',            
                'class_name' => 'required',            
               'pdf_link' => 'required',            
                //'pdf_file' => 'required|mimes:pdf',            
                'youtube_link' => 'required|url',            
                'status' => 'required',
                ];
            // if($edit_id != '') {
            //     if($edit_id == 0) {
            //         $study_material_add_rules = [
            //             'pdf_file' => 'required', 
            //         ];
            //     }
            // }
            $messsages = array(
                'category_name.required'=>'The Category field is Required'  
            );
            $validator = Validator::make($req->all(), $study_material_add_rules, $messsages);                
            if ($validator->fails()) {
                $response = ['status' => 201, 'message' => $validator->errors(), 'result' => $req->all() ];
                return response()->json($response);
            }                
            if($edit_id != '') {
                if($edit_id == 0) {
                    // $filename = '';                                                   
                    // if($req->hasFile('pdf_file')) {
                    //     $file = $req->file('pdf_file');
                    //     if($file->isValid()){ 
                    //         if($file->getClientOriginalExtension() == 'pdf'){
                    //             // $filename = time().'.'.$file->getClientOriginalExtension();
                    //             // $path = 'studymaterials_pdf';
                    //             // $destination = public_path('admin/images/studymaterials_pdf');
                    //             // $upload_location = $path.'/'.$filename;
                    //             // $img = Image::make($file->getRealPath());
                    //             // $img->fit(250, 250, function ($constraint) {
                    //             //     $constraint->aspectRatio();
                    //             // })->save($destination.'/'.$filename);
                    //             $filename = time().'.'.$file->getClientOriginalExtension();
                    //             $file->move(public_path('admin/images/studymaterials_pdf'), $filename);
                    //         }                               
                    //         // $uniqueFileName = time().'.'.$files->getClientOriginalExtension();
                    //         // $path = 'public/studymaterials_pdf/' . $uniqueFileName;
                    //         // if($files->getClientOriginalExtension() == 'pdf'){                              
                    //         //    $filename =  $uniqueFileName;                                   
                    //         //    if (!file_exists($path)) {                                
                    //         //        Storage::put($path, File::get($files));
                    //         //     }
                    //         // }
                    //     }
                    // }                   
                    $insert_arr = [
                        'category_id' => $category_name,
                        'batch_id' => $batch_name,
                        'subject_id' => $subject_name,
                        'chapter_id' => $chapter_name,                                      
                        'class_id' => $class_name,                                      
                        // 'pdf_file' => $filename,                                      
                        'pdf_file' => $pdf_link,                                      
                        'youtube_link' => $youtube_link,        
                        'is_active' => $status,                                      
                    ];                    
                    $insert = $this->model->create($insert_arr);  
                    if($insert) {                        
                        $response = array('status' => 200, 'message' => 'Study material created successfully', 'result' => $insert);
                    } else {
                        $response = array('status' => 201, 'message' => 'no Study material created', 'result' => []);
                    }
                } else {
                    $studymaterial = $this->model->where('id', $edit_id)->first();                    
                    if($studymaterial != null) {
                        // $filename = '';                                                   
                        // if($req->hasFile('pdf_file')) {
                        //     //delete previous study material from directory
                        //     //dd($studymaterial->pdf_file);
                        //     // if (file_exists(public_path('storage/studymaterials_pdf/' . $studymaterial->pdf_file))) {
                        //     //     @unlink(public_path('storage/studymaterials_pdf/' . $studymaterial->pdf_file));
                        //     // }
                        //     $file = $req->file('pdf_file');
                        //     if($file->isValid()){  
                        //         if($file->getClientOriginalExtension() == 'pdf'){
                        //             if(File::exists(public_path('admin/images/studymaterials_pdf/'.$studymaterial->pdf_file))) {
                        //                 //unlik uploaded file
                        //                 @unlink(public_path('admin/images/studymaterials_pdf/'.$studymaterial->pdf_file));
                        //             }
                        //             $filename = time().'.'.$file->getClientOriginalExtension();
                        //             $file->move(public_path('admin/images/studymaterials_pdf'), $filename);

                                    
                        //             // $path = 'studymaterials_pdf';
                        //             // $destination = public_path('admin/images/studymaterials_pdf');
                        //             // $upload_location = $path.'/'.$filename;
                        //             // $img = Image::make($file->getRealPath());
                        //             // $img->fit(250, 250, function ($constraint) {
                        //             //     $constraint->aspectRatio();
                        //             // })->save($destination.'/'.$filename);
                                    
                        //         }                               
                        //         // $uniqueFileName = time().'.'.$files->getClientOriginalExtension();
                        //         // $path = 'public/studymaterials_pdf/' . $uniqueFileName;
                        //         // if($files->getClientOriginalExtension() == 'pdf'){                              
                        //         //    $filename =  $uniqueFileName;                                   
                        //         //    if (!file_exists($path)) {                                
                        //         //        Storage::put($path, File::get($files));
                        //         //     }
                        //         // }
                        //     }
                        // }else{
                        //     $filename = $studymaterial->pdf_file;
                        // }
                        $update_arr = [
                            'category_id' => $category_name,
                            'batch_id' => $batch_name,
                            'subject_id' => $subject_name,
                            'chapter_id' => $chapter_name,              
                            'class_id' => $class_name,                                      
                            // 'pdf_file' => $filename,                                      
                            'pdf_file' => $pdf_link,                                      
                            'youtube_link' => $youtube_link,        
                            'is_active' => $status,                   
                        ];                        
                        $update = $this->model->where('id', $edit_id)->update($update_arr);
                        if($update) {
                            $response = array('status' => 200, 'message' => 'Study material updated successfully', 'result' => $update);
                        } else {
                            $response = array('status' => 201, 'message' => 'no Study material updated', 'result' => []);
                        }                        
                    } else {
                        $response = array('status' => 201, 'message' => 'no Study material found', 'result' => []);
                    }
                }  
            } else {
                $response = array('status' => 201, 'message' => 'value not found', 'result' => []);
            }  
        } else {
            $response = array('status' => 201, 'message' => 'something is wrong', 'result' => []);
        }
        return response()->json($response);
        die;
    }
    /**
     * StudyMaterialController view method.
     *
     */
    public function view($id)
    {
        $id = base64_decode($id);
        $studymaterial = $this->model->where('id', $id)->first();
        if($studymaterial != null) {
            $transaction = $this->transactionModel->where('batch_id', $studymaterial->batch_id)->where('is_validity', 1)->count();
            return view('admin.pages.studymaterial.view', compact('studymaterial', 'transaction'));
        } else {
            return redirect()->route('admin.studymaterial.list');
        } 
    }
    /**
     * StudyMaterialController status method.
     *
     */
    public function status(Request $req)
    {
        $id = base64_decode($req->id);
        $studymaterial = $this->model->where('id', $id)->first();        
        if($studymaterial != null) {
            if($studymaterial->is_active == 0) {
                $update_arr = [
                    'is_active' => 1,                    
                ];
            } else {
                $update_arr = [
                    'is_active' => 0,                    
                ];
            }
            $update = $this->model->where('id', $id)->update($update_arr);
            if($update) {
                $res = array('status' => 200, 'message' => 'Status Change Successfully', 'result' => $update);
            }else{
                $res = array('status' => 201, 'message' => 'Status Not Change Successfully', 'result' => []);
            }
        } else {
            return redirect()->route('admin.studymaterial.list');
        }
        return response()->json($res);
        die;
    }
    /**
     * StudyMaterialController edit method.
     *
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $studymaterial = $this->model->where('id', $id)->first();
        $category = $this->categoryModel->where('is_active', 1)->where('show_status', 1)->get();        
        $batch = $this->batchModel->get(); 
        $subject = $this->subjectModel->get();
        $chapter = $this->chapterModel->get();
        $class = $this->classModel->get();
        if($class != null) {
            return view('admin.pages.studymaterial.edit', compact('category','class', 'batch', 'subject', 'chapter','studymaterial'));
        } else {
            return redirect()->route('admin.studymaterial.list');
        } 
    }
    /**
     * StudyMaterialController delete method.
     *
     */
    public function delete(Request $req)
    {
        $id = base64_decode($req->id);
        if($id) {
            $studymaterial = $this->model->where('id', $id)->first();
            if($studymaterial == null) {
                $res = array('status' => 201, 'message' => 'study material not found', 'result' => []);
            } else {
                $delete = $this->model->where('id', $id)->delete();
                if($delete) {
                    $res = array('status' => 200, 'message' => 'Study Material Delete Successfully', 'result' => []);
                } else {
                    $res = array('status' => 201, 'message' => 'Study Material Delete Not Successfully', 'result' => []);
                }
            }
        }else{
            return redirect()->route('admin.studymaterial.list');
        }
        return response()->json($res);
        die;
    }
}
