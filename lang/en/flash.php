<?php

return [
    'common' => [
        'close' => 'Close notification',
    ],
    'locale' => [
        'updated' => 'Language changed to :language.',
    ],
    'auth' => [
        'registered' => 'Registration successful! Please check your email to verify your account.',
        'welcome' => 'Welcome, :name!',
    ],
    'status' => [
        'profile_updated' => 'Your profile has been updated.',
        'password_updated' => 'Your password has been changed.',
        'verification_link_sent' => 'A new verification email has been sent.',
    ],
    'roles' => [
        'admin' => 'Administrator',
        'instructor' => 'Instructor',
        'student' => 'Student',
    ],
    'admin' => [
        'ai' => [
            'review_unflagged' => 'The review flag has been removed.',
            'comment_unflagged' => 'The comment flag has been removed.',
            'comment_deleted' => 'The violating comment has been deleted.',
        ],
        'banners' => [
            'reorder_saved' => 'Banner order saved.',
            'created' => 'Banner created.',
            'updated' => 'Banner updated.',
            'enabled' => 'The banner is now visible.',
            'disabled' => 'The banner has been hidden.',
            'deleted' => 'Banner deleted.',
        ],
        'categories' => [
            'created' => 'Category created.',
            'updated' => 'Category “:name” updated.',
            'deleted' => 'Category “:name” deleted.',
        ],
        'coupons' => [
            'created' => 'Coupon :code created.',
            'updated' => 'Coupon :code updated.',
            'enabled' => 'Coupon :code activated.',
            'disabled' => 'Coupon :code deactivated.',
            'deleted' => 'Coupon :code deleted.',
            'used_cannot_delete' => 'Coupon :code has been used in an order, so it can only be deactivated, not deleted.',
        ],
        'courses' => [
            'approved' => 'Course “:title” approved and published.',
            'feedback_sent' => 'Feedback sent to the instructor.',
            'featured' => 'Course added to featured courses.',
            'unfeatured' => 'Course removed from featured courses.',
        ],
        'instructor_requests' => [
            'approved' => ':name is now an instructor.',
            'rejected' => 'The application from :name was rejected.',
        ],
        'orders' => [
            'refunded' => 'Order #:code has been refunded and course access revoked.',
        ],
        'reviews' => [
            'hidden' => 'Review hidden. The course average rating has been recalculated.',
            'visible' => 'Review is visible again.',
            'deleted' => 'Review deleted.',
        ],
        'settings' => [
            'saved' => 'Settings saved.',
        ],
        'users' => [
            'role_updated' => ':name’s role has been changed to “:role”.',
            'locked' => 'Account :name has been locked.',
            'unlocked' => 'Account :name has been unlocked.',
        ],
    ],
    'become_instructor' => [
        'pending' => 'You already have an application awaiting review.',
        'submitted' => 'Your application has been submitted. We will respond within 1–3 business days.',
    ],
    'instructor' => [
        'ai_questions_added' => ':count AI-suggested questions have been added.',
        'courses' => [
            'draft_created' => 'Course draft created. Continue adding the course details.',
            'saved' => 'Changes saved.',
            'deleted' => 'Course “:title” deleted.',
            'submitted' => 'Course submitted for admin review. You will be notified when a decision is made.',
            'withdrawn' => 'Review request withdrawn. The course is now a draft.',
        ],
        'curriculum' => [
            'section_created' => 'New section added.',
            'section_renamed' => 'Section renamed.',
            'section_deleted' => 'Section “:title” deleted.',
            'lesson_created' => 'Lesson “:title” added.',
            'lesson_updated' => 'Lesson updated.',
            'lesson_deleted' => 'Lesson “:title” deleted.',
            'quiz_created' => 'Quiz lesson created. Add questions to this lesson.',
            'reorder_saved' => 'Course curriculum order saved.',
        ],
        'questions' => [
            'created' => 'Question added.',
            'updated' => 'Question updated.',
            'deleted' => 'Question deleted.',
            'reorder_saved' => 'Question order saved.',
            'answer_sent' => 'Your reply has been sent to :name.',
        ],
    ],
    'student' => [
        'comments' => [
            'question_sent' => 'Your question has been sent. The instructor will respond soon.',
            'reply_sent' => 'Your reply has been sent.',
            'deleted' => 'Deleted.',
        ],
        'notes' => [
            'saved' => 'Note saved.',
            'updated' => 'Note updated.',
            'deleted' => 'Note deleted.',
        ],
        'enrollment' => [
            'success' => 'Enrollment successful! You can start learning now.',
        ],
        'quiz' => [
            'expired' => 'The time allowed for this quiz has expired.',
            'late_submission' => 'The submission was late and will not be scored.',
        ],
        'reviews' => [
            'created' => 'Thank you for reviewing this course!',
            'updated' => 'Your review has been updated.',
            'deleted' => 'Review deleted.',
        ],
    ],
    'errors' => [
        'course_cannot_delete' => 'A course with enrolled students cannot be deleted. You can hide it by contacting an administrator.',
        'category_has_children' => 'Delete or move the child categories first.',
        'category_has_courses' => 'This category contains courses and cannot be deleted.',
        'order_not_refundable' => 'Only paid orders can be refunded.',
        'course_status_changed' => 'The course status has changed. Please reload the page.',
        'instructor_request_processed' => 'This application has already been processed.',
        'course_incomplete' => 'The course is not ready for review. Please complete the remaining requirements.',
        'curriculum_reorder' => 'The submitted order does not match the current curriculum. Please reload the page.',
        'questions_reorder' => 'The submitted order does not match the current question list. Please reload the page.',
        'ai_course_content_missing' => 'This chapter does not contain enough lesson content for AI question generation. Add reference material in the “Additional notes” field.',
        'ai_invalid_questions' => 'AI could not create valid questions. Please try again.',
        'ai_invalid_correct_answer' => 'Question :number has an invalid correct answer.',
        'advisor_rate_limited' => 'You have asked many questions in the last hour. Please try again later.',
        'locale_unavailable' => 'This language does not exist or is not enabled.',
        'locale_not_installed' => 'This language has not been installed.',
        'locale_missing' => 'This language does not exist.',
        'locale_default_cannot_disable' => 'The default language cannot be disabled. Select another default language first.',
        'locale_default_must_be_active' => 'Only an enabled language can be selected as the default.',
        'translation_key_exists' => 'This translation key already exists.',
        'google_not_configured' => 'Google sign-in is not configured (GOOGLE_CLIENT_ID is missing from .env).',
        'google_failed' => 'Unable to sign in with Google. Please try again.',
        'ai_conversation_forbidden' => 'You are not allowed to access this conversation.',
        'ai_rate_limited' => 'You have asked :count questions in the last hour. Please try again in :minutes minutes.',
    ],
];
