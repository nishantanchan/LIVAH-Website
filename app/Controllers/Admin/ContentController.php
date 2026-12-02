<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Response;
use App\Core\Router;
use App\Core\Session;
use App\Core\Uploader;
use App\Models\Setting;
use App\Support\SiteContent;

/** Admin → Website content: every text and photo of the public pages, one tab per page. */
final class ContentController extends Controller
{
    public function index(): void
    {
        Response::redirect('admin/content/' . array_key_first(SiteContent::PAGES));
    }

    public function edit(string $page): void
    {
        $fields = $this->fieldsOr404($page);
        $values = [];
        foreach ($fields as $key => $field) {
            if ($field[1] === 'image') {
                $values[$key] = Setting::get($key);
            } elseif ($field[1] !== 'heading') {
                $values[$key] = SiteContent::get($key);
            }
        }

        $this->view('admin/content/edit', [
            'title'  => 'Website content',
            'pages'  => SiteContent::PAGES,
            'page'   => $page,
            'fields' => $fields,
            'values' => $values,
        ], 'admin');
    }

    public function update(string $page): void
    {
        $fields = $this->fieldsOr404($page);
        $back = "admin/content/$page";
        $errors = [];
        $texts = [];

        foreach ($fields as $key => [$label, $type]) {
            if ($type === 'heading' || $type === 'image') {
                continue;
            }
            $raw = $_POST[$key] ?? '';
            $value = is_string($raw) ? trim(str_replace("\r\n", "\n", $raw)) : '';
            $max = SiteContent::MAX[$type];
            if (mb_strlen($value) > $max) {
                $errors[$key] = "$label may not be longer than $max characters.";
                continue;
            }
            if ($type === 'text') {
                $value = preg_replace('/\s+/', ' ', $value); // single line
            }
            $texts[$key] = $value;
        }
        if ($errors) {
            Response::withErrors($errors, $back);
        }

        // Photos first, so a bad file stops the save before any text changes.
        $newImages = [];
        foreach ($fields as $key => [, $type]) {
            if ($type !== 'image') {
                continue;
            }
            $upload = Uploader::files($key)[0] ?? null;
            $old = Setting::get($key);
            try {
                if ($upload) {
                    $newImages[$key] = [Uploader::image($upload, 'site'), $old];
                } elseif ($old !== '' && !empty($_POST['remove_' . $key])) {
                    $newImages[$key] = ['', $old];
                }
            } catch (\RuntimeException $e) {
                foreach ($newImages as [$path]) {
                    Uploader::delete($path);
                }
                Response::withErrors([$key => $e->getMessage()], $back);
            }
        }

        foreach ($texts as $key => $value) {
            // Saving the original wording stores nothing, so later improvements to the defaults still apply.
            Setting::set($key, $value === (string) $fields[$key][2] ? '' : $value);
        }
        foreach ($newImages as $key => [$path, $old]) {
            Setting::set($key, $path);
            Uploader::delete($old);
        }

        Session::flash('success', SiteContent::PAGES[$page][0] . ' saved. Changes are live on the website.');
        Response::redirect($back);
    }

    private function fieldsOr404(string $page): array
    {
        return SiteContent::fields($page) ?: Router::notFound();
    }
}
