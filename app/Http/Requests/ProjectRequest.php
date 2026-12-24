<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $category = $this->input('category');
        $techStack = $this->input('tech_stack', []);

        if (is_string($techStack)) {
            $techStack = explode(',', $techStack);
        }

        if (is_array($techStack)) {
            $techStack = array_values(array_filter(
                array_map(
                    static fn (mixed $technology): mixed => is_string($technology)
                        ? trim($technology)
                        : $technology,
                    $techStack,
                ),
                static fn (mixed $technology): bool => $technology !== null
                    && (! is_string($technology) || $technology !== ''),
            ));
        }

        $this->merge([
            'category' => is_string($category) ? strtoupper(trim($category)) : $category,
            'tech_stack' => $techStack,
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:255'],
            'tech_stack' => ['array', 'max:30'],
            'tech_stack.*' => ['required', 'string', 'max:100'],
        ];
    }
}
