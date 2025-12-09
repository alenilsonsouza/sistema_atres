<?php

use App\Http\Controllers\AcessoPaginaController;
use App\Http\Controllers\AssociadoController;
use App\Http\Controllers\VeiculoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadastroGeraisController;
use App\Http\Controllers\CadastrosGerais\CartazAniversarioController;
use App\Http\Controllers\CadastrosGerais\CategoriaController;
use App\Http\Controllers\CadastrosGerais\CidadeController;
use App\Http\Controllers\DespesaReceitaController;
use App\Http\Controllers\CadastrosGerais\EstadoController;
use App\Http\Controllers\CadastrosGerais\TipoDespesasReceitasController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\ContratoImplementoController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\SinistroController;
use App\Http\Controllers\TesteCidadeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/migrate', function () {
    $response = Artisan::call('migrate', [
        '--force' => true,
    ]);
    dd($response);
});

Route::get('/makeseed', function () {
    $response = Artisan::call('db:seed', [
        '--force' => true,
    ]);
    dd($response);
});

Route::get('/storage', function () {
    $response = Artisan::call('storage:link');
    dd($response);
});

Route::get('/linkstorage', function () {
    $targetFolder = base_path() . '/storage/app/public';
    $linkFolder = $_SERVER['DOCUMENT_ROOT'] . '/storage';
    symlink($targetFolder, $linkFolder);
});


Route::get('/login', [AuthController::class,  'login'])->name('login');
Route::post('/auth', [AuthController::class,  'auth'])->name('auth');
Route::get('/logout', [AuthController::class,  'logout'])->name('logout');

Route::get('/testecidade', [TesteCidadeController::class, 'index']);

