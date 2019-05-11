<?php

namespace App\Http\Requests\Settings;

use App\Http\Requests\Request;


class SettingsRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [ 
                    'admin_email'      => 'required',
                    'timezone_string'  => 'required',
                    'sitename'         => 'required|max:20',
                    'sitedescription'  => 'required',
                    'date_time_format' => 'required',
                    'footer'           => 'required',
                    'file'             => 'mimes:jpeg,bmp,png|max:200000',
        ];
    }
}
