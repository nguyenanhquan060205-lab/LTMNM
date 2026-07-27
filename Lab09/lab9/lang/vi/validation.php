<?php
return [
    'required' => 'Trường :attribute không được bỏ trống.',
    'max' => [
        'numeric' => 'Trường :attribute không được lớn hơn :max.',
        'file' => 'Trường :attribute không được lớn hơn :max kilobytes.',
        'string' => 'Trường :attribute không được lớn hơn :max ký tự.',
        'array' => 'Trường :attribute không được lớn hơn :max phần tử.',
    ],
    'min' => [
        'numeric' => 'Trường :attribute phải tối thiểu là :min.',
        'file' => 'Trường :attribute phải tối thiểu là :min kilobytes.',
        'string' => 'Trường :attribute phải tối thiểu là :min ký tự.',
        'array' => 'Trường :attribute phải có tối thiểu :min phần tử.',
    ],
    'email' => 'Trường :attribute phải là một địa chỉ email hợp lệ.',
    'image' => 'Trường :attribute phải là một hình ảnh.',
    'mimes' => 'Trường :attribute phải là một tập tin có định dạng: :values.',
    'unique' => 'Trường :attribute đã tồn tại trong hệ thống.',
    
    'attributes' => [
        'title' => 'tiêu đề',
        'body' => 'nội dung',
        'image' => 'ảnh minh hoạ',
        'password' => 'mật khẩu',
    ],
];