Route::middleware('auth')->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/prefil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::post('/prefil/update', [PerfilController::class, 'update'])->name('perfil.update');

    Route::get('user', [UserController::class, 'index'])->name('user');
    Route::get('user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('user/update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('user/destroy/{id}', [UserController::class, 'destroy'])->name('user.destroy');

    Route::get('associado', [AssociadoController::class, 'index'])->name('associado');
    Route::get('associado/create', [AssociadoController::class, 'create'])->name('associado.create');
    Route::post('associado/store', [AssociadoController::class, 'store'])->name('associado.store');
    Route::get('associado/edit/{id}', [AssociadoController::class, 'edit'])->name('associado.edit');
    Route::post('associado/update/{id}', [AssociadoController::class, 'update'])->name('associado.update');
    Route::get('associado/destroy/{id}', [AssociadoController::class, 'destroy'])->name('associado.destroy');

    Route::get('fornecedor', [FornecedorController::class, 'index'])->name('fornecedor');
    Route::get('fornecedor/create', [FornecedorController::class, 'create'])->name('fornecedor.create');
    Route::post('fornecedor/store', [FornecedorController::class, 'store'])->name('fornecedor.store');
    Route::get('fornecedor/edit/{id}', [FornecedorController::class, 'edit'])->name('fornecedor.edit');
    Route::post('fornecedor/update/{id}', [FornecedorController::class, 'update'])->name('fornecedor.update');
    Route::get('fornecedor/destroy/{id}', [FornecedorController::class, 'destroy'])->name('fornecedor.destroy');

    Route::get('veiculo', [VeiculoController::class,  'index'])->name('veiculo');
    Route::get('veiculo/create', [VeiculoController::class, 'create'])->name('veiculo.create');
    Route::post('veiculo/store', [VeiculoController::class, 'store'])->name('veiculo.store');
    Route::get('veiculo/edit/{id}', [VeiculoController::class, 'edit'])->name('veiculo.edit');
    Route::post('veiculo/update/{id}', [VeiculoController::class, 'update'])->name('veiculo.update');
    Route::get('veiculo/destroy/{id}', [VeiculoController::class, 'destroy'])->name('veiculo.destroy');

    Route::get('sinistro', [SinistroController::class,  'index'])->name('sinistro');
    Route::get('sinistro/create', [SinistroController::class, 'create'])->name('sinistro.create');
    Route::post('sinistro/store', [SinistroController::class, 'store'])->name('sinistro.store');
    Route::get('sinistro/edit/{id}', [SinistroController::class, 'edit'])->name('sinistro.edit');
    Route::post('sinistro/update/{id}', [SinistroController::class, 'update'])->name('sinistro.update');
    Route::get('sinistro/destroy/{id}', [SinistroController::class, 'destroy'])->name('sinistro.destroy');

    Route::get('contrato', [ContratoController::class,  'index'])->name('contrato');
    Route::get('contrato/create', [ContratoController::class, 'create'])->name('contrato.create');
    Route::post('contrato/store', [ContratoController::class, 'store'])->name('contrato.store');
    Route::get('contrato/edit/{id}', [ContratoController::class, 'edit'])->name('contrato.edit');
    Route::post('contrato/update/{id}', [ContratoController::class, 'update'])->name('contrato.update');
    Route::get('contrato/destroy/{id}', [ContratoController::class, 'destroy'])->name('contrato.destroy');

    Route::get('contratoimplemento/contrato_id/{contrato_id}', [ContratoImplementoController::class,  'index'])->name('contratoimplemento');
    Route::get('contratoimplemento/create/contrato_id/{contrato_id}', [ContratoImplementoController::class, 'create'])->name('contratoimplemento.create');
    Route::post('contratoimplemento/store', [ContratoImplementoController::class, 'store'])->name('contratoimplemento.store');
    Route::get('contratoimplemento/edit/{id}', [ContratoImplementoController::class, 'edit'])->name('contratoimplemento.edit');
    Route::post('contratoimplemento/update/{id}', [ContratoImplementoController::class, 'update'])->name('contratoimplemento.update');
    Route::get('contratoimplemento/destroy/{id}', [ContratoImplementoController::class, 'destroy'])->name('contratoimplemento.destroy');

    // DEPESAS E RECEITAS - AQUI SERÁ OUTRA SITUÇÃO PARA REGISTROS DE DESPESAS E RECEITAS
    Route::get('depesasreceitas/tipo/{tipo}', [DespesaReceitaController::class,  'index'])->name('depesasreceitas');
    Route::get('depesasreceitas/create/tipo/{tipo}', [DespesaReceitaController::class, 'create'])->name('depesasreceitas.create');
    Route::post('depesasreceitas/store/tipo/{tipo}', [DespesaReceitaController::class, 'store'])->name('depesasreceitas.store');
    Route::get('depesasreceitas/edit/{id}/tipo/{tipo}', [DespesaReceitaController::class, 'edit'])->name('depesasreceitas.edit');
    Route::post('depesasreceitas/update/{id}/tipo/{tipo}', [DespesaReceitaController::class, 'update'])->name('depesasreceitas.update');
    Route::get('depesasreceitas/destroy/{id}', [DespesaReceitaController::class, 'destroy'])->name('depesasreceitas.destroy');


    // GRUPO DE CADASTROS GERAIS
    Route::prefix('cadastrosgerais')->group(function () {
        Route::get('/', [CadastroGeraisController::class, 'index'])->name('cadastrosgerais');

        // ESTADOS
        Route::get('estados', [EstadoController::class,  'index'])->name('estado');
        Route::get('estados/create', [EstadoController::class, 'create'])->name('estado.create');
        Route::post('estados/store', [EstadoController::class, 'store'])->name('estado.store');
        Route::get('estados/edit/{id}', [EstadoController::class, 'edit'])->name('estado.edit');
        Route::post('estados/update/{id}', [EstadoController::class, 'update'])->name('estado.update');
        Route::get('estados/destroy/{id}', [EstadoController::class, 'destroy'])->name('estado.destroy');

        // CIDADES
        Route::get('cidades', [CidadeController::class,  'index'])->name('cidade');
        Route::get('cidades/create', [CidadeController::class, 'create'])->name('cidade.create');
        Route::post('cidades/store', [CidadeController::class, 'store'])->name('cidade.store');
        Route::get('cidades/edit/{id}', [CidadeController::class, 'edit'])->name('cidade.edit');
        Route::post('cidades/update/{id}', [CidadeController::class, 'update'])->name('cidade.update');
        Route::get('cidades/destroy/{id}', [CidadeController::class, 'destroy'])->name('cidade.destroy');

        // CATEGORIAS
        Route::get('categorias/{tipo}', [CategoriaController::class,  'index'])->name('categorias');
        Route::get('categorias/create/{tipo}', [CategoriaController::class, 'create'])->name('categorias.create');
        Route::post('categorias/store/{tipo}', [CategoriaController::class, 'store'])->name('categorias.store');
        Route::get('categorias/edit/{id}/{tipo}', [CategoriaController::class, 'edit'])->name('categorias.edit');
        Route::post('categorias/update/{id}/{tipo}', [CategoriaController::class, 'update'])->name('categorias.update');
        Route::get('categorias/destroy/{id}/{tipo}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');



        // TIPOS DE DESPESAS E RECEITAS DE CATEGORIAS GERAIS
        Route::get('tipodepesasreceitas/{tipo}', [TipoDespesasReceitasController::class,  'index'])->name('tipodepesasreceitas');
        Route::get('tipodepesasreceitas/create/{tipo}', [TipoDespesasReceitasController::class, 'create'])->name('tipodepesasreceitas.create');
        Route::post('tipodepesasreceitas/store/{tipo}', [TipoDespesasReceitasController::class, 'store'])->name('tipodepesasreceitas.store');
        Route::get('tipodepesasreceitas/edit/{id}/{tipo}', [TipoDespesasReceitasController::class, 'edit'])->name('tipodepesasreceitas.edit');
        Route::post('tipodepesasreceitas/update/{id}/{tipo}', [TipoDespesasReceitasController::class, 'update'])->name('tipodepesasreceitas.update');
        Route::get('tipodepesasreceitas/destroy/{id}/{tipo}', [TipoDespesasReceitasController::class, 'destroy'])->name('tipodepesasreceitas.destroy');

        // CARTAZ DE ANIVERSÁRIO
        Route::get('cartazaniversario', [CartazAniversarioController::class,  'index'])->name('cartazaniversario');
        Route::get('cartazaniversario/create', [CartazAniversarioController::class, 'create'])->name('cartazaniversario.create');
        Route::post('cartazaniversario/store', [CartazAniversarioController::class, 'store'])->name('cartazaniversario.store');
        Route::get('cartazaniversario/edit/{id}', [CartazAniversarioController::class, 'edit'])->name('cartazaniversario.edit');
        Route::post('cartazaniversario/update/{id}', [CartazAniversarioController::class, 'update'])->name('cartazaniversario.update');
        Route::get('cartazaniversario/destroy/{id}', [CartazAniversarioController::class, 'destroy'])->name('cartazaniversario.destroy');


        // CONFIGURAÇÕES
        Route::get('configuracoes', [ConfiguracaoController::class,  'index'])->name('configuracoes');
        Route::get('configuracoes/create', [ConfiguracaoController::class, 'create'])->name('configuracoes.create');
        Route::post('configuracoes/store', [ConfiguracaoController::class, 'store'])->name('configuracoes.store');
        Route::get('configuracoes/edit/{id}', [ConfiguracaoController::class, 'edit'])->name('configuracoes.edit');
        Route::post('configuracoes/update/{id}', [ConfiguracaoController::class, 'update'])->name('configuracoes.update');
        Route::get('configuracoes/destroy/{id}', [ConfiguracaoController::class, 'destroy'])->name('configuracoes.destroy');

        // ACESSO PÁGINAS
        Route::get('acessopaginas', [AcessoPaginaController::class,  'index'])->name('acessopaginas');
        Route::get('acessopaginas/create', [AcessoPaginaController::class, 'create'])->name('acessopaginas.create');
        Route::post('acessopaginas/store', [AcessoPaginaController::class, 'store'])->name('acessopaginas.store');
        Route::get('acessopaginas/edit/{id}', [AcessoPaginaController::class, 'edit'])->name('acessopaginas.edit');
        Route::post('acessopaginas/update/{id}', [AcessoPaginaController::class, 'update'])->name('acessopaginas.update');
        Route::get('acessopaginas/destroy/{id}', [AcessoPaginaController::class, 'destroy'])->name('acessopaginas.destroy');
    });
});
