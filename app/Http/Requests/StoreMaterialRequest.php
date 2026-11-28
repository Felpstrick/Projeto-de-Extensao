<?php

namespace App\Http\Requests;

use App\Models\Material;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdministrador() ?? false;
    }

    // Aceita "9,90" e "1.234,50" (formato brasileiro) e converte para 9.90
    protected function prepareForValidation(): void
    {
        $preco = $this->input('preco');

        if (is_string($preco)) {
            $preco = trim(str_replace('R$', '', $preco));

            if (str_contains($preco, ',')) {
                $preco = str_replace(',', '.', str_replace('.', '', $preco));
            }

            $this->merge(['preco' => $preco]);
        }
    }

    public function rules(): array
    {
        return [
            'titulo'         => ['required', 'string', 'max:150'],
            'descricao'      => ['nullable', 'string', 'max:5000'],
            'preco'          => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'serie'          => ['required', Rule::in(Material::SERIES)],
            'disciplina'     => ['required', 'string', 'max:50'],
            'assunto'        => ['nullable', 'string', 'max:100'],
            'tipo'           => ['required', Rule::in(array_keys(Material::TIPOS))],
            'arquivo'        => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'arquivo_previa' => ['nullable', 'image', 'max:2048'],
            'ativo'          => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => 'Preencha este campo.',
            'max'                  => 'Valor muito grande para este campo.',
            'preco.numeric'        => 'Informe um preço válido, como 9,90.',
            'preco.min'            => 'O preço não pode ser negativo.',
            'serie.in'             => 'Escolha uma série válida.',
            'tipo.in'              => 'Escolha um tipo válido.',
            'arquivo.mimes'        => 'O material deve ser um arquivo PDF.',
            'arquivo.max'          => 'O PDF pode ter no máximo 20 MB.',
            'arquivo_previa.image' => 'A prévia deve ser uma imagem (JPG, PNG ou WebP).',
            'arquivo_previa.max'   => 'A imagem de prévia pode ter no máximo 2 MB.',
        ];
    }
}