<?php

/*
|--------------------------------------------------------------------------
| English validation messages
|--------------------------------------------------------------------------
*/

return [
    'accepted' => 'The :attribute field must be accepted.',
    'accepted_if' => 'The :attribute field must be accepted when :other is :value.',
    'active_url' => 'The :attribute field must be a valid URL.',
    'after' => 'The :attribute field must be a date after :date.',
    'after_or_equal' => 'The :attribute field must be a date after or equal to :date.',
    'alpha' => 'The :attribute field must contain only letters.',
    'alpha_dash' => 'The :attribute field must contain only letters, numbers, dashes, and underscores.',
    'alpha_num' => 'The :attribute field must contain only letters and numbers.',
    'array' => 'The :attribute field must be an array.',
    'ascii' => 'The :attribute field must contain only single-byte alphanumeric characters and symbols.',
    'before' => 'The :attribute field must be a date before :date.',
    'before_or_equal' => 'The :attribute field must be a date before or equal to :date.',

    'between' => [
        'array' => 'The :attribute field must contain between :min and :max items.',
        'file' => 'The :attribute field must be between :min and :max kilobytes.',
        'numeric' => 'The :attribute field must be between :min and :max.',
        'string' => 'The :attribute field must be between :min and :max characters.',
    ],

    'boolean' => 'The :attribute field must be true or false.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'current_password' => 'The password is incorrect.',
    'date' => 'The :attribute field must be a valid date.',
    'date_equals' => 'The :attribute field must be a date equal to :date.',
    'date_format' => 'The :attribute field must match the format :format.',
    'decimal' => 'The :attribute field must have :decimal decimal places.',
    'declined' => 'The :attribute field must be declined.',
    'different' => 'The :attribute field and :other must be different.',
    'digits' => 'The :attribute field must be :digits digits.',
    'digits_between' => 'The :attribute field must be between :min and :max digits.',
    'dimensions' => 'The :attribute field has invalid image dimensions.',
    'distinct' => 'The :attribute field has a duplicate value.',
    'doesnt_end_with' => 'The :attribute field must not end with: :values.',
    'doesnt_start_with' => 'The :attribute field must not start with: :values.',
    'email' => 'The :attribute field must be a valid email address.',
    'ends_with' => 'The :attribute field must end with one of the following: :values.',
    'enum' => 'The selected :attribute is invalid.',
    'exists' => 'The selected :attribute is invalid.',
    'extensions' => 'The :attribute field must have one of the following extensions: :values.',
    'file' => 'The :attribute field must be a file.',
    'filled' => 'The :attribute field must not be empty.',

    'gt' => [
        'array' => 'The :attribute field must contain more than :value items.',
        'file' => 'The :attribute field must be greater than :value kilobytes.',
        'numeric' => 'The :attribute field must be greater than :value.',
        'string' => 'The :attribute field must be greater than :value characters.',
    ],

    'gte' => [
        'array' => 'The :attribute field must contain at least :value items.',
        'file' => 'The :attribute field must be greater than or equal to :value kilobytes.',
        'numeric' => 'The :attribute field must be greater than or equal to :value.',
        'string' => 'The :attribute field must be at least :value characters.',
    ],

    'image' => 'The :attribute field must be an image.',
    'in' => 'The selected :attribute is invalid.',
    'in_array' => 'The :attribute field must exist in :other.',
    'integer' => 'The :attribute field must be an integer.',
    'ip' => 'The :attribute field must be a valid IP address.',
    'json' => 'The :attribute field must be a valid JSON string.',
    'lowercase' => 'The :attribute field must be lowercase.',

    'lt' => [
        'array' => 'The :attribute field must contain fewer than :value items.',
        'file' => 'The :attribute field must be less than :value kilobytes.',
        'numeric' => 'The :attribute field must be less than :value.',
        'string' => 'The :attribute field must be shorter than :value characters.',
    ],

    'lte' => [
        'array' => 'The :attribute field must not contain more than :value items.',
        'file' => 'The :attribute field must be less than or equal to :value kilobytes.',
        'numeric' => 'The :attribute field must be less than or equal to :value.',
        'string' => 'The :attribute field must not exceed :value characters.',
    ],

    'max' => [
        'array' => 'The :attribute field must not contain more than :max items.',
        'file' => 'The :attribute field must not exceed :max kilobytes.',
        'numeric' => 'The :attribute field must not be greater than :max.',
        'string' => 'The :attribute field must not exceed :max characters.',
    ],

    'max_digits' => 'The :attribute field must not have more than :max digits.',
    'mimes' => 'The :attribute field must be a file of type: :values.',
    'mimetypes' => 'The :attribute field must be a file of type: :values.',

    'min' => [
        'array' => 'The :attribute field must contain at least :min items.',
        'file' => 'The :attribute field must be at least :min kilobytes.',
        'numeric' => 'The :attribute field must be at least :min.',
        'string' => 'The :attribute field must be at least :min characters.',
    ],

    'min_digits' => 'The :attribute field must have at least :min digits.',
    'missing' => 'The :attribute field must not be present.',
    'multiple_of' => 'The :attribute field must be a multiple of :value.',
    'not_in' => 'The selected :attribute is invalid.',
    'not_regex' => 'The :attribute field format is invalid.',
    'numeric' => 'The :attribute field must be a number.',

    'password' => [
        'letters' => 'The :attribute field must contain at least one letter.',
        'mixed' => 'The :attribute field must contain at least one uppercase and one lowercase letter.',
        'numbers' => 'The :attribute field must contain at least one number.',
        'symbols' => 'The :attribute field must contain at least one symbol.',
        'uncompromised' => 'The given :attribute has appeared in a data breach. Please choose a different :attribute.',
    ],

    'present' => 'The :attribute field must be present.',
    'prohibited' => 'The :attribute field is prohibited.',
    'regex' => 'The :attribute field format is invalid.',
    'required' => 'The :attribute field is required.',
    'required_array_keys' => 'The :attribute field must contain entries for: :values.',
    'required_if' => 'The :attribute field is required when :other is :value.',
    'required_unless' => 'The :attribute field is required unless :other is in :values.',
    'required_with' => 'The :attribute field is required when :values is present.',
    'required_with_all' => 'The :attribute field is required when :values are present.',
    'required_without' => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same' => 'The :attribute field must match :other.',

    'size' => [
        'array' => 'The :attribute field must contain :size items.',
        'file' => 'The :attribute field must be :size kilobytes.',
        'numeric' => 'The :attribute field must be :size.',
        'string' => 'The :attribute field must be :size characters.',
    ],

    'starts_with' => 'The :attribute field must start with one of the following: :values.',
    'string' => 'The :attribute field must be a string.',
    'timezone' => 'The :attribute field must be a valid timezone.',
    'unique' => 'The :attribute has already been taken.',
    'uploaded' => 'The :attribute failed to upload.',
    'uppercase' => 'The :attribute field must be uppercase.',
    'url' => 'The :attribute field must be a valid URL.',
    'ulid' => 'The :attribute field must be a valid ULID.',
    'uuid' => 'The :attribute field must be a valid UUID.',

    'custom' => [
        'email' => [
            'unique' => 'This email address is already registered. Would you like to log in?',
        ],
        'eduverse' => [
                'review' => [
                    'rating' => [
                        'required' => 'Please select a star rating.',
                    ],
                ],
                'refund' => [
                    'confirm' => [
                        'accepted' => 'Please confirm that access to the course should be revoked.',
                    ],
                ],
                'banner' => [
                    'link' => [
                        'regex' => 'The link must start with / (internal page) or http(s)://.',
                    ],
                    'image' => [
                        'dimensions' => 'The banner image must be at least 1200×400 px.',
                    ],
                ],
                'category' => [
                    'slug' => [
                        'unique' => 'This URL slug is already used by another category.',
                    ],
                    'parent_id' => [
                        'exists' => 'Only a root category can be selected as a parent (maximum 2 levels).',
                    ],
                ],
                'coupon' => [
                    'code' => [
                        'regex' => 'The code may contain only uppercase unaccented letters, numbers, hyphens, or underscores.',
                    ],
                    'value' => [
                        'max_percent' => 'Percentage discounts cannot exceed 100%.',
                        'max_amount' => 'The discount amount is too large.',
                    ],
                    'max_discount' => [
                        'prohibited' => 'A maximum discount can only be set for percentage coupons.',
                    ],
                    'max_uses' => [
                        'gte' => 'The maximum number of uses cannot be lower than the number already used.',
                    ],
                    'expires_at' => [
                        'after_start' => 'The expiration date must be after the start date.',
                        'after_future' => 'The expiration date must be in the future.',
                    ],
                ],
                'course_detail' => [
                    'what_you_learn' => [
                        'min' => 'Provide at least 3 learning outcomes.',
                    ],
                ],
                'course_basic' => [
                    'intro_video' => [
                        'regex' => 'The introduction video must be a YouTube link or an 11-character video ID.',
                    ],
                    'thumbnail' => [
                        'dimensions' => 'The course thumbnail must be at least 640×360 px (16:9 aspect ratio).',
                    ],
                ],
                'question' => [
                    'answers' => [
                        'min' => 'Provide at least 2 answers.',
                        'distinct' => 'Answers must be unique.',
                    ],
                    'correct' => [
                        'required' => 'Please select the correct answer.',
                        'lt' => 'The correct answer selection is invalid.',
                    ],
                ],
                'ai_quiz' => [
                    'answers' => [
                        'required' => 'Answers cannot be empty.',
                        'distinct' => 'Answers within a question must be unique.',
                    ],
                    'question' => [
                        'required' => 'The question content is required.',
                    ],
                ],
                'course_pricing' => [
                    'sale_price' => [
                        'lt' => 'The sale price must be lower than the regular price.',
                    ],
                ],
                'lesson' => [
                    'video_url' => [
                        'regex' => 'The YouTube URL is invalid.',
                    ],
                    'video_file' => [
                        'max' => 'The video file must not exceed 500 MB.',
                    ],
                    'attachment' => [
                        'max' => 'The attachment must not exceed 20 MB.',
                    ],
                ],
                'instructor_application' => [
                    'agree' => [
                        'accepted' => 'Please confirm that the teaching content is your own.',
                    ],
                ],
            ],
    ],

    // Human-readable field names
    'attributes' => [
        'name' => 'full name',
        'email' => 'email address',
        'password' => 'password',
        'password_confirmation' => 'password confirmation',
        'current_password' => 'current password',
        'phone' => 'phone number',
        'avatar' => 'profile picture',
        'headline' => 'headline',
        'bio' => 'biography',
        'title' => 'title',
        'slug' => 'slug',
        'category_id' => 'category',
        'thumbnail' => 'thumbnail',
        'intro_video' => 'introductory video',
        'short_description' => 'short description',
        'description' => 'description',
        'what_you_learn' => 'learning outcomes',
        'requirements' => 'requirements',
        'level' => 'level',
        'price' => 'price',
        'sale_price' => 'sale price',
        'content' => 'content',
        'rating' => 'rating',
        'comment' => 'comment',
        'code' => 'code',
        'value' => 'value',
        'expires_at' => 'expiration date',
        'starts_at' => 'start date',
        'max_uses' => 'maximum uses',
        'expertise' => 'expertise',
        'experience' => 'experience',
        'reject_reason' => 'rejection reason',
        'q' => 'keyword',
        'note_content' => 'note content',
        'timestamp' => 'timestamp',
        'banner_title' => 'title',
        'banner_subtitle' => 'subtitle',
        'link' => 'link',
        'button_text' => 'button text',
        'image' => 'image',
        'category_name' => 'category name',
        'parent_id' => 'parent category',
        'coupon_code' => 'coupon code',
        'type' => 'type',
        'max_discount' => 'maximum discount',
        'min_order' => 'minimum order',
        'section_title' => 'section title',
        'language' => 'language',
        'answer' => 'answer',
        'correct_answer' => 'correct answer',
        'explanation' => 'explanation',
        'sale_ends_at' => 'promotion end date',
        'section_id' => 'section',
        'video_source' => 'video source',
        'video_url' => 'YouTube URL',
        'video_file' => 'video file',
        'duration_minutes' => 'duration',
        'transcript' => 'transcript',
        'attachment' => 'attachment',
        'pass_score' => 'passing score',
        'time_limit' => 'time limit',
        'cv_url' => 'CV / profile URL',
        'rejection_note' => 'reason',
        'rejection_reason' => 'reason',
        'learning_outcome' => 'learning outcome',
        'question_content' => 'question content',
        'course_title' => 'course title',
        'lesson_title' => 'lesson title',
        'lesson_type' => 'lesson type',
        'section' => 'section',
        'duration' => 'duration',
        'site_name' => 'website name',
        'site_tagline' => 'website tagline',
        'site_description' => 'website description (SEO)',
        'contact_email' => 'support email',
        'contact_phone' => 'support phone number',
        'contact_address' => 'contact address',
        'facebook_url' => 'Facebook URL',
        'youtube_url' => 'YouTube URL',
        'tiktok_url' => 'TikTok URL',
        'instructor_revenue_share' => 'instructor revenue share (%)',
    ],
];