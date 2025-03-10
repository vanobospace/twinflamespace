<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted'             => ':attribute должны быть приняты.',
    'active_url'           => ':attribute не является валидным URL.',
    'after'                => ':attribute должна быть дата после :date.',
    'after_or_equal'       => ':attribute должна быть датой, после или равно :date.',
    'alpha'                => ':attribute может содержать только буквы.',
    'alpha_dash'           => ':attribute может содержать только буквы, цифры и дефис.',
    'alpha_num'            => ':attribute может содержать только буквы и цифры.',
    'array'                => ':attribute должен быть массивом',
    'before'               => ':attribute должна быть дата перед :date.',
    'before_or_equal'      => ':attribute должна быть дата, до или равна :date.',
    'between'              => [
        'numeric' => ':attribute должен быть между :min и :max.',
        'file'    => ':attribute должен быть между :min и :max килобайт.',
        'string'  => ':attribute должен быть между :min и :max символов.',
        'array'   => ':attribute должны иметь между :min и :max пункт..',
    ],
    'boolean'              => ':attribute поле должно быть истинным или ложным.',
    'confirmed'            => ':attribute подтверждение не совпадает.',
    'date'                 => ':attribute не является действительной датой.',
    'date_format'          => ':attribute не соответствует формату :format.',
    'different'            => ':attribute и :other должны быть разными.',
    'digits'               => ':attribute должно быть :digits цифрой.',
    'digits_between'       => ':attribute должен быть между :min и :max числом.',
    'dimensions'           => ':attribute недействительные размеры изображения.',
    'distinct'             => ':attribute поле имеет повторяющееся значение.',
    'email'                => ':attribute должен быть действительным.',
    'exists'               => 'выбранный:attribute является недействительным.',
    'file'                 => ':attribute должен быть файлом.',
    'filled'               => ':attribute поле обязательное для заполнения.',
    'image'                => ':attribute должно быть изображением.',
    'in'                   => 'выбранный :attribute является недействительным.',
    'in_array'             => ':attribute поле не существует в :other.',
    'integer'              => ':attribute должно быть целым числом.',
    'ip'                   => ':attribute должен быть действительный IP-адрес.',
    'json'                 => ':attribute должна быть действительной строкой JSON.',
    'max'                  => [
        'numeric' => ':attribute не может быть больше, чем :max.',
        'file'    => ':attribute не может быть больше, чем :max килобайт.',
        'string'  => ':attribute не может быть больше, чем :max символов.',
        'array'   => ':attribute не может иметь более :max пунктов.',
    ],
    'mimes'                => ':attribute должен быть файл типа: :values.',
    'mimetypes'            => ':attribute должен быть файл типа: :values.',
    'min'                  => [
        'numeric' => ':attribute должен быть не менее :min.',
        'file'    => ':attribute должен быть не менее :min килобайт.',
        'string'  => ':attribute должен быть не менее :min символов.',
        'array'   => ':attribute должен иметь не менее :min пунктов.',
    ],
    'not_in'               => 'выбранный:attribute недействителен.',
    'numeric'              => ':attribute должен быть числом.',
    'present'              => ':attribute поле должно присутствовать.',
    'regex'                => ':attribute неверный формат.',
    'required'             => ':attribute поле обязательное для заполнения.',
    'required_if'          => ':attribute поле обязательное для заполнения когда :other явлется :value.',
    'required_unless'      => ':attribute поле обязательное для заполнения если :other явлется в :values.',
    'required_with'        => ':attribute поле обязательное для заполнения когда :values явлется present.',
    'required_with_all'    => ':attribute поле обязательное для заполнения когда :values явлется present.',
    'required_without'     => ':attribute поле обязательное для заполнения когда :values отсутствует.',
    'required_without_all' => ':attribute поле обязательное для заполнения когда ни одно :values присутств.',
    'same'                 => ':attribute и :other должен соответствовать.',
    'size'                 => [
        'numeric' => ':attribute должно быть :size.',
        'file'    => ':attribute должно быть :size килобайт.',
        'string'  => ':attribute должно быть :size символов.',
        'array'   => ':attribute должен содержать :size items.',
    ],
    'string'               => ':attribute должен быть строкой.',
    'timezone'             => ':attribute должен быть действительной зоной.',
    'unique'               => ':attribute должен быть уникальным.',
    'uploaded'             => ':attribute не удалось загрузить.',
    'url'                  => ':attribute неверный формат.',


    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [],

];
