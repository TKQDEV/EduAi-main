<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Giai đoạn 3: trang chủ, danh sách khoá học + bộ lọc, chi tiết khoá học, hồ sơ giảng viên.
 */
class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_featured_courses(): void
    {
        $course = Course::factory()->featured()->create(['title' => 'Khoá học nổi bật ABC']);

        $this->get('/')->assertOk()->assertSee($course->title);
        // Lần 2 đọc từ cache
        $this->get('/')->assertOk()->assertSee($course->title);
    }

    public function test_course_list_only_shows_published_courses(): void
    {
        $published = Course::factory()->create(['title' => 'Khoá đã xuất bản']);
        $draft = Course::factory()->draft()->create(['title' => 'Khoá bản nháp']);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
    }

    public function test_course_list_filters_by_keyword_price_and_level(): void
    {
        $python = Course::factory()->free()->create(['title' => 'Python cho người mới', 'level' => 'beginner']);
        $react = Course::factory()->create(['title' => 'ReactJS nâng cao', 'level' => 'advanced', 'price' => 500000]);

        $this->get(route('courses.index', ['q' => 'python']))->assertOk()
            ->assertSee($python->title)->assertDontSee($react->title);

        $this->get(route('courses.index', ['price' => 'free']))->assertOk()
            ->assertSee($python->title)->assertDontSee($react->title);

        $this->get(route('courses.index', ['level' => ['advanced']]))->assertOk()
            ->assertSee($react->title)->assertDontSee($python->title);
    }

    public function test_invalid_filters_are_ignored(): void
    {
        Course::factory()->create();

        $this->get('/courses?sort=hack&level[]=x&rating=99&category=abc')->assertOk();
    }

    public function test_category_page_includes_child_category_courses(): void
    {
        $root = Category::factory()->create(['name' => 'Lập trình', 'slug' => 'lap-trinh']);
        $child = Category::factory()->create(['name' => 'Backend', 'slug' => 'backend', 'parent_id' => $root->id]);
        $course = Course::factory()->create(['category_id' => $child->id, 'title' => 'Khoá Backend']);

        $this->get(route('categories.show', $root))->assertOk()->assertSee($course->title);
    }

    public function test_course_detail_page(): void
    {
        $course = Course::factory()->create();

        $this->get(route('courses.show', $course))->assertOk()->assertSee($course->title);
        $this->get('/courses/khong-ton-tai')->assertNotFound();
    }

    public function test_unpublished_course_is_only_visible_to_owner_and_admin(): void
    {
        $course = Course::factory()->draft()->create();

        $this->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs(User::factory()->create())->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($course->instructor)->get(route('courses.show', $course))->assertOk();
        $this->actingAs(User::factory()->admin()->create())->get(route('courses.show', $course))->assertOk();
    }

    public function test_instructor_profile_page(): void
    {
        $course = Course::factory()->create();

        $this->get(route('instructors.show', $course->instructor))->assertOk()->assertSee($course->title);
        $this->get(route('instructors.show', User::factory()->create()))->assertNotFound();
    }
}
