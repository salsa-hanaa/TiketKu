<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventCategoryModel;

/** Kategori acara (FR-012) - khusus Super Admin. */
class CategoryController extends BaseController
{
    public function index()
    {
        $edit = $this->request->getGet('edit') ? model(EventCategoryModel::class)->find((int) $this->request->getGet('edit')) : null;
        return $this->render('admin/categories', [
            'title'      => 'Kategori Acara',
            'categories' => model(EventCategoryModel::class)
                ->select('event_categories.*, (SELECT COUNT(*) FROM events WHERE events.category_id = event_categories.id AND events.deleted_at IS NULL) AS total', false)
                ->findAll(),
            'edit'       => $edit,
        ]);
    }

    public function create()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        model(EventCategoryModel::class)->find($id) ?? $this->notFound();
        return $this->save($id);
    }

    public function delete(int $id)
    {
        if (db_connect()->table('events')->where('category_id', $id)->where('deleted_at', null)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Kategori masih dipakai oleh acara.');
        }
        model(EventCategoryModel::class)->delete($id);
        log_activity('category.delete', "Menghapus kategori #{$id}");
        return redirect()->to('/admin/categories')->with('success', 'Kategori dihapus.');
    }

    private function save(?int $id)
    {
        $rules = [
            'category_name' => 'required|max_length[100]|is_unique[event_categories.category_name,id,' . ($id ?? 0) . ']',
            'icon'          => 'permit_empty|regex_match[/^bi-[a-z0-9-]+$/]',
            'description'   => 'permit_empty|max_length[500]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $name = trim((string) $this->request->getPost('category_name'));
        $data = [
            'category_name' => $name,
            'slug'          => url_title($name, '-', true),
            'icon'          => $this->request->getPost('icon') ?: 'bi-calendar-event',
            'description'   => $this->request->getPost('description') ?: null,
        ];
        $id ? model(EventCategoryModel::class)->update($id, $data) : model(EventCategoryModel::class)->insert($data);
        log_activity('category.save', "Menyimpan kategori {$name}");

        return redirect()->to('/admin/categories')->with('success', 'Kategori disimpan.');
    }
}
