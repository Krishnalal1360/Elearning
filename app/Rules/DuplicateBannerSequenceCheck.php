<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Banner;

class DuplicateBannerSequenceCheck implements Rule
{
     /**
     * Create a new parameter.
     *
     * @return mixed $value
    */
    public $id;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($id)
    {
        $this->id = $id;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $collection = Banner::where('banner_sequence', $value);
        if ($this->id > 0) {       
            $collection = $collection->where('id', '<>', $this->id);
        }
        $collection = $collection->count();
        if ($collection == 0) {
            return 'unique:banners,banner_sequence';
        }
        return null;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Banner sequence number already exist.';
    }
}
