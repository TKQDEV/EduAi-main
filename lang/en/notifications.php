<?php

return [
    'title' => 'Notifications',
    'breadcrumb' => 'Notifications',
    'mark_all_read' => 'Mark all as read',
    'fallback_title' => 'Notification',
    'unread' => 'Unread',

    'empty' => [
        'title' => 'No notifications yet',
        'description' => 'Updates about orders, questions, courses, and certificates will appear here.',
    ],

    'messages' => [
        'all_read' => 'All notifications have been marked as read.',
    ],

    'events' => [
        'order_paid' => [
            'title' => 'Payment successful',
            'message' => 'Order :code (:count courses, :amount) has been confirmed. Happy learning!',
        ],
        'certificate_issued' => [
            'title' => 'You have received a certificate',
            'message' => 'Congratulations on completing the course “:course”.',
        ],
        'course_approved' => [
            'title' => 'Your course “:course” has been approved 🎉',
            'message' => 'Your course has been approved and is now visible to students.',
        ],
        'course_rejected' => [
            'title' => 'Your course “:course” was not approved',
            'message' => 'Reason: :reason',
        ],
        'course_unpublished' => [
            'title' => 'Your course “:course” has been unpublished',
            'message' => 'The course is no longer listed for sale; existing students can continue learning.',
        ],
        'course_submitted' => [
            'title' => 'A new course is waiting for review',
            'message' => '“:course” by :instructor is waiting for an administrator to review it.',
        ],
        'instructor_request_submitted' => [
            'title' => ':name wants to become an instructor',
            'message' => 'Expertise: :expertise',
        ],
        'instructor_approved' => [
            'title' => 'You are now an instructor 🎉',
            'message' => 'Start creating your first course today.',
        ],
        'instructor_rejected' => [
            'title' => 'Your instructor application was not approved',
            'message' => 'Reason: :reason',
        ],
        'new_question' => [
            'title' => ':name asked a question',
            'message' => '“:excerpt” — lesson “:lesson”.',
        ],
        'question_replied' => [
            'title' => ':name replied to your question',
            'message' => '“:excerpt” — lesson “:lesson”.',
        ],
    ],

    'mail' => [
        'greeting' => 'Hello :name!',
        'certificate' => [
            'subject' => '[EduVerse] Congratulations! You earned a certificate for “:course”',
            'body' => 'You have successfully completed **:course** and earned a course completion certificate.',
            'code' => 'Verification code: :code',
            'action' => 'View certificate',
            'verify' => 'Share this public verification link with an employer: :url',
        ],
        'course_review' => [
            'approved_subject' => 'Your course has been approved',
            'result_subject' => 'Course review result',
            'approved_body' => 'Your course **:course** has been approved and is now visible to students on :site.',
            'approved_action' => 'View course page',
            'approved_footer' => 'We wish your course every success!',
            'unpublished_body' => 'Your course **:course** has been unpublished from the marketplace. Existing students can continue learning.',
            'rejected_body' => 'Your course **:course** does not yet meet the requirements for publication.',
            'reason' => 'Reason: :reason',
            'edit_action' => 'Edit course',
            'resubmit' => 'After making changes, you can submit it for review again.',
        ],
        'instructor_request' => [
            'approved_subject' => 'Welcome to the instructor community!',
            'approved_body' => 'Your instructor application has been approved. You can now create and sell courses on :site.',
            'approved_action' => 'Create your first course',
            'rejected_subject' => 'Instructor application result',
            'rejected_body' => 'Unfortunately, your instructor application was not approved.',
            'reason' => 'Reason: :reason',
            'reapply_action' => 'Submit another application',
        ],
        'order_paid' => [
            'subject' => '[EduVerse] Payment confirmation for order :code',
        ],
    ],
];