<?php

namespace App\Http\Requests\NewsPaperPage;

use App\Http\Requests\Request;


class UpdateNewsPaperPageRequest extends Request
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
                'file_name' => 'required',
                'newspaper_id' => 'required',
                'hid_Date' => 'required', 
                'page_no' => 'required',
                'status' => 'required',
        ];
    }
}
