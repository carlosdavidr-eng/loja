<?php
declare(strict_types=1);

namespace src\Lib;

/**
 * AppException - Exceção base da aplicação
 */
class AppException extends \Exception {
    public function __construct(
        string $message,
        public readonly string $code,
        public readonly array $context = [],
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function toArray(): array {
        return [
            'error' => $this->getMessage(),
            'code' => $this->code,
            'context' => $this->context
        ];
    }
}

/**
 * ValidationException - Falha de validação
 */
class ValidationException extends AppException {
    public function __construct(
        public readonly array $errors,
        string $message = 'Validação falhou',
        ?\Throwable $previous = null
    ) {
        parent::__construct(
            $message,
            'VALIDATION_ERROR',
            ['errors' => $errors],
            $previous
        );
    }

    public function getFirstError(): string {
        return $this->errors[0] ?? $this->getMessage();
    }
}

/**
 * NotFoundException - Recurso não encontrado
 */
class NotFoundException extends AppException {
    public function __construct(
        string $resource,
        int|string $id,
        ?\Throwable $previous = null
    ) {
        parent::__construct(
            "{$resource} não encontrado: {$id}",
            'NOT_FOUND',
            ['resource' => $resource, 'id' => $id],
            $previous
        );
    }
}

/**
 * ConflictException - Conflito de dados
 */
class ConflictException extends AppException {
    public function __construct(
        string $message,
        array $conflicts = [],
        ?\Throwable $previous = null
    ) {
        parent::__construct(
            $message,
            'CONFLICT',
            ['conflicts' => $conflicts],
            $previous
        );
    }
}