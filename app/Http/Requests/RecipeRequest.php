<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecipeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled in controller
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'time' => ['required', 'string', 'max:50'],
            'difficulty' => ['required', 'string', Rule::in(['Beginner', 'Intermediate', 'Advanced'])],
            'category' => ['required', 'string', 'max:100'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:500'],
            'instructions' => ['required', 'array', 'min:1'],
            'instructions.*' => ['required', 'string', 'max:1000'],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'prep_time' => ['nullable', 'string', 'max:50'],
            'cook_time' => ['nullable', 'string', 'max:50'],
            'total_time' => ['nullable', 'string', 'max:50'],
            'calories_per_serving' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'is_vegetarian' => ['boolean'],
            'is_vegan' => ['boolean'],
            'is_gluten_free' => ['boolean'],
            'is_dairy_free' => ['boolean'],
            'is_nut_free' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'image' => ['nullable', 'string', 'max:500'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:50'],
            'nutrition_info' => ['nullable', 'array'],
            'nutrition_info.calories' => ['nullable', 'numeric', 'min:0'],
            'nutrition_info.protein' => ['nullable', 'numeric', 'min:0'],
            'nutrition_info.carbs' => ['nullable', 'numeric', 'min:0'],
            'nutrition_info.fat' => ['nullable', 'numeric', 'min:0'],
            'nutrition_info.fiber' => ['nullable', 'numeric', 'min:0'],
        ];

        // For updates, make some fields optional
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['title'][0] = 'sometimes';
            $rules['description'][0] = 'sometimes';
            $rules['time'][0] = 'sometimes';
            $rules['difficulty'][0] = 'sometimes';
            $rules['category'][0] = 'sometimes';
            $rules['ingredients'][0] = 'sometimes';
            $rules['instructions'][0] = 'sometimes';
            $rules['servings'][0] = 'sometimes';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Recipe title is required.',
            'title.max' => 'Recipe title cannot exceed 255 characters.',
            'description.required' => 'Recipe description is required.',
            'description.max' => 'Recipe description cannot exceed 1000 characters.',
            'time.required' => 'Cooking time is required.',
            'difficulty.required' => 'Difficulty level is required.',
            'difficulty.in' => 'Difficulty must be Beginner, Intermediate, or Advanced.',
            'category.required' => 'Recipe category is required.',
            'ingredients.required' => 'At least one ingredient is required.',
            'ingredients.min' => 'At least one ingredient is required.',
            'instructions.required' => 'At least one instruction is required.',
            'instructions.min' => 'At least one instruction is required.',
            'servings.required' => 'Number of servings is required.',
            'servings.min' => 'Servings must be at least 1.',
            'servings.max' => 'Servings cannot exceed 50.',
            'calories_per_serving.numeric' => 'Calories per serving must be a number.',
            'calories_per_serving.min' => 'Calories per serving cannot be negative.',
            'calories_per_serving.max' => 'Calories per serving cannot exceed 10,000.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'ingredients.*' => 'ingredient',
            'instructions.*' => 'instruction',
            'tags.*' => 'tag',
            'nutrition_info.calories' => 'calories',
            'nutrition_info.protein' => 'protein',
            'nutrition_info.carbs' => 'carbohydrates',
            'nutrition_info.fat' => 'fat',
            'nutrition_info.fiber' => 'fiber',
        ];
    }
}
