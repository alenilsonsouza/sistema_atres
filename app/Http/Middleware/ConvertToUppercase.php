<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConvertToUppercase
{
    /**
     * Campos que NÃO devem ser convertidos para maiúsculas
     */
    protected $excludedFields = [
        'password',
        'password_confirmation',
        'email', // Mantém email em minúsculo para padrões de validação
        'token',
        'csrf_token',
        '_token',
        'current_password',
        'secret',
        'api_key',
        'remember_token'
    ];
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Processa apenas métodos que enviam dados (POST, PUT, PATCH)
        if (!$this->shouldProcessRequest($request)) {
            return $next($request);
        }

        $input = $this->processArray($request->all());
        $request->replace($input);
            
        $request->replace($input);

        return $next($request);
    }

    /**
     * Verifica se a request deve ser processada
     */
    protected function shouldProcessRequest(Request $request): bool
    {
        return in_array($request->method(), ['POST', 'PUT', 'PATCH']);
    }

     /**
     * Processa recursivamente o array de dados
     */
    protected function processArray(array $data): array
    {
        foreach ($data as $key => &$value) {
            // Verifica se o campo deve ser excluído da conversão
            if (in_array($key, $this->excludedFields)) {
                continue;
            }

            if (is_string($value)) {
                $value = $this->convertToUppercase($value);
            } elseif (is_array($value)) {
                $value = $this->processArray($value);
            }
        }

        return $data;
    }

    /**
     * Converte string para maiúsculas com tratamento adequado
     */
    protected function convertToUppercase(string $value): string
    {
        return mb_strtoupper(trim($value), 'UTF-8');
    }
}
