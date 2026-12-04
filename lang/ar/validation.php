
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | رسائل التحقق من صحة البيانات
    |--------------------------------------------------------------------------
    */

    'accepted' => 'يجب الموافقة على حقل :attribute.',
    'accepted_if' => 'يجب الموافقة على حقل :attribute عندما تكون قيمة :other هي :value.',
    'active_url' => 'حقل :attribute يجب أن يكون رابط URL صالحًا.',
    'after' => 'حقل :attribute يجب أن يكون تاريخًا بعد :date.',
    'after_or_equal' => 'حقل :attribute يجب أن يكون تاريخًا بعد أو يساوي :date.',
    'alpha' => 'حقل :attribute يجب أن يحتوي على أحرف فقط.',
    'alpha_dash' => 'حقل :attribute يجب أن يحتوي على أحرف وأرقام وشرطات وشرطات سفلية فقط.',
    'alpha_num' => 'حقل :attribute يجب أن يحتوي على أحرف وأرقام فقط.',
    'any_of' => 'قيمة حقل :attribute غير صالحة.',
    'array' => 'حقل :attribute يجب أن يكون مصفوفة.',
    'ascii' => 'حقل :attribute يجب أن يحتوي على أحرف ورموز ASCII فقط.',
    'before' => 'حقل :attribute يجب أن يكون تاريخًا قبل :date.',
    'before_or_equal' => 'حقل :attribute يجب أن يكون تاريخًا قبل أو يساوي :date.',

    'between' => [
        'array' => 'حقل :attribute يجب أن يحتوي على عدد عناصر بين :min و :max.',
        'file' => 'حجم :attribute يجب أن يكون بين :min و :max كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب أن تكون بين :min و :max.',
        'string' => 'حقل :attribute يجب أن يحتوي على عدد أحرف بين :min و :max.',
    ],

    'boolean' => 'حقل :attribute يجب أن يكون صحيحًا أو خطأ.',
    'can' => 'حقل :attribute يحتوي على قيمة غير مصرح بها.',
    'confirmed' => 'تأكيد حقل :attribute غير متطابق.',
    'contains' => 'حقل :attribute لا يحتوي على القيمة المطلوبة.',
    'current_password' => 'كلمة المرور الحالية غير صحيحة.',
    'date' => 'حقل :attribute يجب أن يكون تاريخًا صالحًا.',
    'date_equals' => 'حقل :attribute يجب أن يكون تاريخًا يساوي :date.',
    'date_format' => 'حقل :attribute يجب أن يطابق التنسيق :format.',
    'decimal' => 'حقل :attribute يجب أن يحتوي على :decimal منازل عشرية.',
    'declined' => 'يجب رفض حقل :attribute.',
    'declined_if' => 'يجب رفض حقل :attribute عندما تكون قيمة :other هي :value.',
    'different' => 'حقل :attribute يجب أن يكون مختلفًا عن :other.',
    'digits' => 'حقل :attribute يجب أن يتكون من :digits أرقام.',
    'digits_between' => 'حقل :attribute يجب أن يتكون من عدد أرقام بين :min و :max.',
    'dimensions' => 'أبعاد الصورة في حقل :attribute غير صالحة.',
    'distinct' => 'حقل :attribute يحتوي على قيمة مكررة.',
    'doesnt_contain' => 'حقل :attribute يجب ألا يحتوي على أي من القيم التالية: :values.',
    'doesnt_end_with' => 'حقل :attribute يجب ألا ينتهي بأي من القيم التالية: :values.',
    'doesnt_start_with' => 'حقل :attribute يجب ألا يبدأ بأي من القيم التالية: :values.',
    'email' => 'حقل :attribute يجب أن يكون بريدًا إلكترونيًا صالحًا.',
    'encoding' => 'حقل :attribute يجب أن يكون بترميز :encoding.',
    'ends_with' => 'حقل :attribute يجب أن ينتهي بإحدى القيم التالية: :values.',
    'enum' => 'القيمة المحددة في حقل :attribute غير صالحة.',
    'exists' => 'القيمة المحددة في حقل :attribute غير موجودة.',
    'extensions' => 'حقل :attribute يجب أن يكون بأحد الامتدادات التالية: :values.',
    'file' => 'حقل :attribute يجب أن يكون ملفًا.',
    'filled' => 'حقل :attribute يجب أن يحتوي على قيمة.',

    'gt' => [
        'array' => 'حقل :attribute يجب أن يحتوي على أكثر من :value عناصر.',
        'file' => 'حجم :attribute يجب أن يكون أكبر من :value كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب أن تكون أكبر من :value.',
        'string' => 'حقل :attribute يجب أن يحتوي على أكثر من :value أحرف.',
    ],

    'gte' => [
        'array' => 'حقل :attribute يجب أن يحتوي على :value عناصر أو أكثر.',
        'file' => 'حجم :attribute يجب أن يكون أكبر من أو يساوي :value كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب أن تكون أكبر من أو تساوي :value.',
        'string' => 'حقل :attribute يجب ألا يقل عن :value أحرف.',
    ],

    'hex_color' => 'حقل :attribute يجب أن يكون لونًا بصيغة Hex صحيحة.',
    'image' => 'حقل :attribute يجب أن يكون صورة.',
    'in' => 'القيمة المحددة في حقل :attribute غير صالحة.',
    'in_array' => 'حقل :attribute يجب أن تكون قيمته موجودة في :other.',
    'in_array_keys' => 'حقل :attribute يجب أن يحتوي على مفتاح واحد على الأقل من المفاتيح التالية: :values.',
    'integer' => 'حقل :attribute يجب أن يكون عددًا صحيحًا.',
    'ip' => 'حقل :attribute يجب أن يكون عنوان IP صالحًا.',
    'ipv4' => 'حقل :attribute يجب أن يكون عنوان IPv4 صالحًا.',
    'ipv6' => 'حقل :attribute يجب أن يكون عنوان IPv6 صالحًا.',
    'json' => 'حقل :attribute يجب أن يكون نص JSON صالحًا.',
    'list' => 'حقل :attribute يجب أن يكون قائمة.',
    'lowercase' => 'حقل :attribute يجب أن يكون مكتوبًا بأحرف صغيرة فقط.',

    'lt' => [
        'array' => 'حقل :attribute يجب أن يحتوي على أقل من :value عناصر.',
        'file' => 'حجم :attribute يجب أن يكون أقل من :value كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب أن تكون أقل من :value.',
        'string' => 'حقل :attribute يجب أن يحتوي على أقل من :value أحرف.',
    ],

    'lte' => [
        'array' => 'حقل :attribute يجب ألا يحتوي على أكثر من :value عناصر.',
        'file' => 'حجم :attribute يجب أن يكون أقل من أو يساوي :value كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب ألا تزيد عن :value.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :value أحرف.',
    ],

    'mac_address' => 'حقل :attribute يجب أن يكون عنوان MAC صالحًا.',

    'max' => [
        'array' => 'حقل :attribute يجب ألا يحتوي على أكثر من :max عناصر.',
        'file' => 'حجم :attribute يجب ألا يتجاوز :max كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب ألا تزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max أحرف.',
    ],

    'max_digits' => 'حقل :attribute يجب ألا يحتوي على أكثر من :max أرقام.',
    'mimes' => 'حقل :attribute يجب أن يكون ملفًا بأحد الأنواع التالية: :values.',
    'mimetypes' => 'حقل :attribute يجب أن يكون ملفًا بأحد أنواع MIME التالية: :values.',

    'min' => [
        'array' => 'حقل :attribute يجب أن يحتوي على :min عناصر على الأقل.',
        'file' => 'حجم :attribute يجب ألا يقل عن :min كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب ألا تقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
    ],

    'min_digits' => 'حقل :attribute يجب أن يحتوي على :min أرقام على الأقل.',
    'missing' => 'يجب عدم إرسال حقل :attribute.',
    'missing_if' => 'يجب عدم إرسال حقل :attribute عندما تكون قيمة :other هي :value.',
    'missing_unless' => 'يجب عدم إرسال حقل :attribute إلا إذا كانت قيمة :other هي :value.',
    'missing_with' => 'يجب عدم إرسال حقل :attribute عند وجود :values.',
    'missing_with_all' => 'يجب عدم إرسال حقل :attribute عند وجود جميع القيم :values.',
    'multiple_of' => 'حقل :attribute يجب أن يكون من مضاعفات :value.',
    'not_in' => 'القيمة المحددة في حقل :attribute غير صالحة.',
    'not_regex' => 'تنسيق حقل :attribute غير صالح.',
    'numeric' => 'حقل :attribute يجب أن يكون رقمًا.',

    'password' => [
        'letters' => 'كلمة المرور يجب أن تحتوي على حرف واحد على الأقل.',
        'mixed' => 'كلمة المرور يجب أن تحتوي على حرف كبير وحرف صغير على الأقل.',
        'numbers' => 'كلمة المرور يجب أن تحتوي على رقم واحد على الأقل.',
        'symbols' => 'كلمة المرور يجب أن تحتوي على رمز واحد على الأقل.',
        'uncompromised' => 'كلمة المرور المدخلة ظهرت في تسريب بيانات سابق. يرجى اختيار كلمة مرور أخرى.',
    ],

    'present' => 'يجب إرسال حقل :attribute.',
    'present_if' => 'يجب إرسال حقل :attribute عندما تكون قيمة :other هي :value.',
    'present_unless' => 'يجب إرسال حقل :attribute إلا إذا كانت قيمة :other هي :value.',
    'present_with' => 'يجب إرسال حقل :attribute عند وجود :values.',
    'present_with_all' => 'يجب إرسال حقل :attribute عند وجود جميع القيم :values.',
    'prohibited' => 'حقل :attribute غير مسموح بإرساله.',
    'prohibited_if' => 'حقل :attribute غير مسموح بإرساله عندما تكون قيمة :other هي :value.',
    'prohibited_if_accepted' => 'حقل :attribute غير مسموح بإرساله عندما تتم الموافقة على :other.',
    'prohibited_if_declined' => 'حقل :attribute غير مسموح بإرساله عندما يتم رفض :other.',
    'prohibited_unless' => 'حقل :attribute غير مسموح بإرساله إلا إذا كانت قيمة :other ضمن :values.',
    'prohibits' => 'حقل :attribute يمنع إرسال حقل :other.',
    'regex' => 'تنسيق حقل :attribute غير صالح.',
    'required' => 'حقل :attribute مطلوب.',
    'required_array_keys' => 'حقل :attribute يجب أن يحتوي على المفاتيح التالية: :values.',
    'required_if' => 'حقل :attribute مطلوب عندما تكون قيمة :other هي :value.',
    'required_if_accepted' => 'حقل :attribute مطلوب عند الموافقة على :other.',
    'required_if_declined' => 'حقل :attribute مطلوب عند رفض :other.',
    'required_unless' => 'حقل :attribute مطلوب إلا إذا كانت قيمة :other ضمن :values.',
    'required_with' => 'حقل :attribute مطلوب عند وجود :values.',
    'required_with_all' => 'حقل :attribute مطلوب عند وجود جميع القيم :values.',
    'required_without' => 'حقل :attribute مطلوب عند عدم وجود :values.',
    'required_without_all' => 'حقل :attribute مطلوب عند عدم وجود أي من القيم :values.',
    'same' => 'حقل :attribute يجب أن يتطابق مع :other.',

    'size' => [
        'array' => 'حقل :attribute يجب أن يحتوي على :size عناصر.',
        'file' => 'حجم :attribute يجب أن يكون :size كيلوبايت.',
        'numeric' => 'قيمة :attribute يجب أن تساوي :size.',
        'string' => 'حقل :attribute يجب أن يتكون من :size أحرف.',
    ],

    'starts_with' => 'حقل :attribute يجب أن يبدأ بإحدى القيم التالية: :values.',
    'string' => 'حقل :attribute يجب أن يكون نصًا.',
    'timezone' => 'حقل :attribute يجب أن يكون منطقة زمنية صالحة.',
    'unique' => 'قيمة :attribute مستخدمة بالفعل.',
    'uploaded' => 'فشل رفع حقل :attribute.',
    'uppercase' => 'حقل :attribute يجب أن يحتوي على أحرف كبيرة فقط.',
    'url' => 'حقل :attribute يجب أن يكون رابط URL صالحًا.',
    'ulid' => 'حقل :attribute يجب أن يكون ULID صالحًا.',
    'uuid' => 'حقل :attribute يجب أن يكون UUID صالحًا.',

    /*
    |--------------------------------------------------------------------------
    | رسائل التحقق المخصصة
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'رسالة تحقق مخصصة.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | أسماء الحقول باللغة العربية
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'title' => 'عنوان العرض',
        'description' => 'وصف العرض',
        'price' => 'السعر',
        'old_price' => 'السعر القديم',
        'images' => 'الصور',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'name' => 'الاسم',
        'phone' => 'رقم الهاتف',
    ],

];
