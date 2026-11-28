@extends('layouts.app')

@section('titulo', 'Cadastrar Material')

@section('content')

<section class="cadastro-material">

    <div class="row g-4 justify-content-center">
        <div class="col-md-9 col-lg-10">

            <div class="cabecalho-cadastro">
                <span class="subtitulo-cadastro">GERENCIAMENTO DE CONTEÚDO</span>
                <h2>Cadastrar novo material</h2>
                <p>
                    Organize e disponibilize seus materiais educacionais
                    em nossa plataforma.
                </p>
            </div>

            <div class="conteudo-formulario">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        Não foi possível salvar. Confira os campos destacados abaixo.
                    </div>
                @endif

                <form action="{{ route('admin.materiais.store') }}" method="POST"
                      enctype="multipart/form-data" novalidate>
                    @csrf

                    {{-- INFORMAÇÕES GERAIS --}}
                    <div class="formulario-secao">

                        <div class="secao-titulo">
                            <i class="bi bi-card-text"></i>
                            <div>
                                <h5>Informações gerais</h5>
                                <p>Apresente seu material educacional.</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título do material *</label>
                            <input type="text" class="form-control @error('titulo') is-invalid @enderror"
                                id="titulo" name="titulo" maxlength="150"
                                value="{{ old('titulo') }}"
                                placeholder="Ex: Atividades de Matemática - Frações"
                                required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control @error('descricao') is-invalid @enderror"
                                    id="descricao" name="descricao" rows="4"
                                    placeholder="Descreva o conteúdo e os objetivos do material...">{{ old('descricao') }}</textarea>
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr>

                    {{-- CLASSIFICAÇÃO PEDAGÓGICA --}}
                    <div class="formulario-secao">

                        <div class="secao-titulo">
                            <i class="bi bi-journal-bookmark"></i>
                            <div>
                                <h5>Classificação pedagógica</h5>
                                <p>Identifique o público e o conteúdo do material.</p>
                            </div>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="serie" class="form-label">Série *</label>
                                <select class="form-select @error('serie') is-invalid @enderror"
                                        id="serie" name="serie" required>
                                    <option value="">Selecione...</option>
                                    @foreach ($series as $s)
                                        <option value="{{ $s }}" @selected(old('serie') === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                @error('serie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="disciplina" class="form-label">Disciplina *</label>
                                <input type="text" class="form-control @error('disciplina') is-invalid @enderror"
                                    id="disciplina" name="disciplina" maxlength="50"
                                    value="{{ old('disciplina') }}"
                                    placeholder="Ex: Matemática" required>
                                @error('disciplina')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="assunto" class="form-label">Assunto</label>
                                <input type="text" class="form-control @error('assunto') is-invalid @enderror"
                                    id="assunto" name="assunto" maxlength="100"
                                    value="{{ old('assunto') }}"
                                    placeholder="Ex: Frações e números decimais">
                                @error('assunto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tipo" class="form-label">Tipo de material *</label>
                                <select class="form-select @error('tipo') is-invalid @enderror"
                                        id="tipo" name="tipo" required>
                                    <option value="">Selecione...</option>
                                    @foreach ($tipos as $valor => $rotulo)
                                        <option value="{{ $valor }}" @selected(old('tipo') === $valor)>{{ $rotulo }}</option>
                                    @endforeach
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    </div>

                    <hr>

                    {{-- VALORES E PUBLICAÇÃO --}}
                    <div class="formulario-secao">

                        <div class="secao-titulo">
                            <i class="bi bi-currency-dollar"></i>
                            <div>
                                <h5>Valores e publicação</h5>
                                <p>Defina o valor e a disponibilidade do material.</p>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">

                            <div class="col-md-6">
                                <label for="preco" class="form-label">Preço (R$) *</label>
                                <input type="number" class="form-control @error('preco') is-invalid @enderror"
                                    id="preco" name="preco" min="0" step="0.01"
                                    value="{{ old('preco') }}"
                                    placeholder="0,00" required>
                                @error('preco')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox"
                                        id="ativo" name="ativo" value="1"
                                        @checked(old() ? old('ativo') : true)>
                                    <label class="form-check-label" for="ativo">
                                        Material ativo
                                    </label>
                                </div>
                            </div>

                        </div>

                    </div>

                    <hr>

                    {{-- ARQUIVOS --}}
                    <div class="formulario-secao">

                        <div class="secao-titulo">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <div>
                                <h5>Arquivos e prévias</h5>
                                <p>Adicione o arquivo que será disponibilizado e sua imagem de apresentação.</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="arquivo" class="form-label">Arquivo principal (PDF) *</label>
                            <input type="file" class="form-control @error('arquivo') is-invalid @enderror"
                                id="arquivo" name="arquivo" accept=".pdf,application/pdf" required>
                            <small class="text-muted">Envie o material em PDF, com até 20 MB.</small>
                            @error('arquivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="arquivo_previa" class="form-label">Imagem de prévia</label>
                            <input type="file" class="form-control @error('arquivo_previa') is-invalid @enderror"
                                id="arquivo_previa" name="arquivo_previa" accept="image/*">
                            <small class="text-muted">Imagem opcional para apresentar o material no catálogo (até 2 MB).</small>
                            @error('arquivo_previa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr>

                    {{-- BOTÕES --}}
                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="{{ route('admin.materiais.index') }}" class="btn btn-light">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-salvar-material">
                            <i class="bi bi-check-lg"></i>
                            Salvar material
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection