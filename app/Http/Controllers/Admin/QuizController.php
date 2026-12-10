<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Ordering;
use App\Http\Controllers\Controller;
use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Support\Icons;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** The survey editor. A step's key and an option's value never change: they are stored with enquiries. */
class QuizController extends Controller
{
    private const TYPES = ['tiles' => 'Tiles (moves on when picked)', 'select' => 'Drop-down list (moves on when an option is chosen)'];

    public function index(): View
    {
        return view('admin.quiz.index', [
            'steps' => QuizStep::orderBy('sort_order')->orderBy('id')->with('options')->get(),
            'types' => self::TYPES,
            'icons' => ['' => 'No icon'] + array_combine(Icons::names(), Icons::names()),
        ]);
    }

    public function storeStep(Request $request): RedirectResponse
    {
        $data = $this->step($request, 'new');
        $base = Str::limit(Str::slug($data['question'], '_'), 40, '') ?: 'question';
        for ($key = $base, $i = 2; QuizStep::withTrashed()->where('key', $key)->exists(); $i++) {
            $key = "{$base}_{$i}";
        }
        // New steps start hidden until they have options.
        $step = QuizStep::create(['key' => $key, 'is_active' => false, 'sort_order' => QuizStep::max('sort_order') + 1] + $data);

        return $this->back($step, 'Question added. Add its options, then tick "Show".');
    }

    public function updateStep(Request $request, QuizStep $step): RedirectResponse
    {
        $step->update($this->step($request, "step{$step->id}") + ['is_active' => $request->boolean("step{$step->id}.is_active")]);

        return $this->back($step, 'Question saved.');
    }

    public function moveStep(Request $request, QuizStep $step): RedirectResponse
    {
        Ordering::move(QuizStep::query(), $step, $request->input('direction') === 'up' ? 'up' : 'down');

        return $this->back($step);
    }

    public function destroyStep(QuizStep $step): RedirectResponse
    {
        $step->delete();

        return redirect()->route('admin.quiz.index')->with('status', 'Question moved to Trash.');
    }

    public function storeOption(Request $request, QuizStep $step): RedirectResponse
    {
        $data = $this->option($request, "new{$step->id}");
        for ($value = $data['label'], $i = 2; $step->options()->withTrashed()->where('value', $value)->exists(); $i++) {
            $value = "{$data['label']} {$i}";
        }
        $step->options()->create($data + ['value' => $value, 'sort_order' => $step->options()->max('sort_order') + 1]);

        return $this->back($step, 'Option added.');
    }

    public function updateOption(Request $request, QuizOption $option): RedirectResponse
    {
        $option->update($this->option($request, "option{$option->id}") + ['is_active' => $request->boolean("option{$option->id}.is_active")]);

        return $this->back($option->quiz_step_id, 'Option saved.');
    }

    public function moveOption(Request $request, QuizOption $option): RedirectResponse
    {
        Ordering::move(QuizOption::where('quiz_step_id', $option->quiz_step_id), $option, $request->input('direction') === 'up' ? 'up' : 'down');

        return $this->back($option->quiz_step_id);
    }

    public function destroyOption(QuizOption $option): RedirectResponse
    {
        $option->delete();

        return $this->back($option->quiz_step_id, 'Option moved to Trash.');
    }

    /** Each form on the page prefixes its fields, so errors and old input stay with it. */
    public function step(Request $request, string $prefix): array
    {
        return $request->validate([
            "{$prefix}.question" => ['required', 'string', 'max:200'],
            "{$prefix}.type" => ['required', Rule::in(array_keys(self::TYPES))],
        ], [], ["{$prefix}.question" => 'question'])[$prefix];
    }

    public function option(Request $request, string $prefix): array
    {
        $data = $request->validate([
            "{$prefix}.label" => ['required', 'string', 'max:100'],
            "{$prefix}.icon" => ['nullable', Rule::in(Icons::names())],
            "{$prefix}.media_id" => ['nullable', 'integer', 'exists:media,id'],
        ], [], ["{$prefix}.label" => 'option text'])[$prefix];

        return $data + ['icon' => null, 'media_id' => null];
    }

    private function back(QuizStep|int $step, ?string $message = null): RedirectResponse
    {
        $id = $step instanceof QuizStep ? $step->id : $step;
        $response = redirect()->to(route('admin.quiz.index')."#step-{$id}");

        return $message ? $response->with('status', $message) : $response;
    }
}
