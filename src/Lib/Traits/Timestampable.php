<?php
declare(strict_types=1);

namespace src\Lib\Traits;

/**
 * Timestampable Trait
 * Gerencia automaticamente Created e Updated timestamps
 */
trait Timestampable {
    private ?\DateTimeImmutable $createdAt = null;
    private ?\DateTimeImmutable $updatedAt = null;

    public function getCreatedAt(): ?\DateTimeImmutable {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable {
        return $this->updatedAt;
    }

    public function setCreatedAt(\DateTimeImmutable $date): void {
        $this->createdAt = $date;
    }

    public function setUpdatedAt(\DateTimeImmutable $date): void {
        $this->updatedAt = $date;
    }

    protected function touch(): void {
        $now = new \DateTimeImmutable();
        $this->createdAt ??= $now;
        $this->updatedAt = $now;
    }

    protected function initTimestamp(): void {
        $now = new \DateTimeImmutable();
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }
}