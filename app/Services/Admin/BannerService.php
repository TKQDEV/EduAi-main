<?php

namespace App\Services\Admin;

use App\Models\Banner;
use App\Repositories\Contracts\BannerRepositoryInterface;
use App\Services\CourseManagementService;
use App\Support\CatalogCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Nghiệp vụ banner trang chủ: thêm/sửa/xoá, bật tắt, sắp xếp thứ tự hiển thị.
 */
class BannerService
{
    public function __construct(
        private readonly BannerRepositoryInterface $banners,
        private readonly CourseManagementService $files,
    ) {}

    /** @return Collection<int, Banner> */
    public function list(): Collection
    {
        return $this->banners->allOrdered();
    }

    /** Banner mới luôn nằm cuối danh sách. @param  array<string, mixed>  $data */
    public function create(array $data, UploadedFile $image): Banner
    {
        $data['image'] = $this->files->storeFile($image, 'banners');
        $data['sort_order'] = $this->banners->maxSortOrder() + 1;

        /** @var Banner */
        return $this->banners->create($data);
    }

    /** Không chọn ảnh mới thì giữ ảnh cũ. @param  array<string, mixed>  $data */
    public function update(Banner $banner, array $data, ?UploadedFile $image): Banner
    {
        if ($image) {
            $data['image'] = $this->files->storeFile($image, 'banners', $banner->image);
        }

        /** @var Banner */
        return $this->banners->update($banner, $data);
    }

    public function toggle(Banner $banner): Banner
    {
        /** @var Banner */
        return $this->banners->update($banner, ['is_active' => ! $banner->is_active]);
    }

    public function delete(Banner $banner): void
    {
        $this->files->deleteFile($banner->image);
        $this->banners->delete($banner);
    }

    /** @param  list<int>  $ids  id banner theo thứ tự mới */
    public function reorder(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            foreach (array_values($ids) as $i => $id) {
                $this->banners->updateSortOrder($id, $i + 1);
            }
        });
        CatalogCache::flush();
    }
}
