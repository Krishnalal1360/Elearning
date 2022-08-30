<?php
namespace App\Traits;

trait File
{
    /**
     * @param object $file
     * @param string $slug
     * @return string
     */
    public function ckeditorimglink(object $file, string $slug):string
    {
        try {
            $imageName = $slug.'-'.time().'.'.$file->extension();
            $imagePath = \Config::get('filesystems.public_uploads.path.admin.modules.testquestion.ckeditor_image');
            $file->move(
                        public_path($imagePath),
                        $imageName
                    );
            $createImageLink=\URL::to('/').$imagePath.$imageName;
            return ($createImageLink== null) ? "null" : $createImageLink;
        } catch (\Exception $e) {
            return "null";
        }
    }
}