<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Formulários gerados a partir de config/site.php.
 */
class SettingController extends Controller
{
    public function __construct(private readonly Settings $settings) {}

    public function edit(string $section): View
    {
        return $this->form($section);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        return $this->save($request, $section, route('admin.settings.edit', $section));
    }

    public function homepage(): View
    {
        return $this->form('homepage');
    }

    public function updateHomepage(Request $request): RedirectResponse
    {
        return $this->save($request, 'homepage', route('admin.homepage.edit'));
    }

    private function form(string $section): View
    {
        $config = config("site.settings.$section");
        abort_unless($config, 404);
        Gate::authorize($config['ability']);

        return view('admin.settings.form', [
            'section' => $section,
            'config' => $config,
            'values' => $this->settings->all(),
            'sections' => collect(config('site.settings'))->except('homepage'),
        ]);
    }

    private function save(Request $request, string $section, string $redirect): RedirectResponse
    {
        $config = config("site.settings.$section");
        abort_unless($config, 404);
        Gate::authorize($config['ability']);

        $rules = [];
        $attributes = [];
        foreach ($config['fields'] as $key => $field) {
            $name = str_replace('.', '__', $key); // os pontos não são válidos em nomes de campos de formulário
            $attributes[$name] = mb_strtolower($field['label']);
            $required = ! empty($field['required']) ? 'required' : 'nullable';
            $max = $field['max'] ?? 255;
            $rules[$name] = match ($field['type']) {
                'email' => [$required, 'email', 'max:150'],
                'url' => [$required, 'url:https,http', 'max:255'],
                'tel' => [$required, 'string', 'max:30', 'regex:/^[0-9+()\s.-]{7,30}$/'],
                'number' => [$required, 'integer', 'min:1900', 'max:2100'],
                'media' => [$required, 'integer', 'exists:media,id'],
                'boolean' => ['boolean'],
                'textarea' => [$required, 'string', 'max:'.($field['max'] ?? 2000)],
                default => [$required, 'string', 'max:'.$max],
            };
            // Ligações dos botões: caminho interno (/...) ou URL http(s).
            if (str_ends_with($key, '_url')) {
                $rules[$name][] = 'regex:/^(\/[^\s]*|https?:\/\/[^\s]+)$/';
            }
        }

        $data = $request->validate($rules, ['regex' => 'O campo :attribute tem um formato inválido.'], $attributes);

        $values = [];
        foreach ($config['fields'] as $key => $field) {
            $name = str_replace('.', '__', $key);
            $values[$key] = $field['type'] === 'boolean'
                ? ($request->boolean($name) ? '1' : '0')
                : (isset($data[$name]) && $data[$name] !== '' ? trim((string) $data[$name]) : null);
        }

        $this->settings->setMany($values);
        ActivityLogger::log('updated', "Actualizou as configurações: {$config['title']}");

        return redirect()->to($redirect)->with('success', 'Configurações guardadas. As alterações já estão visíveis no website.');
    }
}
