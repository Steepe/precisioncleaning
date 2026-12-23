<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AdminController;
use App\Models\MediaAssetModel;

abstract class CrudController extends AdminController
{
    abstract protected function module(): array;

    /**
     * Media assets for image-picker fields.
     *
     * @return list<array<string, mixed>>
     */
    protected function mediaAssets(): array
    {
        return model(MediaAssetModel::class)->orderBy('created_at', 'DESC')->findAll();
    }

    public function index()
    {
        $module = $this->module();
        $this->requirePermission($module['permission']);

        $model = model($module['model']);
        $records = $model->orderBy($module['orderBy'] ?? 'sort_order ASC, id DESC')->findAll();

        return $this->render('admin/crud/index', [
            'module'  => $module,
            'records' => $records,
        ], $module['title']);
    }

    public function create()
    {
        $module = $this->module();
        $this->requirePermission($module['permission']);

        if (($module['readOnly'] ?? false) === true) {
            return redirect()->to(site_url($module['redirect'] ?? 'admin/dashboard'));
        }

        return $this->render('admin/crud/form', [
            'module'      => $module,
            'record'      => [],
            'mode'        => 'create',
            'mediaAssets' => $this->mediaAssets(),
        ], 'Create ' . $module['title']);
    }

    public function store()
    {
        $module = $this->module();
        $this->requirePermission($module['permission']);

        if (($module['readOnly'] ?? false) === true) {
            return redirect()->to(site_url($module['redirect'] ?? 'admin/dashboard'));
        }

        $rules = $this->rulesFor($module['fields']);
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->payloadFor($module['fields']);
        $payload['updated_by'] = auth()->id();

        $model = model($module['model']);
        $id = $model->insert($payload, true);

        service('auditLogger')->record($module['title'], $module['entity'] ?? $module['title'], $id, 'created', [], $payload);

        return redirect()->to(site_url($module['redirect'] ?? ('admin/' . $module['slug'])))->with('success', $module['title'] . ' created.');
    }

    public function edit(int $id)
    {
        $module = $this->module();
        $this->requirePermission($module['permission']);

        if (($module['readOnly'] ?? false) === true) {
            return redirect()->to(site_url($module['redirect'] ?? 'admin/dashboard'));
        }

        $record = model($module['model'])->find($id);
        if (! $record) {
            return redirect()->to(site_url($module['redirect'] ?? ('admin/' . $module['slug'])))->with('error', 'Record not found.');
        }

        return $this->render('admin/crud/form', [
            'module'      => $module,
            'record'      => $record,
            'mode'        => 'edit',
            'mediaAssets' => $this->mediaAssets(),
        ], 'Edit ' . $module['title']);
    }

    public function update(int $id)
    {
        $module = $this->module();
        $this->requirePermission($module['permission']);

        if (($module['readOnly'] ?? false) === true) {
            return redirect()->to(site_url($module['redirect'] ?? 'admin/dashboard'));
        }

        $model = model($module['model']);
        $record = $model->find($id);
        if (! $record) {
            return redirect()->to(site_url($module['redirect'] ?? ('admin/' . $module['slug'])))->with('error', 'Record not found.');
        }

        $rules = $this->rulesFor($module['fields'], $id);
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->payloadFor($module['fields'], $record);
        $payload['updated_by'] = auth()->id();

        $model->update($id, $payload);

        service('auditLogger')->record($module['title'], $module['entity'] ?? $module['title'], $id, 'updated', $record, $payload);

        return redirect()->to(site_url($module['redirect'] ?? ('admin/' . $module['slug'])))->with('success', $module['title'] . ' updated.');
    }

    public function delete(int $id)
    {
        $module = $this->module();
        $this->requirePermission($module['permission']);

        if (($module['readOnly'] ?? false) === true) {
            return redirect()->to(site_url($module['redirect'] ?? 'admin/dashboard'));
        }

        $model = model($module['model']);
        $record = $model->find($id);
        if ($record) {
            $model->delete($id);
            service('auditLogger')->record($module['title'], $module['entity'] ?? $module['title'], $id, 'deleted', $record, []);
        }

        return redirect()->to(site_url($module['redirect'] ?? ('admin/' . $module['slug'])))->with('success', $module['title'] . ' deleted.');
    }

    /**
     * @param array<int, array<string, mixed>> $fields
     */
    protected function rulesFor(array $fields, ?int $id = null): array
    {
        $rules = [];

        foreach ($fields as $field) {
            if (empty($field['rules'])) {
                continue;
            }

            $rule = $field['rules'];
            if (($field['type'] ?? null) === 'select' && ! empty($field['options'])) {
                $rule .= '|in_list[' . implode(',', array_keys($field['options'])) . ']';
            }

            $rules[$field['name']] = $rule;
        }

        return $rules;
    }

    /**
     * @param array<int, array<string, mixed>> $fields
     */
    protected function payloadFor(array $fields, ?array $existing = null): array
    {
        $payload = [];
        foreach ($fields as $field) {
            $name = $field['name'];
            $type = $field['type'] ?? 'text';
            $value = $this->request->getPost($name);

            if ($type === 'checkbox') {
                $payload[$name] = $value ? 1 : 0;
                continue;
            }

            if ($type === 'number') {
                $payload[$name] = $value === null || $value === '' ? 0 : (int) $value;
                continue;
            }

            if ($type === 'image') {
                $payload[$name] = $value === null || $value === '' ? null : (int) $value;
                continue;
            }

            if ($type === 'richtext') {
                $payload[$name] = service('richTextSanitizer')->sanitize((string) $value);
                continue;
            }

            if ($type === 'slug') {
                $payload[$name] = trim((string) $value) !== ''
                    ? cms_slug((string) $value)
                    : cms_slug((string) ($this->request->getPost($field['source'] ?? 'title') ?? $existing[$name] ?? ''));
                continue;
            }

            $payload[$name] = is_string($value) ? trim($value) : $value;
        }

        return $payload;
    }
}
