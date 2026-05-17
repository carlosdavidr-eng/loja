<?php
declare(strict_types=1);

namespace src\Lib;

/**
 * Result Pattern - Para operações que podem falhar
 * Baseado em práticas modernas de PHP 8.1+
 */
readonly class Result {
    private function __construct(
        public mixed $value,
        public ?string $error,
        public bool $success
    ) {}

    public static function success(mixed $value): self {
        return new self($value, null, true);
    }

    public static function failure(string $error): self {
        return new self(null, $error, false);
    }

    public function isSuccess(): bool {
        return $this->success;
    }

    public function isFailure(): bool {
        return !$this->success;
    }

    public function getValueOr(mixed $default): mixed {
        return $this->success ? $this->value : $default;
    }

    public function map(callable $fn): self {
        if (!$this->success) {
            return $this;
        }
        return self::success($fn($this->value));
    }

    public function flatMap(callable $fn): self {
        if (!$this->success) {
            return $this;
        }
        return $fn($this->value);
    }

    public function getOrThrow(): mixed {
        if (!$this->success) {
            throw new \RuntimeException($this->error ?? 'Unknown error');
        }
        return $this->value;
    }

    public function getErrorOr(string $default): string {
        return $this->error ?? $default;
    }
}