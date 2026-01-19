<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FormArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'designation' => ['required', 'string', 'max:100'],
            'reference' => [
                'required',
                'string',
                'regex:/^[A-Za-z]{3}-\d{4}-[A-Za-z]{3}$/',
                Rule::unique('articles')->ignore($this->route('article'))
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'prix' => ['required', 'numeric', 'min:0'],
            'qte_stock' => ['required', 'integer', 'min:0'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'packs' => ['array', 'exists:packs,id']
        ];
    }

    public function messages(): array
    {
        return [
            'designation.required' => 'La désignation est obligatoire.',
            'designation.max' => 'La désignation ne doit pas dépasser 100 caractères.',
            'reference.required' => 'La référence est obligatoire.',
            'reference.regex' => 'La référence doit être au format ABC-1234-XYZ.',
            'reference.unique' => 'Cette référence existe déjà.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.min' => 'Le prix doit être supérieur ou égal à 0.',
            'qte_stock.required' => 'La quantité en stock est obligatoire.',
            'qte_stock.integer' => 'La quantité doit être un entier.',
            'qte_stock.min' => 'La quantité ne peut pas être négative.',
            'categorie_id.required' => 'La catégorie est obligatoire.',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
            'packs.array' => 'Les packs doivent être un tableau.',
            'packs.exists' => 'Un ou plusieurs packs sélectionnés sont invalides.'
        ];
    }
}