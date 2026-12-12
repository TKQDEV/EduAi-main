<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Legacy keys - keep compatibility with the current AI Advisor
    |--------------------------------------------------------------------------
    */
    'title' => 'AI Assistant',
    'online' => 'Online',
    'online_detail' => 'Responding in seconds',
    'new_chat' => 'New conversation',
    'close' => 'Close',
    'dismiss' => 'Dismiss greeting',
    'message' => 'Message',
    'placeholder' => 'Type your question...',
    'enter_to_send' => 'Press Enter to send',
    'send' => 'Send',
    'open_chat' => 'Open AI assistant chat',
    'thinking' => 'Thinking',
    'warning' => 'AI may provide inaccurate information. Please verify important information.',
    'teaser_title' => 'Need help with your learning?',
    'teaser_description' => 'Let AI help you find suitable courses and answer your questions.',
    'teaser_action' => 'Chat now',
    'busy' => 'The AI assistant is busy. Please try again in a few minutes.',
    'session_expired' => 'Your session has expired. Please reload the page and try again.',
    'course_writer_filled' => 'AI-suggested content has been inserted. Please review, edit, and save it.',
    'greeting' => 'Hello! 👋 I am **:site AI Assistant**. I can help you find courses, plan your learning path, and answer your questions. What would you like to explore?',
    'suggestions' => [
        'I am new to programming. What should I learn first?',
        'Explain what an API is for a beginner',
        'Which design courses are free?',
        'How can I get a certificate?',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common - shared AI interface
    |--------------------------------------------------------------------------
    */
    'common' => [
        'title' => 'AI Assistant',
        'online' => 'Online',
        'loading' => 'Loading...',
        'thinking' => 'AI is thinking...',
        'generating' => 'AI is generating content...',
        'send' => 'Send',
        'submit' => 'Confirm',
        'cancel' => 'Cancel',
        'close' => 'Close',
        'retry' => 'Try again',
        'clear' => 'Clear',
        'reset' => 'Reset',
        'save' => 'Save',
        'copy' => 'Copy',
        'copied' => 'Copied',
        'error' => 'Something went wrong. Please try again.',
        'busy' => 'The AI assistant is busy. Please try again in a few minutes.',
        'session_expired' => 'Your session has expired. Please reload the page and try again.',
        'warning' => 'AI-generated content may be inaccurate. Please review it before use.',
        'required' => 'Please fill in the required information.',
        'no_result' => 'No results yet.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tutor - AI learning assistant
    |--------------------------------------------------------------------------
    */
    'tutor' => [
        'title' => 'AI Learning Assistant',
        'subtitle' => 'Ask anything about the lesson “:lesson”.',
        'placeholder' => 'Type your question... (Enter to send, Shift+Enter for a new line)',
        'greeting' => 'Hello! How can I help you?',
        'send' => 'Send question',
        'thinking' => 'The assistant is responding',
        'empty' => 'Ask a question to start the conversation.',
        'new_chat' => 'New conversation',
        'input_label' => 'Question for the assistant',
        'clear_confirm' => 'Are you sure you want to clear this conversation?',
        'error' => 'Unable to send your question. Please try again.',
        'warning' => 'The assistant only answers questions about this lesson. AI-generated responses may not be fully accurate.',

        'suggestions' => [
            'Summarize this lesson',
            'Explain it more simply',
            'Give me an example',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Summary - AI lesson summaries
    |--------------------------------------------------------------------------
    */
    'summary' => [
        'title' => 'AI Lesson Summary',
        'subtitle' => 'Let AI help you understand the key points.',
        'generate' => 'Generate summary',
        'regenerate' => 'Regenerate summary',
        'generating' => 'Summarizing the lesson...',
        'loading' => 'Loading summary...',
        'content_title' => 'Summary',
        'empty' => 'No summary available yet. Click the button below to generate one.',
        'success' => 'Summary generated successfully.',
        'error' => 'Unable to generate the summary. Please try again.',
        'warning' => 'This summary was generated automatically. Please compare it with the lesson content.',
        'heading' => 'AI lesson summary',
        'description' => 'AI reads the lesson content and transcript to create a summary, key points, and flashcards for quick review.',
        'retry' => 'Try again',
        'unavailable_title' => 'Summary unavailable',
        'unavailable_description' => 'This lesson does not have enough text content or transcript for AI summarization.',
        'generating_aria' => 'Generating summary',
        'summary_label' => 'Summary',
        'key_points' => 'Key points',
        'flashcards' => 'Review flashcards',
        'flip_hint' => 'Click a card to flip it',
        'question' => 'Question',
        'answer' => 'Answer',
        'aria_front' => 'Card front. Click to view the answer.',
        'aria_back' => 'Card back. Click to flip it over.',
        'previous' => 'Previous',
        'next' => 'Next',
        'disclaimer' => 'AI-generated content based on the lesson may not be completely accurate. Please compare it with the lesson material.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Quiz - AI quiz generation
    |--------------------------------------------------------------------------
    */
    'quiz' => [
        'title' => 'AI Question Generator',
        'subtitle' => 'Generate multiple-choice questions based on course content.',
        'generate' => 'Generate questions',
        'regenerate' => 'Regenerate questions',
        'generating' => 'AI is generating questions...',
        'question_count' => 'Number of questions',
        'difficulty' => 'Difficulty',
        'difficulty_easy' => 'Easy',
        'difficulty_medium' => 'Medium',
        'difficulty_hard' => 'Hard',
        'topic' => 'Topic',
        'topic_placeholder' => 'Enter a question topic...',
        'instructions' => 'Additional instructions',
        'instructions_placeholder' => 'Enter any additional instructions...',
        'preview' => 'Preview questions',
        'answer' => 'Answer',
        'explanation' => 'Explanation',
        'save' => 'Save questions',
        'saving' => 'Saving questions...',
        'success' => 'Questions generated successfully.',
        'error' => 'Unable to generate questions. Please try again.',
        'empty' => 'No questions have been generated yet.',
        'warning' => 'Please review the questions and answers before saving.',
        'open' => 'Generate with AI',
        'chapter_source' => 'Source: lesson content and transcripts in chapter “:section”.',
        'notes_label' => 'Additional notes / reference content',
        'optional' => '(optional)',
        'notes_placeholder' => 'e.g. Focus on Eloquent relationships, or paste lesson content if lessons do not have descriptions or transcripts.',
        'loading_detail' => 'AI is preparing questions. This usually takes 10–30 seconds...',
        'preview_instruction' => 'Review each question: edit the content, select the correct answer, and deselect questions you do not want to use.',
        'include_question' => 'Include question :number',
        'question_number' => 'Question :number',
        'correct_answer_aria' => 'Correct answer :letter',
        'disclaimer' => 'AI-generated questions may contain errors. Please review them carefully before saving.',
        'change_options' => 'Change options',
        'use_selected' => 'Use :count selected questions',
    ],

    /*
    |--------------------------------------------------------------------------
    | Writer - AI course content writer
    |--------------------------------------------------------------------------
    */
    'writer' => [
        'title' => 'AI Course Content Writer',
        'subtitle' => 'Use AI to generate content suggestions for your course.',
        'generate' => 'Generate content with AI',
        'regenerate' => 'Regenerate content',
        'generating' => 'AI is drafting the content...',
        'course_title' => 'Course title',
        'course_title_placeholder' => 'Enter the course title...',
        'description' => 'Course description',
        'description_placeholder' => 'Enter the course description...',
        'requirements' => 'Prerequisites',
        'requirements_placeholder' => 'Enter the required knowledge or skills...',
        'objectives' => 'Learning objectives',
        'objectives_placeholder' => 'Enter the learning objectives...',
        'audience' => 'Target audience',
        'audience_placeholder' => 'Enter the target audience...',
        'apply' => 'Use this content',
        'success' => 'AI-suggested content has been inserted. Please review, edit, and save it.',
        'error' => 'Unable to generate content. Please try again.',
        'warning' => 'Review and edit AI-generated content before publishing your course.',
        'banner_title' => 'Write course content with AI',
        'banner_description' => 'Enter a few key points and AI will draft the course description, learning outcomes, and prerequisites for you to review.',
        'open_button' => 'Write with AI',
        'modal_title' => 'Write course content',
        'course_title_label' => 'Title:',
        'key_points_label' => 'Course key points',
        'key_points_placeholder' => 'e.g. For beginners; learn Laravel 12 from the basics; build a blog and REST API; deploy to a VPS...',
        'loading_label' => 'Writing...',
        'description_heading' => 'Detailed description',
        'learning_outcomes_heading' => 'What you will learn',
        'requirements_heading' => 'Requirements',
        'step_one_heading' => 'Suggestions for step 1',
        'short_description_label' => 'Short description:',
        'seo_description_label' => 'SEO description:',
        'copy_short_description_button' => 'Copy short description',
        'copied_short_description_toast' => 'Short description copied',
        'disclaimer' => 'AI-generated content: review it and make sure it accurately describes your course.',
        'generate_button' => 'Generate content',
        'regenerate_button' => 'Regenerate',
        'apply_button' => 'Use this content',
        'content_applied' => 'AI-suggested content has been inserted into the form. Review and edit it before saving.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Messages - AI interface notifications
    |--------------------------------------------------------------------------
    */
    'messages' => [
        'network_error' => 'Unable to connect to the server. Please check your network connection.',
        'request_error' => 'Unable to process your request. Please try again.',
        'empty_response' => 'AI did not return any content. Please try again.',
        'rate_limit' => 'You have sent too many requests. Please wait a moment and try again.',
        'unauthorized' => 'You are not authorized to perform this action.',
        'validation_error' => 'The submitted information is invalid. Please check it again.',
    ],
];
