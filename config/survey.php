<?php

/*
|--------------------------------------------------------------------------
| Survey questions
|--------------------------------------------------------------------------
|
| Single source of truth for the questionnaire. The public form, the
| validation rules, the admin table and the statistics page are all
| generated from this list. Each question key is also its column in the
| `surveys` table.
|
| type "choice": one answer from `options` (stored value => Arabic label).
| type "text":   free-text answer, optional.
|
*/

$frequency = [
    'Siempre'    => 'دائمًا',
    'A veces'    => 'أحيانًا',
    'Casi nunca' => 'نادرًا',
    'Nunca'      => 'لا أبدًا',
];

$yesNo = [
    'Sí' => 'نعم',
    'No' => 'لا',
];

return [

    'sections' => [

        'teacher' => [
            'title'    => 'Evaluación del profesorado',
            'title_ar' => 'تقييم أداء الأساتذة',
            'questions' => [
                'q1' => [
                    'type'    => 'choice',
                    'text'    => '¿El profesor/a muestra un conocimiento adecuado del idioma que enseña?',
                    'text_ar' => 'هل يُظهر الأستاذ/ة معرفة كافية باللغة التي يُدرسها؟',
                    'options' => [
                        'Muy adecuado'  => 'دائمًا',
                        'Adecuado'      => 'أحيانًا',
                        'Poco adecuado' => 'نادرًا',
                        'Inadecuado'    => 'لا أبدًا',
                    ],
                ],
                'q2' => [
                    'type'    => 'choice',
                    'text'    => '¿El docente cumple con los horarios y la puntualidad establecidos para las clases?',
                    'text_ar' => 'هل يلتزم الأستاذ/ة بالمواعيد والحضور في الصفوف الدراسية؟',
                    'options' => $frequency,
                ],
                'q3' => [
                    'type'    => 'choice',
                    'text'    => '¿El profesor/a se muestra accesible y dispuesto a resolver dudas en clases?',
                    'text_ar' => 'هل يُظهر الأستاذ/ة استعدادًا لحل الأسئلة والتوضيحات داخل القسم؟',
                    'options' => $frequency,
                ],
                'q4' => [
                    'type'    => 'choice',
                    'text'    => '¿El docente utiliza una variedad de recursos y materiales para hacer las clases interesantes y dinámicas?',
                    'text_ar' => 'هل يستخدم الأستاذ/ة مجموعة متنوعة من الموارد والمواد لجعل الدروس مثيرة للاهتمام ومتنوعة؟',
                    'options' => $frequency,
                ],
                'q5' => [
                    'type'    => 'choice',
                    'text'    => '¿Las clases son equilibradas en cuanto a las habilidades que se trabajan (hablar, escuchar, leer, escribir)?',
                    'text_ar' => 'هل يتم توزيع العمل بين المهارات المختلفة (التحدث، الاستماع، القراءة، الكتابة) بشكل متوازن في الدروس؟',
                    'options' => $frequency,
                ],
                'q6' => [
                    'type'    => 'choice',
                    'text'    => '¿El profesor/a adapta el contenido de la clase según el nivel y las necesidades del grupo?',
                    'text_ar' => 'هل يحرص الأستاذ/ة على تعديل المحتوى ليتناسب مع مستوى الطلاب واحتياجاتهم؟',
                    'options' => $frequency,
                ],
                'q7' => [
                    'type'    => 'choice',
                    'text'    => '¿El docente fomenta la participación activa de los estudiantes durante la clase?',
                    'text_ar' => 'هل يشجع الأستاذ/ة الطلاب على المشاركة الفعّالة أثناء الدرس؟',
                    'options' => $frequency,
                ],
                'q8' => [
                    'type'    => 'choice',
                    'text'    => '¿El docente muestra respeto y consideración hacia todos los estudiantes durante las clases?',
                    'text_ar' => 'هل يُظهر الأستاذ/ة احترامًا وتقديرًا لجميع الطلاب خلال الدروس؟',
                    'options' => $frequency,
                ],
                'q9' => [
                    'type'    => 'choice',
                    'text'    => '¿El profesor/a crea un ambiente de confianza y motivación en clase?',
                    'text_ar' => 'هل يخلق الأستاذ/ة بيئة من الثقة والتحفيز داخل القسم؟',
                    'options' => $frequency,
                ],
                'q10' => [
                    'type'    => 'choice',
                    'text'    => '¿Recomendaría a este profesor/a a otros estudiantes?',
                    'text_ar' => 'بناءً على تجربتك، هل ستوصي بهذا الأستاذ/ة لطلاب آخرين؟',
                    'options' => $yesNo + ['No estoy seguro/a' => 'لست متأكدًا'],
                ],
                'q11' => [
                    'type'    => 'text',
                    'text'    => '¿Qué aspectos del docente consideras que podrían mejorar?',
                    'text_ar' => 'ما هي الجوانب التي ترى أنه يمكن تحسينها في الأستاذ/ة؟',
                ],
            ],
        ],

        'admin' => [
            'title'    => 'Evaluación del personal administrativo',
            'title_ar' => 'تقييم الموظفين الإداريين',
            'questions' => [
                'adm1' => [
                    'type'    => 'choice',
                    'text'    => '¿El personal administrativo le atendió de forma amable y cercana?',
                    'text_ar' => 'هل استقبلكم الموظفون الإداريون بود واحترام؟',
                    'options' => $yesNo,
                ],
                'adm2' => [
                    'type'    => 'choice',
                    'text'    => '¿Se sintió bien recibido/a al acudir al centro?',
                    'text_ar' => 'هل شعرتم بالترحيب عند دخولكم إلى المركز؟',
                    'options' => $yesNo,
                ],
                'adm3' => [
                    'type'    => 'choice',
                    'text'    => '¿Recibió información clara y completa sobre la oferta de actividades y cursos?',
                    'text_ar' => 'هل تلقيتم معلومات واضحة وكاملة حول الأنشطة والدورات المتوفرة؟',
                    'options' => $yesNo,
                ],
            ],
        ],

        'services' => [
            'title'    => 'Evaluación de los servicios generales',
            'title_ar' => 'تقييم الخدمات العامة',
            'questions' => [
                'srv1' => [
                    'type'    => 'choice',
                    'text'    => '¿El centro estaba limpio?',
                    'text_ar' => 'هل كانت مرافق المركز نظيفة ومصانة بشكل جيد؟',
                    'options' => $yesNo,
                ],
                'srv2' => [
                    'type'    => 'choice',
                    'text'    => '¿Los espacios utilizados (aulas, baños, zonas comunes, etc.) se encontraban en buenas condiciones?',
                    'text_ar' => 'هل كانت القاعات، الحمّامات والمساحات العامة نظيفة وفي حالة جيدة؟',
                    'options' => $yesNo,
                ],
                'srv3' => [
                    'type'    => 'choice',
                    'text'    => '¿Se sintió seguro/a en el centro durante su asistencia a las actividades?',
                    'text_ar' => 'هل شعرتم بالأمان أثناء تواجدكم في المركز؟',
                    'options' => $yesNo,
                ],
            ],
        ],

        'center' => [
            'title'    => 'Evaluación general del centro',
            'title_ar' => 'تقييم وضع المركز بشكل عام',
            'questions' => [
                'gen1' => [
                    'type'    => 'choice',
                    'text'    => '¿Los horarios de las actividades se han cumplido adecuadamente?',
                    'text_ar' => 'هل تم احترام مواعيد الأنشطة بشكل مناسب؟',
                    'options' => $yesNo,
                ],
                'gen2' => [
                    'type'    => 'choice',
                    'text'    => '¿Considera que el centro ofrece una programación variada y de interés?',
                    'text_ar' => 'هل تعتقد أن برنامج الأنشطة في المركز متنوع ويلبي اهتماماتكم؟',
                    'options' => $yesNo,
                ],
                'gen3' => [
                    'type'    => 'choice',
                    'text'    => '¿El ambiente general del centro es acogedor e inclusivo?',
                    'text_ar' => 'هل الجو العام في المركز مرحّب ويشجع على المشاركة؟',
                    'options' => $yesNo,
                ],
                'gen4' => [
                    'type'    => 'choice',
                    'text'    => '¿Se siente bienvenido/a y cómodo/a participando en las actividades?',
                    'text_ar' => 'هل تشعرون بالراحة والاندماج أثناء مشاركتكم في الأنشطة؟',
                    'options' => $yesNo,
                ],
                'gen5' => [
                    'type'    => 'choice',
                    'text'    => '¿Recomendaría el centro Lerchundi a otras personas?',
                    'text_ar' => 'لو سألك صديق عن رأيك بمركز ليرشوندي، هل ستنصحه بالتسجيل فيه؟',
                    'options' => $yesNo,
                ],
                'gen6' => [
                    'type'    => 'text',
                    'text'    => '¿Qué aspectos considera que se podrían mejorar?',
                    'text_ar' => 'هل هناك أمور أو جوانب معينة ترى أنها بحاجة إلى تحسين أو تطوير؟',
                ],
            ],
        ],

    ],

];
